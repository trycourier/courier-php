# Courier PHP SDK

The Courier PHP SDK provides typed access to the Courier REST API from PHP applications. Use it to send notifications, manage user profiles, check message status, issue JWT tokens for client-side SDKs, and more.

## Installation

```bash
composer require trycourier/courier
```

The SDK needs a PSR-18 HTTP client and PSR-17 factories. If your project doesn't have them, install a package that provides both (e.g. `composer require guzzlehttp/guzzle`).

Requires PHP 8.1+.

## Quick Start

```php
<?php

use Courier\Client;

$client = new Client(apiKey: getenv('COURIER_API_KEY'));

$response = $client->send->message(
  message: [
    'to' => ['userID' => 'your_user_id'],
    'template' => 'your_template_id',
    'data' => ['foo' => 'bar'],
  ],
);

var_dump($response->requestID);
```

The client reads `COURIER_API_KEY` from your environment automatically.

## Documentation

Full documentation: **[courier.com/docs/sdk-libraries/php](https://www.courier.com/docs/sdk-libraries/php/)**

- [Quickstart](https://www.courier.com/docs/getting-started/quickstart/)
- [Send API](https://www.courier.com/docs/platform/sending/send-message/)
- [API Reference](https://www.courier.com/docs/reference/get-started/)
