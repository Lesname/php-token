<?php

declare(strict_types=1);

namespace LesToken\Codec;

use Psr\Container\ContainerInterface;

/**
 * @deprecated will be dropped
 */
final class TokenCodecFactory
{
    public function __invoke(ContainerInterface $container): TokenCodec
    {
        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config[TokenCodec::class]));

        return TokenCodecHelper::fromConfig($config[TokenCodec::class]);
    }
}
