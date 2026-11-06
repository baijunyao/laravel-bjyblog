<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

use App\Models\Article;

beforeEach(function () {
    $this->storeData = [
        'name'        => 'Store',
        'slug'        => 'store',
        'keywords'    => 'keywords',
        'description' => 'description',
        'sort'        => 2,
        'pid'         => 1,
    ];
    $this->updateData = [
        'name'        => 'Updated name',
        'keywords'    => 'Updated keywords',
        'description' => 'Updated description',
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

test('testUpdate', function () {
    $this->snapshotUpdate($this->updateId, $this->updateData);
});

test('testRestore', function () {
    $this->snapshotRestore($this->restoreId);
});

test('testForceDelete', function () {
    $this->snapshotForceDelete($this->forceDeleteId);
});

test('testDestroy', function () {
    Article::where('category_id', $this->destroyId)->delete();

    expect($this->delete(route($this->getRoute() . '.destroy', $this->destroyId)))->toMatchSnapshot();
});

test('testStoreWithUnknownKey', function () {
    $store_data      = $this->storeData;
    $store_data['s'] = 'unknown key';

    expect($this->postJson(route($this->getRoute() . '.store'), $store_data))->toMatchSnapshot();
});
