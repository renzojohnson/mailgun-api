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

namespace RenzoJohnson\Mailgun;

use RenzoJohnson\Mailgun\Http\Client;
use RenzoJohnson\Mailgun\Message\Email;

final class Mailgun
{
    private Client $client;
    private string $domain;

    public function __construct(
        string $apiKey,
        string $domain,
        int $timeout = 30,
    ) {
        if ($domain === '') {
            throw new \InvalidArgumentException('Mailgun domain cannot be empty.');
        }

        $this->client = new Client($apiKey, $timeout);
        $this->domain = $domain;
    }

    /**
     * Send an email.
     *
     * @return array<string, mixed> Mailgun API response with id and message
     */
    public function send(Email $email): array
    {
        return $this->client->post(
            $this->domain . '/messages',
            $email->toArray()
        );
    }

    /**
     * Send a simple text email.
     *
     * @return array<string, mixed>
     */
    public function sendText(string $from, string $to, string $subject, string $text): array
    {
        $email = new Email($from, $to, $subject, text: $text);

        return $this->send($email);
    }

    /**
     * Send an HTML email.
     *
     * @return array<string, mixed>
     */
    public function sendHtml(string $from, string $to, string $subject, string $html, ?string $text = null): array
    {
        $email = new Email($from, $to, $subject, text: $text, html: $html);

        return $this->send($email);
    }

    /**
     * Get sending events for the domain.
     *
     * @param array<string, mixed> $params Filter params (event, recipient, limit, etc.)
     * @return array<string, mixed>
     */
    public function getEvents(array $params = []): array
    {
        return $this->client->get($this->domain . '/events', $params);
    }

    /**
     * Get domain info.
     *
     * @return array<string, mixed>
     */
    public function getDomainInfo(): array
    {
        return $this->client->get('domains/' . $this->domain);
    }

    /**
     * List all domains on the account.
     *
     * @return array<string, mixed>
     */
    public function listDomains(): array
    {
        return $this->client->get('domains');
    }

    /**
     * Validate an email address (requires Mailgun validation API key).
     *
     * @return array<string, mixed>
     */
    public function validateEmail(string $email): array
    {
        return $this->client->get('address/validate', ['address' => $email]);
    }

    /**
     * Get message delivery stats for the domain.
     *
     * @return array<string, mixed>
     */
    public function getStats(string $event = 'delivered', int $duration = 7): array
    {
        return $this->client->get($this->domain . '/stats/total', [
            'event' => $event,
            'duration' => $duration . 'd',
        ]);
    }
}
