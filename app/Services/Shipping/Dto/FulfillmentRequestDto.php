<?php

namespace App\Services\Shipping\Dto;

class FulfillmentRequestDto
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $marketplaceId,
        public readonly string $displayableOrderId,
        public readonly string $displayableOrderDate,
        public readonly string $displayableOrderComment,
        public readonly string $shippingSpeedCategory,
        public readonly array $destinationAddress,
        public readonly array $items
    ) {}

    public function toArray(): array
    {
        return [
            'orderId' => $this->orderId,
            'marketplaceId' => $this->marketplaceId,
            'displayableOrderId' => $this->displayableOrderId,
            'displayableOrderDate' => $this->displayableOrderDate,
            'displayableOrderComment' => $this->displayableOrderComment,
            'shippingSpeedCategory' => $this->shippingSpeedCategory,
            'destinationAddress' => $this->destinationAddress,
            'items' => $this->items,
        ];
    }
}

