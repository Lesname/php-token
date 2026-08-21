<?php

declare(strict_types=1);

namespace LesToken\Signer;

/**
 * @psalm-mutable
 */
interface Signer
{
    /**
     * @psalm-impure
     */
    public function sign(string $data): string;

    /**
     * @psalm-impure
     */
    public function verify(string $data, string $signature): bool;

    /**
     * @psalm-pure
     */
    public function getEncryptionName(): string;

    /**
     * @psalm-pure
     */
    public function getAlgorithm(): string;
}
