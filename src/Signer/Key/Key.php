<?php

declare(strict_types=1);

namespace LesToken\Signer\Key;

/**
 * @psalm-mutable
 */
interface Key
{
    /**
     * @psalm-impure
     */
    public function __toString(): string;
}
