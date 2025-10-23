<?php

namespace App\Contracts;

interface RealShippingServiceInterface
{
    public function ship(string $orderId): string;
    
    public function getTrackingInfo(string $trackingNumber): array;
    
    public function getOrderStatus(string $orderId): array;
}
