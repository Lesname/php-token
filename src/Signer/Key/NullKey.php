<?php

declare(strict_types=1);

namespace LesToken\Signer\Key;

use RuntimeException;

/**
 * @psalm-immutable
 */
final class NullKey implements Key
{
    /**
     * @psalm-pure
     */
    public function __toString(): string
    {
        throw new RuntimeException();
    }
}
