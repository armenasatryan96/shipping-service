<?php

namespace App\Services\Shipping;

use App\Contracts\ShippingServiceInterface;
use App\Services\Shipping\Dto\FulfillmentRequestDto;
use App\Services\Shipping\FbaApiContractClient;

class AmazonShippingService implements ShippingServiceInterface
{
    public function __construct(
        private readonly FbaApiContractClient $apiClient
    ) {}

    public function ship(string $orderId): string
    {
        $request = new FulfillmentRequestDto(
            orderId: $orderId,
            marketplaceId: 'ATVPDKIKX0DER',
            displayableOrderId: $orderId,
            displayableOrderDate: (new \DateTime())->format('c'),
            displayableOrderComment: 'Order processed via shipping service',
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

        $response = $this->apiClient->fulfillOrder($request);
        
        return $response->trackingNumber;
    }
}
