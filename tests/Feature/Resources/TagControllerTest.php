<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->destroyId     = 2;
    $this->restoreId     = 3;
    $this->forceDeleteId = 3;
    $this->storeData     = [
        'name' => 'Store',
    ];
    $this->updateData = [
        'name' => 'Update',
    ];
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
