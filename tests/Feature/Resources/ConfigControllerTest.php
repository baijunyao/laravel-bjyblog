<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->showId     = 101;
    $this->updateId   = 101;
    $this->updateData = [
        'value' => 'Update',
    ];
});

test('testIndex', function () {
    $this->snapshotIndex($this->parameter);
});

test('testShow', function () {
    $this->snapshotShow($this->showId, $this->parameter);
});

test('testUpdate', function () {
    $this->snapshotUpdate($this->updateId, $this->updateData);
});

test('testUploadQqQunOrCode', function () {
    $response = $this->json('POST', '/api/configs/uploadQqQunOrCode', [
        'file' => UploadedFile::fake()->image('photo1.jpg'),
    ]);

    $path = json_decode($response->getContent(), true)['url'];

    $this->assertFileExists(public_path($path));
});
