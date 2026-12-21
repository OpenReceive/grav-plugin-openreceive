<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Grav\Vendor\swentel\nostr;

interface SubscriptionInterface
{
    public function setId($length): string;
}
