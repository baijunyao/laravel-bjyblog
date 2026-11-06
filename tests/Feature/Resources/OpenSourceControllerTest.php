<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->restoreId     = 9;
    $this->forceDeleteId = 9;
    $this->storeData     = [
        'sort' => 10,
        'type' => 1,
        'name' => 'store/store',
    ];
    $this->updateData = [
        'sort' => 11,
        'type' => 2,
        'name' => 'update/update',
    ];
});

test('testIndex', function () {
    $this->snapshotIndex($this->parameter);
});

test('testShow', function () {
    $this->snapshotShow($this->showId, $this->parameter);
});

test('testStore', function () {
    $this->snapshotStore($this->storeData);
});

test('testStoreValidation', function () {
    $this->snapshotStoreValidation();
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
