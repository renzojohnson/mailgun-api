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
use RenzoJohnson\Mailgun\Mailgun;

final class MailgunTest extends TestCase
{
    public function testConstructorAcceptsValidKeyAndDomain(): void
    {
        $mailgun = new Mailgun('key-abc123def456', 'mg.example.com');

        $this->assertInstanceOf(Mailgun::class, $mailgun);
    }

    public function testConstructorRejectsEmptyApiKey(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Mailgun API key cannot be empty');

        new Mailgun('', 'mg.example.com');
    }

    public function testConstructorRejectsEmptyDomain(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Mailgun domain cannot be empty');

        new Mailgun('key-abc123def456', '');
    }
}
