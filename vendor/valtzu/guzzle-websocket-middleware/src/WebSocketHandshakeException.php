<?php

// License: MIT (valtzu/guzzle-websocket-middleware, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Grav\Vendor\Valtzu\WebSocketMiddleware;

use OpenReceive\Grav\Vendor\Psr\Http\Client\ClientExceptionInterface;
use RuntimeException;

class WebSocketHandshakeException extends RuntimeException implements ClientExceptionInterface
{
}
