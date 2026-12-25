<?php

declare(strict_types=1);

namespace LesToken\Codec\Builder;

use Override;
use NoDiscard;
use Psr\Clock\ClockInterface;
use LesToken\Codec\TokenCodec;
use LesToken\Signer\SignerHelper;
use LesToken\Codec\JwtTokenCodec;
use Psr\Container\ContainerInterface;
use Symfony\Component\Clock\NativeClock;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;

// @phpstan-ignore class.implementsDeprecatedInterface
final class JwtTokenCodecBuilder implements TokenCodevBuilder, TokenCodecBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @deprecated
     */
    #[Override]
    #[NoDiscard]
    public function build(array $config): TokenCodec
    {
        assert(is_array($config['signer']));
        $signer = SignerHelper::fromConfig($config['signer']);

        return new JwtTokenCodec(new NativeClock(), $signer);
    }

    /**
     * @param array<mixed> $config
     *
     * @throws NotFoundExceptionInterface
     * @throws ContainerExceptionInterface
     */
    #[Override]
    #[NoDiscard]
    public function make(ContainerInterface $container, array $config): TokenCodec
    {
        $clock = $container->get(ClockInterface::class);
        assert($clock instanceof ClockInterface);

        assert(is_array($config['signer']));
        $signer = SignerHelper::fromConfig($config['signer']);

        return new JwtTokenCodec($clock, $signer);
    }
}
