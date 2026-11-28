<?php

declare(strict_types=1);

namespace LesToken\Signer;

use Override;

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
    public function getAlgorithm(): string
    {
        return $this->algorithm;
    }
}
