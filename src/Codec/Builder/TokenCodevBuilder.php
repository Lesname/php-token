<?php

declare(strict_types=1);

namespace LesToken\Codec\Builder;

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
    public function build(array $config): TokenCodec;
}
