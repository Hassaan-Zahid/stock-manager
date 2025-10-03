# Stock Manager API

A Laravel application for managing and analyzing stock price data with background processing capabilities, built using modern Laravel best practices and SOLID principles.

## Features

- **Background Processing**: All file uploads are processed in the background for optimal performance
- **Stock Price Analysis**: APIs for comparing dates and calculating period changes
- **Web Interface**: User-friendly form for uploading stock data
- **Docker Support**: Easy deployment with Docker and Docker Compose
- **RESTful APIs**: Complete API documentation with Postman collection
- **Clean Architecture**: Service layer, repository pattern, and proper separation of concerns
- **SOLID Principles**: Maintainable and extensible codebase following best practices

## Requirements

- PHP 8.2+
- MySQL 8.0+
- Composer

## Architecture

This application follows Laravel best practices with a clean architecture:

### **Service Layer**
- `StockPriceService`: Business logic for stock price analysis
- `FileUploadService`: File upload and processing logic

### **Repository Pattern**
- `StockPriceRepository`: Data access layer for stock price operations
- Database abstraction for better testability and maintainability

### **Form Requests**
- `CompareDatesRequest`: Validation for date comparison endpoints
- `PeriodChangeRequest`: Validation for period change endpoints
- `StockUploadRequest`: File upload validation with custom messages

### **API Resources**
- `StockPriceComparisonResource`: Consistent response formatting
- `ImportStatusResource`: Import status data formatting
- `FileUploadResource`: Upload response formatting

### **Custom Exceptions**
- `StockDataNotFoundException`: Specific exception for missing stock data

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── StockApiController.php      # API endpoints for stock analysis
│   │   └── StockUploadController.php   # File upload endpoints
│   ├── Requests/
│   │   ├── CompareDatesRequest.php     # Validation for date comparisons
│   │   ├── PeriodChangeRequest.php     # Validation for period changes
│   │   └── StockUploadRequest.php      # File upload validation
│   └── Resources/
│       ├── StockPriceComparisonResource.php  # API response formatting
│       ├── ImportStatusResource.php          # Import status formatting
│       └── FileUploadResource.php            # Upload response formatting
├── Services/
│   ├── StockPriceService.php          # Business logic for stock analysis
│   └── FileUploadService.php          # File upload and processing
├── Repositories/
│   └── StockPriceRepository.php       # Data access layer
├── Exceptions/
│   └── StockDataNotFoundException.php # Custom exception for missing data
├── Jobs/
│   └── ImportStockPricesJob.php       # Background job for file processing
├── Imports/
│   └── StockPricesImport.php          # Excel import logic
└── Models/
    └── StockPrice.php                 # Eloquent model
```

## Quick Start with Docker

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd stock-manager
   ```

2. **Create environment file**
   Create a `.env` file in the project root with:
   ```env
   APP_NAME=StockManager
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=stock-manager
   DB_USERNAME=root
   DB_PASSWORD=root
   
   QUEUE_CONNECTION=database
   SESSION_DRIVER=file
   ```

3. **Start the application**
   ```bash
   docker-compose up -d --build
   ```

4. **Generate app key and run migrations**
   ```bash
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate
   ```

5. **Access the application**
   - Web Interface: http://localhost:8000
   - API Base URL: http://localhost:8000/api

**Note:** The queue worker runs automatically in a separate container for background processing.

## Manual Installation

1. **Install dependencies**
   ```bash
   composer install
   ```

2. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database configuration**
   Update `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stock-manager
   DB_USERNAME=root
   DB_PASSWORD=root
   ```

4. **Run migrations**
   ```bash
   php artisan migrate
   ```

5. **Start the queue worker** (for background processing)
   ```bash
   php artisan queue:work --tries=3 --timeout=300
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

## API Endpoints

### Stock Price Analysis

#### Compare Two Dates
```http
GET /api/compare-dates?company=Dummy Company&from_date=2024-01-01&to_date=2024-12-31
```

**Response:**
```json
{
  "from_date": "2023-12-29T00:00:00.000000Z",
  "to_date": "2024-12-31T00:00:00.000000Z",
  "from_price": 109.38,
  "to_price": 146.09,
  "change": 36.71,
  "percentage_change": 33.56,
  "formatted_change": "+36.71",
  "formatted_percentage": "+33.56%"
}
```

#### Period Changes
```http
GET /api/period-change?company=Dummy Company&period=1Y
```

**Supported periods:** 1D, 1M, 3M, 6M, YTD, 1Y, 3Y, 5Y, 10Y, MAX

**Response:**
```json
{
  "from_date": "2024-10-03T00:00:00.000000Z",
  "to_date": "2025-04-30T00:00:00.000000Z",
  "from_price": 127.45,
  "to_price": 161.84,
  "change": 34.39,
  "percentage_change": 26.98,
  "formatted_change": "+34.39",
  "formatted_percentage": "+26.98%"
}
```

### Data Management

#### Upload Stock Data
```http
POST /api/upload-stock
Content-Type: multipart/form-data

file: [Excel file]
```

**Response:**
```json
{
  "message": "File uploaded, processing in background.",
  "file_name": "1640995200_stock_data.xlsx",
  "file_path": "uploads/1640995200_stock_data.xlsx",
  "upload_timestamp": "2025-10-03T12:00:00.000000Z",
  "status": "processing"
}
```

**Note:** All file uploads are processed in the background. Use the `/api/import-status` endpoint to check processing progress.

#### Check Import Status
```http
GET /api/import-status
```

**Response:**
```json
{
  "total_records": 3504,
  "latest_import": "2025-10-03T12:12:58.000000Z",
  "status": "completed",
  "formatted_latest_import": "2025-10-03 12:12:58",
  "is_data_available": true
}
```

## Excel File Format

The application expects Excel files with the following structure:

| Row | Column A | Column B |
|-----|----------|----------|
| 9   | Date     | stock_price |
| 10  | 45777    | 161.84   |
| 11  | 45776    | 163.76   |
| ... | ...      | ...      |

- **Row 9**: Header row with "Date" and "stock_price"
- **Row 10+**: Data rows with Excel serial dates and stock prices
- **Date format**: Excel serial numbers (automatically converted to YYYY-MM-DD)
- **Price format**: Decimal numbers

## Background Processing

The application uses Laravel's queue system for background processing:

1. **Queue Worker**: Processes import jobs in the background
2. **Database Queue**: Jobs are stored in the database
3. **Automatic Retry**: Failed jobs are retried up to 3 times
4. **Logging**: All import activities are logged

### Starting Queue Worker

**Docker:**
```bash
docker-compose exec app php artisan queue:work
```

**Manual:**
```bash
php artisan queue:work --tries=3 --timeout=300
```

## Web Interface

Access the web interface at `http://localhost:8000` to:

- Upload Excel files with drag & drop
- Choose between background or synchronous processing
- Check import status
- View API documentation

## Database Schema

### stock_prices Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| company | varchar | Company name |
| date | date | Stock price date |
| price | decimal(12,2) | Stock price value |
| created_at | timestamp | Record creation time |
| updated_at | timestamp | Record update time |

**Indexes:**
- Unique index on (company, date)
- Index on date for performance

## Performance Considerations

- **Chunked Processing**: Large files are processed in chunks to prevent memory issues
- **Background Jobs**: Prevents application blocking during large imports
- **Database Indexing**: Optimized queries for date range operations
- **Memory Management**: Configured for handling large Excel files (up to 100MB)

## Docker Configuration

### Services

- **app**: PHP-FPM application server
- **nginx**: Web server with optimized configuration
- **db**: MySQL 8.0 database
- **redis**: Redis for caching and queue
- **queue**: Background job processor

### Volumes

- `db_data`: Persistent MySQL data
- Application code: Mounted for development

### Ports

- `8000`: Web server
- `3306`: MySQL (optional, for external access)
- `6379`: Redis (optional, for external access)

## Development

### Code Structure

```
app/
├── Http/Controllers/
│   ├── StockApiController.php      # Stock analysis APIs
│   └── StockUploadController.php   # File upload APIs
├── Jobs/
│   └── ImportStockPricesJob.php    # Background import job
├── Imports/
│   └── StockPricesImport.php       # Laravel Excel import class
└── Models/
    └── StockPrice.php              # Stock price model

resources/views/
└── stock-upload.blade.php          # Upload form interface

docker/
├── nginx/conf.d/app.conf           # Nginx configuration
├── php/local.ini                   # PHP configuration
└── supervisord.conf                # Process management
```

### SOLID Principles

- **Single Responsibility**: Each class has a single, well-defined purpose
- **Open/Closed**: Extensible design for new import formats
- **Liskov Substitution**: Proper inheritance and interface implementation
- **Interface Segregation**: Focused interfaces for specific needs
- **Dependency Inversion**: Dependency injection and abstraction

### Design Patterns

- **Job Queue Pattern**: Background processing
- **Repository Pattern**: Data access abstraction
- **Strategy Pattern**: Different import strategies
- **Observer Pattern**: Event handling

## Testing

### API Testing

Use the provided Postman collection (`postman/Stock Manager API.postman_collection.json`) to test all endpoints.

### Manual Testing

1. Upload a test Excel file via the web interface
2. Check import status via API
3. Test stock analysis endpoints with different date ranges
4. Verify background processing with large files

## Development Best Practices

### Code Organization

- **Controllers**: Handle HTTP requests and delegate to services
- **Services**: Contain business logic and orchestrate operations
- **Repositories**: Handle data access and database operations
- **Resources**: Format API responses consistently
- **Requests**: Validate incoming data with custom rules

### Error Handling

- Use specific exceptions for different error scenarios
- Implement proper HTTP status codes
- Provide meaningful error messages
- Log errors for debugging

### Testing Strategy

- Unit tests for services and repositories
- Feature tests for API endpoints
- Integration tests for file processing
- Mock external dependencies

### Performance Considerations

- Use database indexes for frequently queried columns
- Implement caching for expensive operations
- Optimize database queries
- Use background jobs for heavy processing

## Troubleshooting

### Common Issues

1. **Queue not processing**: Ensure queue worker is running
2. **Memory errors**: Increase PHP memory limit in `docker/php/local.ini`
3. **File upload errors**: Check file size limits and permissions
4. **Database connection**: Verify database credentials and connectivity

### Logs

- **Application logs**: `storage/logs/laravel.log`
- **Queue logs**: `storage/logs/laravel.log` (queue job entries)
- **Docker logs**: `docker-compose logs [service-name]`

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and inquiries, please contact the development team or create an issue in the repository.