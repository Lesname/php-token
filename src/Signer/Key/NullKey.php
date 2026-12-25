<?php

declare(strict_types=1);

namespace LesToken\Signer\Key;

use NoDiscard;
use RuntimeException;

/**
 * @psalm-immutable
 */
final class NullKey implements Key
{
    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public function __toString(): string
    {
        throw new RuntimeException();
    }
}
