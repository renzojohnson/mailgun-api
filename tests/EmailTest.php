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
use RenzoJohnson\Mailgun\Message\Email;

final class EmailTest extends TestCase
{
    public function testBasicTextEmail(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Test Subject',
            text: 'Hello, World!'
        );

        $data = $email->toArray();

        $this->assertSame('sender@example.com', $data['from']);
        $this->assertSame('recipient@example.com', $data['to']);
        $this->assertSame('Test Subject', $data['subject']);
        $this->assertSame('Hello, World!', $data['text']);
        $this->assertArrayNotHasKey('html', $data);
    }

    public function testHtmlEmail(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'HTML Test',
            html: '<h1>Hello</h1>'
        );

        $data = $email->toArray();

        $this->assertSame('<h1>Hello</h1>', $data['html']);
        $this->assertArrayNotHasKey('text', $data);
    }

    public function testTextAndHtmlEmail(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Both',
            text: 'Plain text',
            html: '<p>HTML</p>'
        );

        $data = $email->toArray();

        $this->assertSame('Plain text', $data['text']);
        $this->assertSame('<p>HTML</p>', $data['html']);
    }

    public function testCcAndBcc(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'CC Test',
            text: 'Hello'
        );

        $email->cc('cc@example.com')->bcc('bcc@example.com');

        $data = $email->toArray();

        $this->assertSame('cc@example.com', $data['cc']);
        $this->assertSame('bcc@example.com', $data['bcc']);
    }

    public function testReplyTo(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Reply Test',
            text: 'Hello'
        );

        $email->replyTo('reply@example.com');

        $data = $email->toArray();

        $this->assertSame('reply@example.com', $data['h:Reply-To']);
    }

    public function testCustomHeaders(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Header Test',
            text: 'Hello'
        );

        $email->header('X-Custom', 'value123');

        $data = $email->toArray();

        $this->assertSame('value123', $data['h:X-Custom']);
    }

    public function testVariables(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Var Test',
            text: 'Hello'
        );

        $email->variable('campaign', 'welcome');

        $data = $email->toArray();

        $this->assertSame('welcome', $data['v:campaign']);
    }

    public function testTags(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Tag Test',
            text: 'Hello'
        );

        $email->tag('onboarding');

        $data = $email->toArray();

        $this->assertSame('onboarding', $data['o:tag']);
    }

    public function testFluentInterface(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Fluent Test',
            text: 'Hello'
        );

        $result = $email->cc('cc@example.com')
            ->bcc('bcc@example.com')
            ->replyTo('reply@example.com')
            ->header('X-Foo', 'bar')
            ->variable('id', '42')
            ->tag('test');

        $this->assertSame($email, $result);
    }

    public function testNoCcBccByDefault(): void
    {
        $email = new Email(
            'sender@example.com',
            'recipient@example.com',
            'Default Test',
            text: 'Hello'
        );

        $data = $email->toArray();

        $this->assertArrayNotHasKey('cc', $data);
        $this->assertArrayNotHasKey('bcc', $data);
        $this->assertArrayNotHasKey('h:Reply-To', $data);
    }
}
