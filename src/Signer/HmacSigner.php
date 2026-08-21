<?php

declare(strict_types=1);

namespace LesToken\Signer;

use Override;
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
     * @psalm-mutation-free
     */
    #[Override]
    public function sign(string $data): string
    {
        return hash_hmac($this->getAlgorithm(), $data, (string)$this->key, true);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    public function verify(string $data, string $signature): bool
    {
        return hash_equals($this->sign($data), $signature);
    }

    /**
     * @psalm-pure
     */
    #[Override]
    public function getEncryptionName(): string
    {
        return 'hmac';
    }
}
