<?php

// License: MIT (guzzlehttp/guzzle, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Grav\Vendor\GuzzleHttp;

use OpenReceive\Grav\Vendor\Psr\Http\Message\MessageInterface;

interface BodySummarizerInterface
{
    /**
     * Returns a summarized message body.
     */
    public function summarize(MessageInterface $message): ?string;
}
