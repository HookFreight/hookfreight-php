# hookfreight-php

Official PHP SDK for [HookFreight](https://hookfreight.com).

## Installation

```bash
composer require hookfreight/hookfreight
```

## Quick Start

```php
<?php

require 'vendor/autoload.php';

use HookFreight\Config;
use HookFreight\HookFreight;

$hf = new HookFreight(new Config(apiKey: 'hf_sk_...'));

$deliveries = $hf->deliveries->list(['limit' => 10]);
print_r($deliveries);
```

## Features

- Apps: list/create/get/update/delete
- Endpoints: list/create/get/update/delete
- Events: list/get/listByEndpoint/replay
- Deliveries: list/listByEvent/retry/queueStats
- HookFreight Cloud and self-hosted base URL support
- Typed exception hierarchy for API and network failures

## License

Apache-2.0
