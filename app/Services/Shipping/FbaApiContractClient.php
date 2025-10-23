<?php

namespace App\Services\Shipping;

use App\Services\Shipping\Dto\FulfillmentRequestDto;
use App\Services\Shipping\Dto\FulfillmentResponseDto;
use App\Validators\ApiSchemaValidator;
use App\Exceptions\ShippingException;

class FbaApiContractClient
{
    private const FIXTURES_PATH = __DIR__ . '/../../Fixtures/FbaApi/';

    public function __construct(
        private readonly ApiSchemaValidator $validator = new ApiSchemaValidator()
    ) {}

    public function fulfillOrder(FulfillmentRequestDto $request): FulfillmentResponseDto
    {
        // Load createFulfillmentOrder fixture
        $createOrderData = $this->loadFixture('createFulfillmentOrder.json');
        $this->validator->validateFulfillmentRequest($createOrderData);

        // Load getFulfillmentOrder fixture
        $fulfillmentOrderData = $this->loadFixture('getFulfillmentOrder.json');
        $this->validator->validateFulfillmentOrder($fulfillmentOrderData);

        // Load getPackageTrackingDetails fixture
        $trackingData = $this->loadFixture('getPackageTrackingDetails.json');
        $this->validator->validateTrackingDetails($trackingData);

        // Create response DTO with tracking number from fixture
        return new FulfillmentResponseDto(
            fulfillmentOrderId: $fulfillmentOrderData['fulfillmentOrderId'],
            fulfillmentOrderStatus: $fulfillmentOrderData['fulfillmentOrderStatus'],
            trackingNumber: $trackingData['trackingNumber'],
            fulfillmentShipments: $fulfillmentOrderData['fulfillmentShipments'] ?? []
        );
    }

    private function loadFixture(string $filename): array
    {
        $filePath = self::FIXTURES_PATH . $filename;
        
        if (!file_exists($filePath)) {
            throw new ShippingException("Fixture file not found: {$filename}");
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new ShippingException("Failed to read fixture file: {$filename}");
        }

        $data = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ShippingException("Invalid JSON in fixture file: {$filename}");
        }

        return $data;
    }
}
