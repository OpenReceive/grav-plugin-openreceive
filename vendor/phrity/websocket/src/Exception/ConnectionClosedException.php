<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Grav\Vendor\WebSocket\Exception;

/**
 * WebSocket\Exception\ConnectionClosedException class.
 * Connection is unexpectedly closed exception.
 */
class ConnectionClosedException extends AbstractException implements ConnectionLevelInterface
{
    protected static string $defaultMessage = 'Connection has unexpectedly closed';
}
