<?php

declare(strict_types=1);

namespace LesToken\Codec;

use NoDiscard;
use Psr\Clock\ClockInterface;
use LesToken\Signer\SignerHelper;
use Psr\Container\ContainerInterface;

final class JwtTokenCodecFactory
{
    #[NoDiscard]
    public function __invoke(ContainerInterface $container): JwtTokenCodec
    {
        $clock = $container->get(ClockInterface::class);
        assert($clock instanceof ClockInterface);

        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config[JwtTokenCodec::class]));
        assert(is_array($config[JwtTokenCodec::class]['signer']));

        $signer = SignerHelper::fromConfig($config[JwtTokenCodec::class]['signer']);

        return new JwtTokenCodec($clock, $signer);
    }
}
