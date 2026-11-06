<?php

declare(strict_types=1);

namespace App\Logging;

use Illuminate\Log\Logger;
use Illuminate\Support\Facades\Config;
use Monolog\Handler\FallbackGroupHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Logger as Monolog;

class FluentdFallback
{
    public function __invoke(Logger $logger): void
    {
        $monolog = $logger->getLogger();
        assert($monolog instanceof Monolog);

        $monolog->setHandlers([new FallbackGroupHandler([
            ...$monolog->getHandlers(),
            new StreamHandler(Config::string('logging.channels.single.path')),
        ])]);
    }
}
