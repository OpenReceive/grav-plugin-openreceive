<?php

// License: MIT (phrity/net-stream, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Grav\Vendor\Phrity\Net;

use OpenReceive\Grav\Vendor\Psr\Http\Message\StreamInterface as PsrStreamInterface;

/**
 * StreamInterface.
 */
interface StreamInterface extends PsrStreamInterface
{
    /**
     * @return Context
     */
    public function getContext(): Context;

    /**
     * @return resource|null
     */
    public function getResource(): mixed;
}
