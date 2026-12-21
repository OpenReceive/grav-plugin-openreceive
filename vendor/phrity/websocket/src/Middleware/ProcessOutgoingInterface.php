<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Grav\Vendor\WebSocket\Middleware;

use OpenReceive\Grav\Vendor\WebSocket\Connection;
use OpenReceive\Grav\Vendor\WebSocket\Message\Message;

/**
 * WebSocket\Middleware\ProcessOutgoingInterface interface.
 * Interface for outgoing middleware implementations.
 */
interface ProcessOutgoingInterface extends MiddlewareInterface
{
    /**
     * @template T of Message
     * @param T $message
     * @return T
     */
    public function processOutgoing(ProcessStack $stack, Connection $connection, Message $message): Message;
}
