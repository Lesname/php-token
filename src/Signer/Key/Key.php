<?php

declare(strict_types=1);

namespace LesToken\Signer\Key;

use NoDiscard;

/**
 * @psalm-mutable
 */
interface Key
{
    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function __toString(): string;
}
