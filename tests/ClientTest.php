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

namespace RenzoJohnson\Mailgun\Tests;

use PHPUnit\Framework\TestCase;
use RenzoJohnson\Mailgun\Http\Client;

final class ClientTest extends TestCase
{
    public function testConstructorAcceptsValidKey(): void
    {
        $client = new Client('key-abc123def456');

        $this->assertInstanceOf(Client::class, $client);
    }

    public function testConstructorRejectsEmptyKey(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Mailgun API key cannot be empty');

        new Client('');
    }

    public function testConstructorAcceptsCustomTimeout(): void
    {
        $client = new Client('key-abc123def456', 60);

        $this->assertInstanceOf(Client::class, $client);
    }
}
