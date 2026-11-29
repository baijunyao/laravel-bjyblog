<?php

declare(strict_types=1);

namespace Tests\Feature;

class LegacyAdminApiTest extends TestCase
{
    public function testLegacyApiAndPassportRoutesAreNotRegistered(): void
    {
        foreach ($this->app['router']->getRoutes() as $route) {
            static::assertDoesNotMatchRegularExpression('#^(api|oauth)(/|$)#', $route->uri());
        }
    }

    public function testLegacyEndpointsReturnNotFound(): void
    {
        foreach ([
            'categories', 'tags', 'articles', 'comments', 'configs', 'friends',
            'openSources', 'open-sources', 'navs', 'notes', 'sites',
            'socialiteClients', 'socialite-clients', 'socialiteUsers', 'socialite-users', 'users',
        ] as $resource) {
            $this->getJson('/api/' . $resource)->assertNotFound();
        }

        $this->getJson('/api/dashboard/analysis')->assertNotFound();
        $this->postJson('/api/articles')->assertNotFound();
        $this->putJson('/api/configs/101')->assertNotFound();
        $this->postJson('/api/articleImages')->assertNotFound();
        $this->postJson('/api/configs/uploadQqQunOrCode')->assertNotFound();
        $this->patchJson('/api/articles/1/restore')->assertNotFound();
        $this->deleteJson('/api/articles/1/forceDelete')->assertNotFound();
        $this->deleteJson('/api/articles/1/force-delete')->assertNotFound();
        $this->postJson('/api/auth/passport/logout')->assertNotFound();
        $this->postJson('/oauth/token')->assertNotFound();
        $this->postJson('/oauth/token/refresh')->assertNotFound();
        $this->getJson('/oauth/authorize')->assertNotFound();
        $this->getJson('/oauth/clients')->assertNotFound();
    }
}
