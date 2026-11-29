<?php

declare(strict_types=1);

namespace LesToken\Codec\Builder;

use Override;
use LesToken\Codec\TokenCodec;
use LesToken\Signer\SignerHelper;
use LesToken\Codec\JwtTokenCodec;
use Symfony\Component\Clock\NativeClock;

/**
 * @deprecated
 */
final class JwtTokenCodecBuilder implements TokenCodevBuilder
{
    /**
     * @param array<mixed> $config
     */
    #[Override]
    public function build(array $config): TokenCodec
    {
        assert(is_array($config['signer']));
        $signer = SignerHelper::fromConfig($config['signer']);

        return new JwtTokenCodec(new NativeClock(), $signer);
    }
}
