<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Grav\Vendor\WebSocket\Exception;

use OpenReceive\Grav\Vendor\Phrity\Net\Uri;
use OpenReceive\Grav\Vendor\Psr\Http\Message\UriInterface;

/**
 * WebSocket\Exception\ReconnectException class.
 * Reconnect requested.
 */
class ReconnectException extends AbstractException implements ControlInterface
{
    protected static string $defaultMessage = 'Reconnect requested: {uri}';
    /** @var array{uri: UriInterface|null} $defaultContext */
    protected static array $defaultContext = ['uri' => null];

    public function getUri(): Uri|null
    {
        $uri = $this->getContext('uri');
        return $uri === null ? null : new Uri($uri);
    }
}
