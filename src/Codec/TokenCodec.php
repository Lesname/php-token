<?php

declare(strict_types=1);

namespace LesToken\Codec;

use LesValueObject\Number\Int\Date\Timestamp;

interface TokenCodec
{
    /**
     * @todo drop support for timestamp
     *
     * @param Timestamp|int $expire timestamp when it expires
     */
    public function encode(mixed $data, Timestamp|int $expire): string;

    public function decode(string $token): mixed;
}
