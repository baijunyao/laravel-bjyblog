<?php

declare(strict_types=1);

namespace App\Extensions\Illuminate\Foundation\Console;

use App;
use Illuminate\Foundation\Console\TestMakeCommand as BaseTestMakeCommand;

class TestMakeCommand extends BaseTestMakeCommand
{
    public const TEST_PATH_IN_STORAGE = 'framework/testing/tests';

    protected $signature = 'make:test
        {name : The name of the test}
        {--f|force : Create the test even if it already exists}
        {--u|unit : Create a unit test}
        {--pest : Create a Pest test}
        {--phpunit : Create a PHPUnit test}
        {--c|command : Create a command test}';

    /**
     * {@inheritdoc}
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        if ($this->option('command')) {
            return $rootNamespace . '\Commands';
        }

        return parent::getDefaultNamespace($rootNamespace);
    }

    /**
     * {@inheritdoc}
     */
    protected function getPath($name)
    {
        $path = parent::getPath($name);

        if (App::runningUnitTests()) {
            $path = str_replace(base_path('tests'), storage_path(static::TEST_PATH_IN_STORAGE), $path);
        }

        return $path;
    }

    protected function getStub()
    {
        return $this->option('command')
            ? $this->resolveStubPath('/stubs/test.command.stub')
            : parent::getStub();
    }
}
