<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Grav\Vendor\WebSocket\Exception;

/**
 * WebSocket\Exception\RunnerException class.
 * Fatal exception during runner operation
 */
class RunnerException extends AbstractException implements HandlerLevelInterface
{
    protected static string $defaultMessage = 'Runner exception';
}
