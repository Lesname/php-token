<?php

declare(strict_types=1);

namespace LesToken\Signer;

use Override;
use NoDiscard;

abstract class AbstractSigner implements Signer
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(protected readonly string $algorithm)
    {}

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function getAlgorithm(): string
    {
        return $this->algorithm;
    }
}
