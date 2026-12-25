<?php

declare(strict_types=1);

namespace LesToken\Codec;

use NoDiscard;
use Time\Duration;

/**
 * @psalm-mutable
 */
interface TokenCodec
{
    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function encode(mixed $data, Duration $expires): string;

    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function decode(string $token): mixed;
}
