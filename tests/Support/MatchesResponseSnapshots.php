<?php

declare(strict_types=1);

namespace Tests\Support;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Testing\LoggedExceptionCollection;
use Illuminate\Testing\TestResponse;
use ReflectionClass;
use Spatie\Snapshots\MatchesSnapshots;

/**
 * Preserve existing PHPUnit snapshots and named resource routes.
 */
trait MatchesResponseSnapshots
{
    use MatchesSnapshots;

    public function assertResponse(TestResponse $response, array $contentIgnores = [])
    {
        $statusCode = $response->getStatusCode();
        $content    = preg_replace(array_keys($contentIgnores), array_values($contentIgnores), $response->getContent());

        if (Str::isJson($content)) {
            $content = json_decode($content, true);
        } else {
            if ($statusCode !== 200) {
                $content = (string) $response->baseResponse->exception;
            }
        }

        $this->assertMatchesJsonSnapshot([
            'status_code' => $response->getStatusCode(),
            'headers'     => array_merge($response->headers->all(), ['date' => Carbon::now()->format('D, d M Y H:i:s T')]),
            'content'     => $content,
        ]);
    }

    public function getRoute()
    {
        return Str::plural(
            Str::camel(
                str_replace('ControllerTest', '', class_basename(static::class))
            )
        );
    }

    protected function createTestResponse($response, $request)
    {
        return TestResponse::fromBaseResponse($response, $request)->withExceptions(
            $this->app->bound(LoggedExceptionCollection::class)
                ? $this->app->make(LoggedExceptionCollection::class)
                : new LoggedExceptionCollection()
        );
    }

    protected function getJsonEncodeFlags(): int
    {
        return JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE;
    }

    protected function getSnapshotDirectory(): string
    {
        return dirname(
            str_replace(
                $this->app->basePath('tests/'),
                $this->app->basePath('tests/_baseline/'),
                (new ReflectionClass($this))->getFileName()
            )
        );
    }
}
