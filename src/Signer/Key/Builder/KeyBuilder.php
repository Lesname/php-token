<?php

declare(strict_types=1);

namespace LesToken\Signer\Key\Builder;

use NoDiscard;
use LesToken\Signer\Key\Key;

/**
 * @psalm-mutable
 */
interface KeyBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @psalm-impure
     */
    #[NoDiscard]
    public function build(array $config): Key;
}
