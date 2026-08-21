<?php

declare(strict_types=1);

namespace LesToken\Signer\Builder;

use LesToken\Signer\Signer;

/**
 * @psalm-mutable
 */
interface SignerBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @psalm-impure
     */
    public function build(array $config): Signer;
}
