<?php

declare(strict_types=1);

namespace LesToken\Signer;

use Override;
use NoDiscard;
use RuntimeException;
use LesToken\Signer\Key\Key;

final class RsaSigner extends AbstractSigner
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(
        private readonly Key $keyPrivate,
        private readonly Key $keyPublic,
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
        $success = openssl_sign(
            $data,
            $signature,
            (string)$this->keyPrivate,
            $this->getAlgorithm(),
        );

        if ($success === false) {
            throw new RuntimeException();
        }

        /** @psalm-suppress TypeDoesNotContainType */
        if (!is_string($signature)) {
            throw new RuntimeException();
        }

        return $signature;
    }

    /**
     * @psalm-impure
     */
    #[Override]
    #[NoDiscard]
    public function verify(string $data, string $signature): bool
    {
        return openssl_verify(
            $data,
            $signature,
            (string)$this->keyPublic,
            $this->getAlgorithm(),
        ) === 1;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function getEncryptionName(): string
    {
        return 'rsa';
    }
}
