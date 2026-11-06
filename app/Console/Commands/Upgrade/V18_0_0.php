<?php

declare(strict_types=1);

namespace App\Console\Commands\Upgrade;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class V18_0_0 extends Command
{
    protected $signature   = 'upgrade:v18.0.0';
    protected $description = 'Hash legacy OAuth client secrets for Passport 13';

    public function handle(): int
    {
        $clients = DB::table('oauth_clients')->select('id', 'secret')->whereNotNull('secret')->get();

        foreach ($clients as $client) {
            $secret = $client->secret;

            if ($secret === '' || Hash::isHashed($secret)) {
                continue;
            }

            DB::table('oauth_clients')
                ->where('id', $client->id)
                ->where('secret', $secret)
                ->update([
                    'secret' => Hash::make($secret),
                ]);
        }

        return self::SUCCESS;
    }
}
