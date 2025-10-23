<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\Shipping\AmazonShippingService;
use App\Services\Shipping\FbaApiContractClient;
use App\Services\Shipping\Dto\FulfillmentRequestDto;
use App\Services\Shipping\Dto\FulfillmentResponseDto;
use App\Exceptions\ShippingException;

class ShippingServiceTest extends TestCase
{
    private AmazonShippingService $shippingService;
    private FbaApiContractClient $apiClient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->apiClient = new FbaApiContractClient();
        $this->shippingService = new AmazonShippingService($this->apiClient);
    }

    public function testShipReturnsCorrectTrackingNumber(): void
    {
        $orderId = 'ORDER123';
        $trackingNumber = $this->shippingService->ship($orderId);
        
        $this->assertEquals('FBA12345TEST', $trackingNumber);
    }

    public function testShipWithDifferentOrderId(): void
    {
        $orderId = 'ORDER456';
        $trackingNumber = $this->shippingService->ship($orderId);
        
        $this->assertEquals('FBA12345TEST', $trackingNumber);
    }

    public function testFbaApiContractClientLoadsFixtures(): void
    {
        $request = new FulfillmentRequestDto(
            orderId: 'ORDER123',
            marketplaceId: 'ATVPDKIKX0DER',
            displayableOrderId: 'ORDER123',
            displayableOrderDate: '2024-01-15T10:30:00Z',
            displayableOrderComment: 'Test order',
            shippingSpeedCategory: 'Standard',
            destinationAddress: [
                'name' => 'Customer',
                'line1' => '123 Main St',
                'city' => 'Seattle',
                'stateOrProvinceCode' => 'WA',
                'postalCode' => '98101',
                'countryCode' => 'US'
            ],
            items: [
                [
                    'sellerSku' => 'SKU123',
                    'sellerFulfillmentOrderItemId' => 'ITEM123',
                    'quantity' => 1
                ]
            ]
        );

        $response = $this->apiClient->fulfillOrder($request);
        
        $this->assertInstanceOf(FulfillmentResponseDto::class, $response);
        $this->assertEquals('FBA12345TEST', $response->trackingNumber);
        $this->assertEquals('PROCESSING', $response->fulfillmentOrderStatus);
    }

    public function testFulfillmentResponseDtoCreation(): void
    {
        $data = [
            'fulfillmentOrderId' => 'FBA12345TEST',
            'fulfillmentOrderStatus' => 'PROCESSING',
            'trackingNumber' => 'FBA12345TEST',
            'fulfillmentShipments' => []
        ];

        $response = FulfillmentResponseDto::fromArray($data);
        
        $this->assertEquals('FBA12345TEST', $response->fulfillmentOrderId);
        $this->assertEquals('PROCESSING', $response->fulfillmentOrderStatus);
        $this->assertEquals('FBA12345TEST', $response->trackingNumber);
        $this->assertIsArray($response->fulfillmentShipments);
    }

    public function testFulfillmentRequestDtoToArray(): void
    {
        $request = new FulfillmentRequestDto(
            orderId: 'ORDER123',
            marketplaceId: 'ATVPDKIKX0DER',
            displayableOrderId: 'ORDER123',
            displayableOrderDate: '2024-01-15T10:30:00Z',
            displayableOrderComment: 'Test order',
            shippingSpeedCategory: 'Standard',
            destinationAddress: ['name' => 'Customer'],
            items: [['sellerSku' => 'SKU123']]
        );

        $array = $request->toArray();
        
        $this->assertEquals('ORDER123', $array['orderId']);
        $this->assertEquals('ATVPDKIKX0DER', $array['marketplaceId']);
        $this->assertIsArray($array['destinationAddress']);
        $this->assertIsArray($array['items']);
    }

    public function testApiSchemaValidatorThrowsExceptionForMissingTrackingNumber(): void
    {
        $this->expectException(ShippingException::class);
        $this->expectExceptionMessage('Missing required field: trackingNumber');

        $invalidData = [
            'packageNumber' => 1,
            'carrierCode' => 'UPS'
            // Missing trackingNumber
        ];

        $validator = new \App\Validators\ApiSchemaValidator();
        $validator->validateTrackingDetails($invalidData);
    }

    public function testApiSchemaValidatorThrowsExceptionForMissingFulfillmentOrderId(): void
    {
        $this->expectException(ShippingException::class);
        $this->expectExceptionMessage('Missing required field: fulfillmentOrderId');

        $invalidData = [
            'fulfillmentOrderStatus' => 'PROCESSING'
            // Missing fulfillmentOrderId
        ];

        $validator = new \App\Validators\ApiSchemaValidator();
        $validator->validateFulfillmentOrder($invalidData);
    }

    public function testApiSchemaValidatorThrowsExceptionForMissingOrderId(): void
    {
        $this->expectException(ShippingException::class);
        $this->expectExceptionMessage('Missing required field: orderId');

        $invalidData = [
            'marketplaceId' => 'ATVPDKIKX0DER',
            'destinationAddress' => [],
            'items' => []
            // Missing orderId
        ];

        $validator = new \App\Validators\ApiSchemaValidator();
        $validator->validateFulfillmentRequest($invalidData);
    }
}
