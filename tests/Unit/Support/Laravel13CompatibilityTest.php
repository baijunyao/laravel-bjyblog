<?php

declare(strict_types=1);

namespace Tests\Unit\Support;

use AlphaSnow\Flysystem\Aliyun\AliyunAdapter;
use App\Extensions\LaravelIdeHelper\Console\ModelsCommand;
use App\Logging\FluentdFormatter;
use App\Models\Config;
use App\Providers\ComposerServiceProvider;
use Baijunyao\LaravelScoutElasticsearch\Engine\ElasticsearchEngine;
use Barryvdh\LaravelIdeHelper\Console\ModelsCommand as BaseModelsCommand;
use DateTimeImmutable;
use Elasticsearch\Client;
use Elasticsearch\Namespaces\IndicesNamespace;
use Illuminate\Filesystem\FilesystemAdapter;
use League\Flysystem\Filesystem;
use Mockery;
use Monolog\Level;
use Monolog\LogRecord;
use OSS\Core\OssException;
use OSS\OssClient;
use RuntimeException;
use Storage;
use Tests\TestCase;

class Laravel13CompatibilityTest extends TestCase
{
    public function testModelGeneratorUsesTheProjectExtension()
    {
        static::assertInstanceOf(ModelsCommand::class, $this->app->make(BaseModelsCommand::class));
    }

    public function testElasticsearchIndexManagementUsesConfiguredPrefix()
    {
        config(['scout.elasticsearch.prefix' => 'testing_']);

        $indices = Mockery::mock(IndicesNamespace::class);
        $indices->shouldReceive('create')->once()->with([
            'index' => 'testing_articles',
            'body'  => ['settings' => ['number_of_shards' => 1]],
        ])->andReturn(['acknowledged' => true]);
        $indices->shouldReceive('delete')->once()->with(['index' => 'testing_articles'])
            ->andReturn(['acknowledged' => true]);

        $client = Mockery::mock(Client::class);
        $client->shouldReceive('indices')->twice()->andReturn($indices);

        $engine = new class($client) extends ElasticsearchEngine {
            public function __construct(Client $client)
            {
                $this->elastic = $client;
            }
        };

        static::assertTrue($engine->createIndex('articles', [
            'settings' => ['number_of_shards' => 1],
        ])['acknowledged']);
        static::assertTrue($engine->deleteIndex('articles')['acknowledged']);
    }

    public function testOssDiskUsesLaravel13FilesystemAdapter()
    {
        Config::where('name', 'filesystems.disks.oss_backups.access_key')->update(['value' => 'test-key']);
        Config::where('name', 'filesystems.disks.oss_backups.secret_key')->update(['value' => 'test-secret']);
        Config::where('name', 'filesystems.disks.oss_backups.endpoint')->update(['value' => 'https://oss-cn-beijing.aliyuncs.com/']);
        $this->app->make(ComposerServiceProvider::class, ['app' => $this->app])->boot();

        config(['filesystems.disks.oss_uploads' => [
            'driver'            => 'oss',
            'access_key_id'     => 'test-key',
            'access_key_secret' => 'test-secret',
            'endpoint'          => 'oss-cn-beijing.aliyuncs.com',
            'bucket'            => 'test-bucket',
            'is_cname'          => false,
            'prefix'            => 'uploads',
            'use_ssl'           => true,
        ]]);

        $disk = $this->app['filesystem']->disk('oss_uploads');

        static::assertInstanceOf(FilesystemAdapter::class, $disk);
        static::assertInstanceOf(AliyunAdapter::class, $disk->getAdapter());
        static::assertSame('https://test-bucket.oss-cn-beijing.aliyuncs.com/uploads/sample.jpg', $disk->url('sample.jpg'));
        static::assertSame('oss-cn-beijing.aliyuncs.com', config('filesystems.disks.oss_backups.endpoint'));
        static::assertTrue(config('filesystems.disks.oss_backups.use_ssl'));
        static::assertSame('test-key', config('filesystems.disks.oss_backups.access_key_id'));
        static::assertSame('test-secret', config('filesystems.disks.oss_backups.access_key_secret'));
    }

    public function testSyncToOssUploadsMissingAndChangedFiles()
    {
        $local = Storage::fake('public');
        $oss   = Storage::fake('oss_uploads');
        $local->put('uploads/new.txt', 'new');
        $local->put('uploads/changed.txt', 'updated');
        $local->put('uploads/unchanged.txt', 'unchanged');
        $oss->put('uploads/changed.txt', 'old');
        $oss->put('uploads/unchanged.txt', 'keep remote');
        touch($oss->path('uploads/changed.txt'), time() - 60);
        touch($oss->path('uploads/unchanged.txt'), time() + 60);
        clearstatcache();

        $this->artisan('file:sync-to-oss')->assertExitCode(0);

        static::assertSame('new', $oss->get('uploads/new.txt'));
        static::assertSame('updated', $oss->get('uploads/changed.txt'));
        static::assertSame('keep remote', $oss->get('uploads/unchanged.txt'));
    }

    public function testSyncToOssReportsFailedObjectUpload()
    {
        Storage::fake('public')->put('uploads/failed.txt', 'content');
        $client = Mockery::mock(OssClient::class);
        $client->shouldReceive('doesObjectExist')->once()->with('test-bucket', 'uploads/failed.txt', [])->andReturn(false);
        $client->shouldReceive('putObject')->once()->andThrow(new OssException('Upload failed'));
        $adapter = new AliyunAdapter($client, 'test-bucket', '', []);
        Storage::set('oss_uploads', new FilesystemAdapter(new Filesystem($adapter), $adapter));

        $this->artisan('file:sync-to-oss')
            ->expectsOutput('Could not sync file: uploads/failed.txt')
            ->doesntExpectOutput('Uploaded file: uploads/failed.txt')
            ->assertFailed();
    }

    public function testFluentChannelSendsForwardProtocolOverTcp()
    {
        $server = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);
        static::assertIsResource($server);
        $address = stream_socket_get_name($server, false);
        config([
            'logging.channels.fluent.name'                          => 'integration',
            'logging.channels.fluent.handler_with.connectionString' => 'tcp://' . $address,
        ]);
        $this->app['log']->forgetChannel('fluent');
        $logger     = $this->app['log']->channel('fluent');
        $connection = false;

        try {
            $logger->info('wire check', ['request_id' => 42]);
            $connection = stream_socket_accept($server, 2);
            static::assertIsResource($connection);
            stream_set_timeout($connection, 2);
            $message = json_decode(fread($connection, 8192), true);
            static::assertSame('integration.INFO', $message[0]);
            static::assertIsInt($message[1]);
            static::assertSame(['message' => 'wire check', 'context' => ['request_id' => 42], 'extra' => []], $message[2]);
        } finally {
            $logger->getLogger()->close();

            if (is_resource($connection)) {
                fclose($connection);
            }

            fclose($server);
        }
    }

    public function testFluentFormatterAcceptsMonolog3Records()
    {
        $formatter = new FluentdFormatter();
        $record    = new LogRecord(new DateTimeImmutable('2026-01-01T00:00:00Z'), 'upgrade', Level::Info, 'upgrade check', ['request_id' => 1]);

        static::assertSame(['upgrade.INFO', 1767225600, [
            'message' => 'upgrade check', 'context' => ['request_id' => 1], 'extra' => [],
        ]], json_decode($formatter->format($record), true));

        $exception       = new RuntimeException('log exception');
        $exceptionRecord = $record->with(context: ['exception' => $exception]);
        static::assertSame($exception->getTraceAsString(), json_decode($formatter->format($exceptionRecord), true)[2]['context']);
    }

    public function testFluentChannelWritesLocallyWhenTheSocketIsUnavailable()
    {
        $path = tempnam(sys_get_temp_dir(), 'bjy-fluent-');
        static::assertIsString($path);

        config([
            'logging.channels.single.path'                          => $path,
            'logging.channels.fluent.handler_with.connectionString' => 'unix://' . $path . '.sock',
        ]);
        $this->app['log']->forgetChannel('fluent');
        $logger = $this->app['log']->channel('fluent');

        try {
            $logger->error('original application error', ['request_id' => 42]);

            $contents = file_get_contents($path);
            static::assertStringContainsString('original application error', $contents);
            static::assertStringContainsString('"request_id":42', $contents);
        } finally {
            $logger->getLogger()->close();
            unlink($path);
        }
    }
}
