<?php

declare(strict_types=1);

namespace LesToken\Codec;

use LesValueObject\Number\Int\Date\Timestamp;

/**
 * @psalm-mutable
 */
interface TokenCodec
{
    /**
     * @todo drop support for timestamp
     *
     * @param Timestamp|int $expire timestamp when it expires
     *
     * @psalm-impure
     */
    public function encode(mixed $data, Timestamp|int $expire): string;

    /**
     * @psalm-impure
     */
    public function decode(string $token): mixed;
}
