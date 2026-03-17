<?php

/**
 * Mailgun API
 *
 * @package   RenzoJohnson\Mailgun
 * @author    Renzo Johnson <hello@renzojohnson.com>
 * @copyright 2026 Renzo Johnson
 * @license   MIT
 * @link      https://renzojohnson.com
 */

declare(strict_types=1);

namespace RenzoJohnson\Mailgun\Http;

use RenzoJohnson\Mailgun\Exception\ApiException;

final class Client
{
    private const BASE_URL = 'https://api.mailgun.net/v3';

    private string $apiKey;
    private int $timeout;

    public function __construct(string $apiKey, int $timeout = 30)
    {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('Mailgun API key cannot be empty.');
        }

        $this->apiKey = $apiKey;
        $this->timeout = $timeout;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function post(string $endpoint, array $data): array
    {
        $url = self::BASE_URL . '/' . ltrim($endpoint, '/');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_USERPWD => 'api:' . $this->apiKey,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new ApiException('Mailgun API request failed: ' . $error);
        }

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode((string) $response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException('Invalid JSON response from Mailgun API.');
        }

        if ($httpCode >= 400) {
            $message = $decoded['message'] ?? 'Unknown error';
            throw new ApiException(
                sprintf('Mailgun API error (%d): %s', $httpCode, $message),
                $httpCode
            );
        }

        return $decoded;
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $params = []): array
    {
        $url = self::BASE_URL . '/' . ltrim($endpoint, '/');

        if ($params !== []) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_USERPWD => 'api:' . $this->apiKey,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new ApiException('Mailgun API request failed: ' . $error);
        }

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode((string) $response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException('Invalid JSON response from Mailgun API.');
        }

        if ($httpCode >= 400) {
            $message = $decoded['message'] ?? 'Unknown error';
            throw new ApiException(
                sprintf('Mailgun API error (%d): %s', $httpCode, $message),
                $httpCode
            );
        }

        return $decoded;
    }
}
