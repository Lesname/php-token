<?php

declare(strict_types=1);

namespace LesToken\Signer\Key;

use NoDiscard;
use LesToken\Signer\Key\Builder\KeyBuilder;

final class KeyHelper
{
    /**
     * @param array<mixed> $config
     */
    #[NoDiscard]
    public static function fromConfig(array $config): Key
    {
        assert(is_string($config['builder']));
        assert(is_subclass_of($config['builder'], KeyBuilder::class));

        $builder = new $config['builder']();

        assert(is_array($config['config']));

        return $builder->build($config['config']);
    }
}
