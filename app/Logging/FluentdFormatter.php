<?php

declare(strict_types=1);

namespace App\Logging;

use Exception;
use Monolog\Formatter\FluentdFormatter as BaseFluentdFormatter;
use Monolog\LogRecord;
use Monolog\Utils;

class FluentdFormatter extends BaseFluentdFormatter
{
    public function format(LogRecord $record): string
    {
        // Preserve the existing channel.LEVEL tags and Fluentd record fields.
        return Utils::jsonEncode([
            $record->channel . '.' . $record->level->getName(),
            $record->datetime->getTimestamp(),
            [
                'message' => $record->message,
                'context' => ($record->context['exception'] ?? null) instanceof Exception
                    ? $record->context['exception']->getTraceAsString()
                    : $record->context,
                'extra' => $record->extra,
            ],
        ]);
    }
}
