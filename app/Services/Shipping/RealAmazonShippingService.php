<?php

namespace App\Services\Shipping;

use App\Contracts\RealShippingServiceInterface;
use App\Services\Shipping\Dto\FulfillmentRequestDto;
use App\Exceptions\ShippingException;

class RealAmazonShippingService implements RealShippingServiceInterface
{
    public function __construct(
        private readonly RealFbaApiClient $apiClient
    ) {}

    public function ship(string $orderId): string
    {
        $request = new FulfillmentRequestDto(
            orderId: $orderId,
            marketplaceId: 'ATVPDKIKX0DER', // US marketplace
            displayableOrderId: $orderId,
            displayableOrderDate: (new \DateTime())->format('c'),
            displayableOrderComment: 'Order processed via real shipping service',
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
                    'sellerSku' => 'SKU' . $orderId,
                    'sellerFulfillmentOrderItemId' => 'ITEM' . $orderId,
                    'quantity' => 1
                ]
            ]
        );

        try {
            $response = $this->apiClient->fulfillOrder($request);
            
            if (empty($response->trackingNumber)) {
                throw new ShippingException('No tracking number received from Amazon API');
            }
            
            return $response->trackingNumber;
            
        } catch (\Exception $e) {
            throw new ShippingException('Failed to ship order: ' . $e->getMessage());
        }
    }

    public function getTrackingInfo(string $trackingNumber): array
    {
        try {
            return $this->apiClient->getPackageTrackingDetails($trackingNumber);
        } catch (\Exception $e) {
            throw new ShippingException('Failed to get tracking info: ' . $e->getMessage());
        }
    }

    public function getOrderStatus(string $orderId): array
    {
        try {
            // First get the fulfillment order ID by searching through orders
            // This is a simplified approach - in reality you'd need to maintain order mapping
            $fulfillmentOrderId = 'FBA' . $orderId; // Simplified mapping
            
            return $this->apiClient->getFulfillmentOrder($fulfillmentOrderId);
        } catch (\Exception $e) {
            throw new ShippingException('Failed to get order status: ' . $e->getMessage());
        }
    }
}
