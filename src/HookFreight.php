<?php

declare(strict_types=1);

namespace HookFreight;

use HookFreight\Services\AppsService;
use HookFreight\Services\DeliveriesService;
use HookFreight\Services\EndpointsService;
use HookFreight\Services\EventsService;

final class HookFreight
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
