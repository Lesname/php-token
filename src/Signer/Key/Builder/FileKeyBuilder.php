<?php

declare(strict_types=1);

namespace LesToken\Signer\Key\Builder;

use Override;
use RuntimeException;
use LesToken\Signer\Key\FileKey;
use LesToken\Signer\Key\Key;

final class FileKeyBuilder implements KeyBuilder
{
    /**
     * @param array<mixed> $config
     *
     * @psalm-pure
     */
    #[Override]
    public function build(array $config): Key
    {
        if (!is_string($config['file'])) {
            throw new RuntimeException();
        }

        return new FileKey($config['file']);
    }
}
