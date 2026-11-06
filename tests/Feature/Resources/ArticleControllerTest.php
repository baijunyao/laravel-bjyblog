<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->storeData = [
        'category_id' => 1,
        'title'       => 'title',
        'author'      => 'baijunyao',
        'keywords'    => 'keywords',
        'markdown'    => 'content',
        'tag_ids'     => [1],
        'description' => '',
        'cover'       => '',
    ];
    $this->updateData = [
        'category_id' => 1,
        'title'       => 'updated title',
        'author'      => 'updated baijunyao',
        'keywords'    => 'updated keywords',
        'markdown'    => 'updated content',
        'tag_ids'     => [1],
        'description' => 'updated description',
        'cover'       => '/updated.jpg',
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

test('testDestroy', function () {
    $this->snapshotDelete($this->destroyId);
});

test('testRestore', function () {
    $this->snapshotRestore($this->restoreId);
});

test('testForceDelete', function () {
    $this->snapshotForceDelete($this->forceDeleteId);
});

test('testUpdateClearDescription', function () {
    $article                = $this->updateData;
    $article['description'] = '';

    expect($this->putJson(route($this->getRoute() . '.update', $this->updateId), $article))->toMatchSnapshot();
});
