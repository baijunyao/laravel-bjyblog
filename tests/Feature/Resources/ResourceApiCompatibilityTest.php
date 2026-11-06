<?php

declare(strict_types=1);

namespace Tests\Feature\Resources;

use App\Models\Article;
use Illuminate\Http\Request;

dataset('resource delete endpoints', [
    'categories'      => ['categories', 'categories', 1, 2],
    'tags'            => ['tags', 'tags', 2, 3],
    'articles'        => ['articles', 'articles', 1, 2],
    'comments'        => ['comments', 'comments', 1, 2],
    'friends'         => ['friends', 'friends', 1, 2],
    'open sources'    => ['openSources', 'open_sources', 1, 9],
    'navs'            => ['navs', 'navs', 1, 3],
    'notes'           => ['notes', 'notes', 1, 2],
    'sites'           => ['sites', 'sites', 1, 2],
    'socialite users' => ['socialiteUsers', 'socialite_users', 1, 2],
    'users'           => ['users', 'users', 1, 2],
]);

test('soft deletion returns the resource required by the existing admin', function (string $uri, string $table, int $id) {
    if ($uri === 'categories') {
        Article::where('category_id', $id)->delete();
    }

    $this->deleteJson('/api/' . $uri . '/' . $id)
        ->assertOk()
        ->assertJsonPath('data.id', $id)
        ->assertJsonPath('data.deleted_at', '2019-01-01 00:00:00');

    $this->assertSoftDeleted($table, ['id' => $id]);
})->with('resource delete endpoints');

test('legacy permanent deletion still removes the record', function (string $uri, string $table, int $id, int $deletedId) {
    $this->deleteJson('/api/' . $uri . '/' . $deletedId . '/forceDelete')->assertNoContent();

    $this->assertDatabaseMissing($table, ['id' => $deletedId]);
})->with('resource delete endpoints');

test('permanent deletion aliases keep the original named route and authentication', function (string $uri) {
    $router = $this->app['router'];
    $legacy = $router->getRoutes()->match(Request::create('/api/' . $uri . '/2/forceDelete', 'DELETE'));
    $alias  = $router->getRoutes()->match(Request::create('/api/' . $uri . '/2/force-delete', 'DELETE'));

    expect($alias->getActionName())->toBe($legacy->getActionName())
        ->and($alias->gatherMiddleware())->toContain('auth:api')
        ->and(route($uri . '.forceDelete', 2))->toBe(url('/api/' . $uri . '/2/forceDelete'));
})->with('resource delete endpoints');

test('legacy lists preserve their URLs and match the kebab-case data', function (string $legacy, string $alias) {
    $original = $this->getJson('/api/' . $legacy)->assertOk();
    $modern   = $this->getJson('/api/' . $alias)->assertOk();

    expect($original->json('data'))->toBe($modern->json('data'))
        ->and($original->json('meta.path'))->toBe(url('/api/' . $legacy))
        ->and(route($legacy . '.index'))->toBe(url('/api/' . $legacy));
})->with([
    ['openSources', 'open-sources'],
    ['socialiteClients', 'socialite-clients'],
    ['socialiteUsers', 'socialite-users'],
]);

test('resource URL aliases use the same authenticated actions', function (string $legacy, string $alias, string $method, string $suffix) {
    $routes   = $this->app['router']->getRoutes();
    $original = $routes->match(Request::create('/api/' . $legacy . $suffix, $method));
    $modern   = $routes->match(Request::create('/api/' . $alias . $suffix, $method));

    expect($modern->getActionName())->toBe($original->getActionName())
        ->and($original->gatherMiddleware())->toContain('auth:api')
        ->and($modern->gatherMiddleware())->toContain('auth:api');
})->with([
    ['openSources', 'open-sources'],
    ['socialiteClients', 'socialite-clients'],
    ['socialiteUsers', 'socialite-users'],
])->with([
    ['GET', ''],
    ['POST', ''],
    ['GET', '/1'],
    ['PUT', '/1'],
    ['PATCH', '/1'],
    ['DELETE', '/1'],
]);

test('legacy resources can be restored through either URL form', function (string $uri, string $table, int $id) {
    $this->patchJson('/api/' . $uri . '/' . $id . '/restore')
        ->assertOk()
        ->assertJsonPath('data.id', $id)
        ->assertJsonPath('data.deleted_at', null);

    $this->assertDatabaseHas($table, ['id' => $id, 'deleted_at' => null]);
})->with([
    ['openSources', 'open_sources', 9],
    ['open-sources', 'open_sources', 9],
    ['socialiteUsers', 'socialite_users', 2],
    ['socialite-users', 'socialite_users', 2],
]);
