<?php

declare(strict_types=1);

namespace Hookfreight;

use Hookfreight\Services\AppsService;
use Hookfreight\Services\DeliveriesService;
use Hookfreight\Services\EndpointsService;
use Hookfreight\Services\EventsService;

final class Hookfreight
{
    public AppsService $apps;
    public EndpointsService $endpoints;
    public EventsService $events;
    public DeliveriesService $deliveries;

    public function __construct(?Config $config = null)
    {
        $http = new HttpClient($config ?? new Config());

        $this->apps = new AppsService($http);
        $this->endpoints = new EndpointsService($http);
        $this->events = new EventsService($http);
        $this->deliveries = new DeliveriesService($http);
    }
}
