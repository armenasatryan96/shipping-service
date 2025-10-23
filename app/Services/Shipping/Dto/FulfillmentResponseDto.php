<?php

namespace App\Services\Shipping\Dto;

class FulfillmentResponseDto
{
    public function __construct(
        public readonly string $fulfillmentOrderId,
        public readonly string $fulfillmentOrderStatus,
        public readonly string $trackingNumber,
        public readonly array $fulfillmentShipments
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            fulfillmentOrderId: $data['fulfillmentOrderId'] ?? '',
            fulfillmentOrderStatus: $data['fulfillmentOrderStatus'] ?? '',
            trackingNumber: $data['trackingNumber'] ?? '',
            fulfillmentShipments: $data['fulfillmentShipments'] ?? []
        );
    }

    public function toArray(): array
    {
        return [
            'fulfillmentOrderId' => $this->fulfillmentOrderId,
            'fulfillmentOrderStatus' => $this->fulfillmentOrderStatus,
            'trackingNumber' => $this->trackingNumber,
            'fulfillmentShipments' => $this->fulfillmentShipments,
        ];
    }
}

