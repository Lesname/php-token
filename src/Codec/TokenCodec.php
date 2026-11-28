<?php

declare(strict_types=1);

namespace LesToken\Codec;

use Time\Duration;

/**
 * @psalm-mutable
 */
interface TokenCodec
{
    /**
     * @psalm-impure
     */
    public function encode(mixed $data, Duration $expires): string;

    /**
     * @psalm-impure
     */
    public function decode(string $token): mixed;
}
