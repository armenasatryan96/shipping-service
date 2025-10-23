<?php

namespace App\Validators;

use App\Exceptions\ShippingException;

class ApiSchemaValidator
{
    private const REQUIRED_FIELDS = [
        'trackingNumber',
        'packageNumber',
        'carrierCode'
    ];

    public function validateTrackingDetails(array $data): void
    {
        foreach (self::REQUIRED_FIELDS as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                throw new ShippingException("Missing required field: {$field}");
            }
        }
    }

    public function validateFulfillmentOrder(array $data): void
    {
        $requiredFields = ['fulfillmentOrderId', 'fulfillmentOrderStatus'];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                throw new ShippingException("Missing required field: {$field}");
            }
        }
    }

    public function validateFulfillmentRequest(array $data): void
    {
        $requiredFields = ['orderId', 'marketplaceId', 'destinationAddress', 'items'];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                throw new ShippingException("Missing required field: {$field}");
            }
        }
    }
}

