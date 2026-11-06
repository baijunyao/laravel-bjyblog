<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->updateData = [
        'name'     => 'update',
        'email'    => 'update@example.com',
        'password' => 'abc123',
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

test('testUpdateValidation', function () {
    $this->snapshotUpdate($this->updateId, []);
});

test('testDestroy', function () {
    $this->snapshotDelete($this->destroyId);
});

test('testRestore', function () {
    $this->snapshotRestore($this->restoreId);
});

test('testForceDelete', function () {
    $this->snapshotForceDelete($this->forceDeleteId);
});
