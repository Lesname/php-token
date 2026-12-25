<?php

declare(strict_types=1);

namespace LesToken\Signer\Builder;

use NoDiscard;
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
    #[NoDiscard]
    public function build(array $config): Signer;
}
