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

namespace RenzoJohnson\Mailgun\Message;

final class Email
{
    private string $from;
    private string $to;
    private string $subject;
    private ?string $text;
    private ?string $html;
    private ?string $cc;
    private ?string $bcc;
    private ?string $replyTo;

    /** @var array<string, string> */
    private array $customHeaders = [];

    /** @var array<string, string> */
    private array $variables = [];

    /** @var string[] */
    private array $tags = [];

    public function __construct(
        string $from,
        string $to,
        string $subject,
        ?string $text = null,
        ?string $html = null,
    ) {
        $this->from = $from;
        $this->to = $to;
        $this->subject = $subject;
        $this->text = $text;
        $this->html = $html;
        $this->cc = null;
        $this->bcc = null;
        $this->replyTo = null;
    }

    public function cc(string $cc): self
    {
        $this->cc = $cc;
        return $this;
    }

    public function bcc(string $bcc): self
    {
        $this->bcc = $bcc;
        return $this;
    }

    public function replyTo(string $replyTo): self
    {
        $this->replyTo = $replyTo;
        return $this;
    }

    public function header(string $name, string $value): self
    {
        $this->customHeaders['h:' . $name] = $value;
        return $this;
    }

    public function variable(string $name, string $value): self
    {
        $this->variables['v:' . $name] = $value;
        return $this;
    }

    public function tag(string $tag): self
    {
        $this->tags[] = $tag;
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'from' => $this->from,
            'to' => $this->to,
            'subject' => $this->subject,
        ];

        if ($this->text !== null) {
            $data['text'] = $this->text;
        }

        if ($this->html !== null) {
            $data['html'] = $this->html;
        }

        if ($this->cc !== null) {
            $data['cc'] = $this->cc;
        }

        if ($this->bcc !== null) {
            $data['bcc'] = $this->bcc;
        }

        if ($this->replyTo !== null) {
            $data['h:Reply-To'] = $this->replyTo;
        }

        foreach ($this->customHeaders as $key => $value) {
            $data[$key] = $value;
        }

        foreach ($this->variables as $key => $value) {
            $data[$key] = $value;
        }

        foreach ($this->tags as $tag) {
            $data['o:tag'] = $tag;
        }

        return $data;
    }
}
