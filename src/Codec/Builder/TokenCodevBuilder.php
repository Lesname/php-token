<?php

declare(strict_types=1);

namespace LesToken\Codec\Builder;

use NoDiscard;
use LesToken\Codec\TokenCodec;

/**
 * @psalm-mutable
 *
 * @deprecated
 */
interface TokenCodevBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @psalm-impure
     */
    #[NoDiscard]
    public function build(array $config): TokenCodec;
}
