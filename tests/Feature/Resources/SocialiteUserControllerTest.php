<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

beforeEach(function () {
    $this->updateData = [
        'socialite_client_id'          => 2,
        'name'                         => '编辑',
        'avatar'                       => '/uploads/article/default.jpg',
        'openid'                       => '',
        'access_token'                 => '',
        'last_login_ip'                => '127.0.0.1',
        'login_times'                  => 2,
        'email'                        => 'update@baijunyao.com',
        'is_admin'                     => 1,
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
