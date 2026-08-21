<?php

declare(strict_types=1);

namespace LesToken\Signer\Key\Builder;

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
    public function build(array $config): Key;
}
