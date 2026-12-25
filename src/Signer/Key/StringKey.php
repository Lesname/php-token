<?php

declare(strict_types=1);

namespace LesToken\Signer\Key;

use NoDiscard;

/**
 * @psalm-immutable
 */
final class StringKey implements Key
{
    public function __construct(private readonly string $key)
    {}

    #[NoDiscard]
    public function __toString(): string
    {
        return $this->key;
    }
}
