<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Grav\Vendor\Mdanter\Ecc\Serializer\PrivateKey;

use OpenReceive\Grav\Vendor\Mdanter\Ecc\Crypto\Key\PrivateKeyInterface;

interface PrivateKeySerializerInterface
{
    /**
     *
     * @param  PrivateKeyInterface $key
     * @return string
     */
    public function serialize(
        #[\SensitiveParameter]
        PrivateKeyInterface $key
    ): string;

    /**
     *
     * @param  string $formattedKey
     * @return PrivateKeyInterface
     */
    public function parse(
        #[\SensitiveParameter]
        string $formattedKey
    ): PrivateKeyInterface;
}
