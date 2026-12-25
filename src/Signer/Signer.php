<?php

declare(strict_types=1);

namespace LesToken\Signer;

use NoDiscard;

/**
 * @psalm-mutable
 */
interface Signer
{
    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function sign(string $data): string;

    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function verify(string $data, string $signature): bool;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function getEncryptionName(): string;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function getAlgorithm(): string;
}
