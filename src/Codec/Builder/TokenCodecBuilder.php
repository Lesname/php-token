<?php

declare(strict_types=1);

namespace LesToken\Codec\Builder;

use LesToken\Codec\TokenCodec;
use Psr\Container\ContainerInterface;

interface TokenCodecBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @psalm-impure
     */
    public function make(
        ContainerInterface $container,
        array $config
    ): TokenCodec;
}
