<?php

namespace App\Contracts;

interface ShippingServiceInterface
{
    public function ship(string $orderId): string;
}

