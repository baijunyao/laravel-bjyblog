<?php

declare(strict_types=1);

namespace Tests\Commands\Bjyblog;

use App\Models\Console;
use File;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    public function testCommand()
    {
        $names = collect(File::files(app_path('Console/Commands/Upgrade')))->map(function ($file) {
            return 'App\\Console\\Commands\\Upgrade\\' . str_replace('.php', '', $file->getRelativePathname());
        });

        static::assertEquals($names->count(), Console::count());
        $names->each(function ($name) {
            $this->assertDatabaseHas('consoles', [
                'name' => $name,
            ]);
        });
    }

    public function testUpdatesPreserveRecordsForRetiredCommands(): void
    {
        $retiredCommand = 'App\\Console\\Commands\\Upgrade\\V18_0_0';
        Console::create(['name' => $retiredCommand]);
        $count = Console::count();

        $this->artisan('bjyblog:update')->assertSuccessful();

        $this->assertDatabaseHas('consoles', ['name' => $retiredCommand]);
        static::assertSame($count, Console::count());
    }
}
