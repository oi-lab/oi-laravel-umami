---
title: Overview
description: How to query analytics and manage resources with OI Laravel Umami
section: usage
order: 1
---

# Usage

There are two ways to call the package:

```php
use OiLab\OiLaravelUmami\Facades\Umami;

$stats = Umami::stats();
```

```php
use OiLab\OiLaravelUmami\Client;

public function __construct(private Client $umami) {}

$stats = $this->umami->stats();
```

Every method returns a typed [spatie/laravel-data](https://spatie.be/docs/laravel-data)
DTO (or a `Collection` of them). Explore:

- [Reporting](reporting.md) — stats, active visitors, pageviews, metrics.
- [Websites & users](websites-and-users.md) — management CRUD.
- [TypeScript DTOs](typescript-dtos.md) — generating front-end interfaces.
