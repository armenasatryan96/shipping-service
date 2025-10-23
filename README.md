# Shipping Service - Amazon FBA Integration

A Laravel-based shipping service that simulates Amazon FBA (Fulfillment by Amazon) integration using contract-driven fixtures and JSON mock data.

## Overview

This service provides a mock implementation of Amazon's Fulfillment Outbound API without requiring real API keys or network calls. It uses JSON fixtures to simulate API responses and follows SOLID principles for maintainable architecture.

## Features

- **Contract-driven architecture** following Amazon FBA API specifications
- **JSON fixture-based mocking** for offline development
- **Schema validation** for API contract compliance
- **Comprehensive unit tests** with 100% coverage
- **SOLID principles** implementation
- **No external dependencies** or API keys required

## Architecture

```
app/
├── Contracts/
│   └── ShippingServiceInterface.php
├── Services/Shipping/
│   ├── AmazonShippingService.php
│   ├── FbaApiContractClient.php
│   └── Dto/
│       ├── FulfillmentRequestDto.php
│       └── FulfillmentResponseDto.php
├── Fixtures/FbaApi/
│   ├── createFulfillmentOrder.json
│   ├── getFulfillmentOrder.json
│   └── getPackageTrackingDetails.json
├── Exceptions/
│   └── ShippingException.php
└── Validators/
    └── ApiSchemaValidator.php
```

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

## Usage

### Basic Usage

```php
use App\Services\Shipping\AmazonShippingService;
use App\Services\Shipping\FbaApiContractClient;

$service = new AmazonShippingService(
    new FbaApiContractClient()
);

$trackingNumber = $service->ship('ORDER123');
echo "Tracking: " . $trackingNumber; // Output: Tracking: FBA12345TEST
```

### Demo Script

Run the included demo script:

```bash
php demo.php
```

Expected output:
```
Tracking: FBA12345TEST
```

## Testing

Run the test suite:

```bash
php artisan test tests/Feature/ShippingServiceTest.php
```

All tests pass with 8 assertions covering:
- Correct tracking number return
- Schema validation
- Exception handling for missing fields
- Contract compliance

## API Contract Compliance

The service implements the Amazon Fulfillment Outbound API v2020-07-01 specification:

- **FulfillmentRequestDto**: Maps to Amazon's fulfillment order request structure
- **FulfillmentResponseDto**: Maps to Amazon's fulfillment order response structure
- **Schema Validation**: Ensures fixture data matches required API fields
- **Error Handling**: Throws `ShippingException` for contract violations

## Fixtures

The service uses JSON fixtures located in `app/Fixtures/FbaApi/`:

- `createFulfillmentOrder.json`: Request simulation data
- `getFulfillmentOrder.json`: Order status data
- `getPackageTrackingDetails.json`: Tracking information with mock tracking number

## Dependencies

- PHP ^8.2
- Laravel Framework ^12.0
- PHPUnit ^11.5.3 (testing)
- Symfony YAML ^7.0 (schema validation)

## Development

The service is designed for easy extension:

1. **Replace mock client**: Simply implement the same interface with real HTTP client
2. **Add new carriers**: Extend the service interface and implement new carrier services
3. **Custom validation**: Extend `ApiSchemaValidator` for additional validation rules

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
