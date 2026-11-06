<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->updateData = [
        'content'    => 'Updated Content',
        'is_audited' => 0,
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

test('testDestroy', function () {
    $this->snapshotDelete($this->destroyId);
});

test('testRestore', function () {
    $this->snapshotRestore($this->restoreId);
});

test('testForceDelete', function () {
    $this->snapshotForceDelete($this->forceDeleteId);
});
