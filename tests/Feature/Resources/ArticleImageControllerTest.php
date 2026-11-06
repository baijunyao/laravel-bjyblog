<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

use Illuminate\Http\UploadedFile;

test('testStore', function () {
    $file     = UploadedFile::fake()->image('article.jpg');
    $response = $this->call('POST', route($this->getRoute() . '.store'), [], [], ['image' => $file]);

    $content = json_decode($response->getContent(), true);

    $this->assertSame(1, $content['success']);
    $this->assertFileExists(public_path($content['url']));
});
