<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

use App\Models\SocialiteUser;
use App\Notifications\SiteAudit;
use Notification;

beforeEach(function () {
    $this->storeData = [
        'socialite_user_id' => 0,
        'name'              => 'Store',
        'description'       => 'Store',
        'url'               => 'https://test.test',
        'audit'             => 1,
        'sort'              => 2,
    ];
    $this->updateData = [
        'socialite_user_id' => 1,
        'name'              => 'Update',
        'description'       => 'Update',
        'url'               => 'https://update.test',
        'audit'             => 1,
        'sort'              => 2,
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

test('testUpdate', function () {
    Notification::fake();
    $this->setupEmail();

    expect($this->putJson(route($this->getRoute() . '.update', $this->updateId), $this->updateData))->toMatchSnapshot();

    Notification::assertSentTo(SocialiteUser::find(1), SiteAudit::class);
});

test('testUpdateWithoutMailDoesNotSendAuditNotification', function () {
    Notification::fake();
    config(['mail.mailers.smtp.host' => '']);

    $this->putJson(route($this->getRoute() . '.update', $this->updateId), $this->updateData)
        ->assertOk();

    Notification::assertNothingSent();
    $this->assertDatabaseHas('sites', ['id' => $this->updateId, 'audit' => 1]);
});

test('testDeletedSiteCannotBeShownOrUpdated', function () {
    $this->deleteJson(route('sites.destroy', $this->destroyId))->assertOk();
    $this->assertSoftDeleted('sites', ['id' => $this->destroyId]);

    $this->getJson(route('sites.show', $this->destroyId))->assertNotFound();
    $this->putJson(route('sites.update', $this->destroyId), $this->updateData)->assertNotFound();
});
