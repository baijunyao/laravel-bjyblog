<?php

declare(strict_types=1);

namespace Tests\Commands\Upgrade\V15_0_0;

use Illuminate\Support\Facades\Schema;

class CommandTest extends \Tests\Commands\Upgrade\TestCase
{
    public function testCommand()
    {
        static::assertNotSame((string) collect(Schema::getColumns('comments'))->firstWhere('name', 'is_audited')['default'], '0');

        $this->artisan('upgrade:v15.0.0');

        static::assertSame((string) collect(Schema::getColumns('comments'))->firstWhere('name', 'is_audited')['default'], '0');
    }
}
