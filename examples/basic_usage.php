<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Hookfreight\Config;
use Hookfreight\Hookfreight;

$hf = new Hookfreight(new Config(apiKey: getenv('HOOKFREIGHT_API_KEY') ?: null));

$result = $hf->deliveries->list(['limit' => 10]);
print_r($result);
