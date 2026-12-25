<?php

declare(strict_types=1);

namespace LesToken\Codec\Builder;

use NoDiscard;
use LesToken\Codec\TokenCodec;
use Psr\Container\ContainerInterface;

interface TokenCodecBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @psalm-impure
     */
    #[NoDiscard]
    public function make(
        ContainerInterface $container,
        array $config
    ): TokenCodec;
}
