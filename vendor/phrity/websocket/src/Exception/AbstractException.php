<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Grav\Vendor\WebSocket\Exception;

use Exception;
use OpenReceive\Grav\Vendor\Phrity\Util\Interpolator\InterpolatorTrait;
use OpenReceive\Grav\Vendor\Phrity\Util\Transformer\{
    BasicTypeConverter,
    FirstMatchResolver,
    HttpMessageConverter,
    ReadableConverter,
    ThrowableConverter,
    Type,
};
use Throwable;

/**
 * WebSocket\Exception\AbstractException abstract class.
 * Core exception for repo
 * @todo: Will extend RuntimeException directly in v4
 */
abstract class AbstractException extends Exception implements ExceptionInterface
{
    use InterpolatorTrait;

    protected static string $defaultMessage = 'Unspecified error';
    /** @var array<string, mixed> $defaultContext */
    protected static array $defaultContext = [];

    /** @var array<mixed> $context */
    protected array $context;

    /**
     * @param mixed $context
     */
    public function __construct(
        string|null $message = null,
        int $code = 0,
        Throwable|null $previous = null,
        mixed ...$context,
    ) {
        $this->context = array_merge(static::$defaultContext, ['previous' => $previous], $context);

        $transformer = new FirstMatchResolver([
            new HttpMessageConverter(),
            new ReadableConverter(),
            new ThrowableConverter(),
            new BasicTypeConverter(),
        ]);

        $message = $this->interpolate($message ?? static::$defaultMessage, $this->context, transformer: $transformer);
        parent::__construct($message, $code, $previous);
    }

    protected function getContext(string $key): mixed
    {
        return $this->context[$key] ?? null;
    }
}
