<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->updateData = [
        'client_id'     => 'updated client id',
        'client_secret' => 'updated client secret',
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
