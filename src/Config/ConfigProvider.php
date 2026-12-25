<?php

declare(strict_types=1);

namespace LesToken\Config;

use NoDiscard;
use LesToken\Codec;

/**
 * @psalm-immutable
 */
final class ConfigProvider
{
    /**
     * @return array<string, mixed>
     *
     * @psalm-pure
     */
    #[NoDiscard]
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    // @phpstan-ignore classConstant.deprecatedClass
                    Codec\TokenCodec::class => Codec\TokenCodecFactory::class,

                    Codec\JwtTokenCodec::class => Codec\JwtTokenCodecFactory::class,
                ],
            ],
        ];
    }
}
