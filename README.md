# Mailgun API

[![Latest Version](https://img.shields.io/packagist/v/renzojohnson/mailgun-api.svg)](https://packagist.org/packages/renzojohnson/mailgun-api)
[![PHP Version](https://img.shields.io/packagist/php-v/renzojohnson/mailgun-api.svg)](https://packagist.org/packages/renzojohnson/mailgun-api)
[![License](https://img.shields.io/packagist/l/renzojohnson/mailgun-api.svg)](https://github.com/renzojohnson/mailgun-api/blob/main/LICENSE)

Lightweight PHP wrapper for Mailgun API. Send emails, validate addresses, manage domains. Zero dependencies beyond ext-curl.

**Author:** [Renzo Johnson](https://renzojohnson.com)

## Requirements

- **PHP 8.4 or higher**
- `ext-curl`
- `ext-json`

## Installation

```bash
composer require renzojohnson/mailgun-api
```

## Quick Start

```php
use RenzoJohnson\Mailgun\Mailgun;

$mailgun = new Mailgun('key-your-api-key', 'mg.yourdomain.com');

// Send a simple text email
$mailgun->sendText(
    'sender@mg.yourdomain.com',
    'recipient@example.com',
    'Hello from Mailgun',
    'This is the email body.'
);
```

## Send HTML Email

```php
$mailgun->sendHtml(
    'sender@mg.yourdomain.com',
    'recipient@example.com',
    'Welcome!',
    '<h1>Welcome</h1><p>Thanks for signing up.</p>',
    'Welcome! Thanks for signing up.' // optional plain text fallback
);
```

## Advanced Email Builder

```php
use RenzoJohnson\Mailgun\Message\Email;

$email = new Email(
    'sender@mg.yourdomain.com',
    'recipient@example.com',
    'Order Confirmation',
    text: 'Your order has been confirmed.',
    html: '<h1>Order Confirmed</h1>'
);

$email->cc('manager@example.com')
    ->bcc('archive@example.com')
    ->replyTo('support@example.com')
    ->header('X-Campaign', 'welcome-series')
    ->variable('order_id', '12345')
    ->tag('transactional');

$mailgun->send($email);
```

## Domain Info

```php
// Get domain details
$info = $mailgun->getDomainInfo();

// List all domains
$domains = $mailgun->listDomains();
```

## Events & Stats

```php
// Get sending events
$events = $mailgun->getEvents(['event' => 'delivered', 'limit' => 10]);

// Get delivery stats (last 7 days)
$stats = $mailgun->getStats('delivered', 7);
```

## Email Validation

```php
// Validate an email address (requires validation API key)
$result = $mailgun->validateEmail('user@example.com');
```

## Error Handling

```php
use RenzoJohnson\Mailgun\Exception\ApiException;

try {
    $mailgun->sendText('from@mg.example.com', 'to@example.com', 'Test', 'Body');
} catch (ApiException $e) {
    echo $e->getMessage(); // "Mailgun API error (401): Forbidden"
}
```

## Links

- [Packagist](https://packagist.org/packages/renzojohnson/mailgun-api)
- [GitHub](https://github.com/renzojohnson/mailgun-api)
- [Issues](https://github.com/renzojohnson/mailgun-api/issues)
- [Author](https://renzojohnson.com)

## License

MIT License. Copyright (c) 2026 [Renzo Johnson](https://renzojohnson.com).
