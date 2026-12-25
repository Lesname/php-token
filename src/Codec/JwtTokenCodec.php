<?php

declare(strict_types=1);

namespace LesToken\Codec;

use Override;
use NoDiscard;
use JsonException;
use Time\Duration;
use Psr\Clock\ClockInterface;
use LesToken\Codec\Exception\InvalidFormat;
use LesToken\Codec\Exception\InvalidSignature;
use LesToken\Signer\Signer;
use RuntimeException;
use Throwable;

/**
 * @psalm-mutable
 */
final class JwtTokenCodec implements TokenCodec
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(
        private readonly ClockInterface $clock,
        private readonly Signer $signer,
    ) {}

    /**
     * @throws JsonException
     *
     * @psalm-impure
     */
    #[Override]
    #[NoDiscard]
    public function encode(mixed $data, Duration $expires): string
    {
        if (!is_array($data)) {
            throw new RuntimeException('JWT only supports array');
        }

        $header = [
            'alg' => $this->getAlgorithName(),
            'typ' => 'JWT',
        ];

        $now = $this->clock->now()->getTimestamp();

        $data['nbf'] = $now;
        $data['iat'] = $now;
        $data['exp'] = $now + $expires->seconds;

        $partial = $this->urlEncode($this->jsonEncode($header))
            . '.' . $this->urlEncode($this->jsonEncode($data));

        return $partial
            . '.' . $this->urlEncode($this->signer->sign($partial));
    }

    /**
     * @throws InvalidFormat
     * @throws InvalidSignature
     *
     * @psalm-impure
     */
    #[Override]
    #[NoDiscard]
    public function decode(string $token): mixed
    {
        if (preg_match('#^([a-zA-Z\d_-]+)\.([a-zA-Z\d_-]+)\.([a-zA-Z\d_-]+)$#', $token, $matches) !== 1) {
            throw new InvalidFormat();
        }

        try {
            $header = $this->jsonDecode($this->urlDecode($matches[1]));
        } catch (Throwable $e) {
            throw new InvalidFormat('Failed header', previous: $e);
        }

        if (!is_array($header)) {
            throw new InvalidFormat('Failed header, exepect array got ' . get_debug_type($header));
        }

        if (!isset($header['typ']) || $header['typ'] !== 'JWT') {
            throw new InvalidFormat('Failed header.typ');
        }

        if (!isset($header['alg']) || !is_string($header['alg']) || $header['alg'] !== $this->getAlgorithName()) {
            throw new InvalidFormat('Failed header.alg');
        }

        try {
            $claims = $this->jsonDecode($this->urlDecode($matches[2]));
        } catch (Throwable $e) {
            throw new InvalidFormat('Failed claims', previous: $e);
        }

        if (!is_array($claims)) {
            throw new InvalidFormat('Failed claims, exepect array got ' . get_debug_type($claims));
        }

        if (isset($claims['nbf'])) {
            if (!is_int($claims['nbf'])) {
                throw new InvalidFormat('Failed claims.nbf');
            }

            if ($claims['nbf'] > time()) {
                throw new RuntimeException();
            }
        }

        if (isset($claims['exp'])) {
            if (!is_int($claims['exp'])) {
                throw new InvalidFormat('Failed claims.exp');
            }

            if ($claims['exp'] < time()) {
                throw new RuntimeException();
            }
        }

        try {
            $signature = $this->urlDecode($matches[3]);
        } catch (Throwable $e) {
            throw new InvalidFormat('Failed signature', previous: $e);
        }

        if (!$this->signer->verify("{$matches[1]}.{$matches[2]}", $signature)) {
            throw new InvalidSignature();
        }

        return $claims;
    }

    /**
     * @throws JsonException
     *
     * @psalm-pure
     */
    #[NoDiscard]
    private function jsonEncode(mixed $input): string
    {
        // @phpstan-ignore possiblyImpure.functionCall
        return json_encode($input, flags: JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @throws JsonException
     *
     * @psalm-pure
     */
    #[NoDiscard]
    private function jsonDecode(string $input): mixed
    {
        return json_decode($input, true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * @psalm-pure
     */
    private function urlEncode(string $input): string
    {
        return str_replace(
            ['+', '/', '='],
            ['-', '_', ''],
            base64_encode($input),
        );
    }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    private function urlDecode(string $input): string
    {
        $modulo = strlen($input) % 4;
        $input .= $modulo > 0
            ? str_repeat('=', 4 - $modulo)
            : '';

        $input = str_replace(
            ['-', '_'],
            ['+', '/'],
            $input,
        );

        $decoded = base64_decode($input, true);

        if (!is_string($decoded)) {
            throw new RuntimeException();
        }

        return $decoded;
    }

    /**
     * @psalm-mutation-free
     */
    #[NoDiscard]
    private function getAlgorithName(): string
    {
        $algorithm = match ($this->signer->getEncryptionName()) {
            'hmac' => 'H',
            'rsa' => 'R',
            default => throw new RuntimeException(),
        };

        $algorithm .= match ($this->signer->getAlgorithm()) {
            'sha256' => 'S256',
            'sha384' => 'S384',
            'sha512' => 'S512',
            default => throw new RuntimeException(),
        };

        return $algorithm;
    }
}
