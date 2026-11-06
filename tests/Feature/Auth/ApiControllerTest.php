<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;

class ApiControllerTest extends TestCase
{
    public function testLogin()
    {
        $this->assertGuest('api');
        $response = $this->post(route('passport.token'), [
            'grant_type'  => 'password',
            'client_id'   => 1,
            'scope'       => '',
            'username'    => 'test@test.com',
            'password'    => '123456',
        ]);
        $this->assertResponse($response, [
            '/"expires_in":\d+/'      => '"expires_in":"expires_in_ignore"',
            '/"access_token":".*"/U'  => '"access_token":"access_token_ignore"',
            '/"refresh_token":".*"/U' => '"refresh_token":"refresh_token_ignore"',
        ]);
    }

    public function testLogoutRevokesIssuedAccessToken()
    {
        $existingTokenIds = Passport::token()->pluck('id');
        $login            = $this->post(route('passport.token'), [
            'grant_type' => 'password',
            'client_id'  => 1,
            'scope'      => '',
            'username'   => 'test@test.com',
            'password'   => '123456',
        ])->assertOk();

        $token = Passport::token()->whereNotIn('id', $existingTokenIds)->sole();
        $this->withToken($login->json('access_token'))
            ->postJson('api/auth/passport/logout')->assertOk();

        static::assertTrue($token->refresh()->revoked);

        $this->app['auth']->forgetGuards();
        $this->getJson(route('articles.index'))->assertUnauthorized();
    }

    public function testSecretUpgradePreservesPublicClientsAndExistingHashes()
    {
        $clients      = DB::table('oauth_clients');
        $publicClient = (array) (clone $clients)->find(1);
        unset($publicClient['id']);

        $plainId      = $clients->insertGetId(['secret' => 'legacy-client-secret'] + $publicClient);
        $existingHash = Hash::make('already-hashed', ['rounds' => 5]);
        $hashedId     = $clients->insertGetId(['secret' => $existingHash] + $publicClient);

        $this->artisan('upgrade:v18.0.0')->assertSuccessful();
        $migratedHash = (clone $clients)->find($plainId)->secret;
        static::assertTrue(Hash::check('legacy-client-secret', $migratedHash));

        $this->artisan('upgrade:v18.0.0')->assertSuccessful();
        static::assertSame($migratedHash, (clone $clients)->find($plainId)->secret);
        static::assertSame($existingHash, (clone $clients)->find($hashedId)->secret);
        static::assertSame('', $clients->find(1)->secret);

        $this->post(route('passport.token'), [
            'grant_type' => 'password',
            'client_id'  => 1,
            'scope'      => '',
            'username'   => 'test@test.com',
            'password'   => '123456',
        ])->assertOk();

        $this->post(route('passport.token'), [
            'grant_type'    => 'password',
            'client_id'     => $plainId,
            'client_secret' => 'legacy-client-secret',
            'scope'         => '',
            'username'      => 'test@test.com',
            'password'      => '123456',
        ])->assertOk();
    }

    public function testLoginInvalidPassword()
    {
        $this->assertGuest('api');

        $this->assertResponse(
            $this->post(route('passport.token'), [
                'grant_type'  => 'password',
                'client_id'   => 1,
                'scope'       => '',
                'username'    => 'test@test.com',
                'password'    => '12345678',
            ])->assertBadRequest()->assertJsonPath('error', 'invalid_grant')
        );
    }

    public function testGuest()
    {
        $this->assertGuest('api');

        $this->assertResponse(
            $this->getJson(route('articles.index'))
        );
    }
}
