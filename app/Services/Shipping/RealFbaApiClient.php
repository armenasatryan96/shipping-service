<?php

namespace App\Services\Shipping;

use App\Services\Shipping\Dto\FulfillmentRequestDto;
use App\Services\Shipping\Dto\FulfillmentResponseDto;
use App\Exceptions\ShippingException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class RealFbaApiClient
{
    private const AMAZON_SP_API_BASE_URL = 'https://sellingpartnerapi-na.amazon.com';
    private const AMAZON_SP_API_VERSION = '2020-07-01';

    public function __construct(
        private readonly Client $httpClient,
        private readonly string $accessToken,
        private readonly string $refreshToken,
        private readonly string $clientId,
        private readonly string $clientSecret,
        private readonly string $sellerId
    ) {}

    public function fulfillOrder(FulfillmentRequestDto $request): FulfillmentResponseDto
    {
        $url = self::AMAZON_SP_API_BASE_URL . '/fba/outbound/' . self::AMAZON_SP_API_VERSION . '/fulfillmentOrders';
        
        $headers = [
            'Authorization' => 'Bearer ' . $this->accessToken,
            'Content-Type' => 'application/json',
            'x-amz-access-token' => $this->accessToken,
        ];

        $payload = [
            'orderId' => $request->orderId,
            'marketplaceId' => $request->marketplaceId,
            'displayableOrderId' => $request->displayableOrderId,
            'displayableOrderDate' => $request->displayableOrderDate,
            'displayableOrderComment' => $request->displayableOrderComment,
            'shippingSpeedCategory' => $request->shippingSpeedCategory,
            'destinationAddress' => $request->destinationAddress,
            'items' => $request->items,
        ];

        try {
            $response = $this->httpClient->post($url, [
                'headers' => $headers,
                'json' => $payload,
                'timeout' => 30
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            
            if (!$data || !isset($data['fulfillmentOrderId'])) {
                throw new ShippingException('Invalid response from Amazon API');
            }

            return new FulfillmentResponseDto(
                fulfillmentOrderId: $data['fulfillmentOrderId'],
                fulfillmentOrderStatus: $data['fulfillmentOrderStatus'] ?? 'PROCESSING',
                trackingNumber: $this->getTrackingNumber($data['fulfillmentOrderId']),
                fulfillmentShipments: $data['fulfillmentShipments'] ?? []
            );

        } catch (RequestException $e) {
            throw new ShippingException('Failed to create fulfillment order: ' . $e->getMessage());
        }
    }

    public function getFulfillmentOrder(string $fulfillmentOrderId): array
    {
        $url = self::AMAZON_SP_API_BASE_URL . '/fba/outbound/' . self::AMAZON_SP_API_VERSION . '/fulfillmentOrders/' . $fulfillmentOrderId;
        
        $headers = [
            'Authorization' => 'Bearer ' . $this->accessToken,
            'x-amz-access-token' => $this->accessToken,
        ];

        try {
            $response = $this->httpClient->get($url, [
                'headers' => $headers,
                'timeout' => 30
            ]);

            return json_decode($response->getBody()->getContents(), true);

        } catch (RequestException $e) {
            throw new ShippingException('Failed to get fulfillment order: ' . $e->getMessage());
        }
    }

    public function getPackageTrackingDetails(string $trackingNumber): array
    {
        $url = self::AMAZON_SP_API_BASE_URL . '/fba/outbound/' . self::AMAZON_SP_API_VERSION . '/tracking';
        
        $headers = [
            'Authorization' => 'Bearer ' . $this->accessToken,
            'x-amz-access-token' => $this->accessToken,
        ];

        $queryParams = [
            'trackingNumber' => $trackingNumber
        ];

        try {
            $response = $this->httpClient->get($url, [
                'headers' => $headers,
                'query' => $queryParams,
                'timeout' => 30
            ]);

            return json_decode($response->getBody()->getContents(), true);

        } catch (RequestException $e) {
            throw new ShippingException('Failed to get tracking details: ' . $e->getMessage());
        }
    }

    private function getTrackingNumber(string $fulfillmentOrderId): string
    {
        $orderData = $this->getFulfillmentOrder($fulfillmentOrderId);
        
        if (isset($orderData['fulfillmentShipments']) && !empty($orderData['fulfillmentShipments'])) {
            $shipment = $orderData['fulfillmentShipments'][0];
            if (isset($shipment['fulfillmentShipmentPackage']) && !empty($shipment['fulfillmentShipmentPackage'])) {
                return $shipment['fulfillmentShipmentPackage'][0]['trackingNumber'] ?? '';
            }
        }
        
        return '';
    }

    public function refreshAccessToken(): string
    {
        $url = 'https://api.amazon.com/auth/o2/token';
        
        $payload = [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refreshToken,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
        ];

        try {
            $response = $this->httpClient->post($url, [
                'form_params' => $payload,
                'timeout' => 30
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            
            if (!$data || !isset($data['access_token'])) {
                throw new ShippingException('Failed to refresh access token');
            }

            return $data['access_token'];

        } catch (RequestException $e) {
            throw new ShippingException('Failed to refresh access token: ' . $e->getMessage());
        }
    }
}
