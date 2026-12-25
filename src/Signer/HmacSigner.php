<?php

declare(strict_types=1);

namespace LesToken\Signer;

use Override;
use NoDiscard;
use LesToken\Signer\Key\Key;

final class HmacSigner extends AbstractSigner
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(
        private readonly Key $key,
        string $algorithm,
    ) {
        parent::__construct($algorithm);
    }

    /**
     * @psalm-impure
     */
    #[Override]
    #[NoDiscard]
    public function sign(string $data): string
    {
        return hash_hmac($this->getAlgorithm(), $data, (string)$this->key, true);
    }

    /**
     * @psalm-impure
     */
    #[Override]
    #[NoDiscard]
    public function verify(string $data, string $signature): bool
    {
        return hash_equals($this->sign($data), $signature);
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function getEncryptionName(): string
    {
        return 'hmac';
    }
}
