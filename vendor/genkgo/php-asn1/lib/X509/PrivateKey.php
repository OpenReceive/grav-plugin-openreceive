<?php

// License: MIT (genkgo/php-asn1, bundled by OpenReceive; see its LICENSE file).
/*
 * This file is part of the PHPASN1 library.
 *
 * Copyright © Friedrich Große <friedrich.grosse@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace OpenReceive\Grav\Vendor\FG\X509;

use OpenReceive\Grav\Vendor\FG\ASN1\OID;
use OpenReceive\Grav\Vendor\FG\ASN1\Universal\NullObject;
use OpenReceive\Grav\Vendor\FG\ASN1\Universal\Sequence;
use OpenReceive\Grav\Vendor\FG\ASN1\Universal\BitString;
use OpenReceive\Grav\Vendor\FG\ASN1\Universal\ObjectIdentifier;

class PrivateKey extends Sequence
{
    /**
     * @param string $hexKey
     * @param \OpenReceive\Grav\Vendor\FG\ASN1\ASNObject|string $algorithmIdentifierString
     */
    public function __construct($hexKey, $algorithmIdentifierString = OID::RSA_ENCRYPTION)
    {
        parent::__construct(
            new Sequence(
                new ObjectIdentifier($algorithmIdentifierString),
                new NullObject()
            ),
            new BitString($hexKey)
        );
    }
}
