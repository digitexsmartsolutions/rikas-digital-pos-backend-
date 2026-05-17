# RIKAS DIGITAL POS - Backend

A complete production-ready POS and business management system built with Laravel 11 and PHP 8.2+.

## System Overview

RIKAS DIGITAL POS is an enterprise-grade point-of-sale system designed for Android POS terminals with thermal printing, barcode scanning, and offline-first capabilities.

### Supported Hardware
- Built-in thermal printer (ESC/POS)
- Barcode scanner/camera
- SIM card support
- Wi-Fi connectivity
- Touchscreen display
- Android OS 8.0+

## Tech Stack

- **Framework**: Laravel 11
- **PHP Version**: 8.2+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum
- **Admin Panel**: FilamentPHP
- **Permissions**: Spatie Roles & Permissions
- **Architecture**: Repository + Service Pattern
- **Queue**: Laravel Queue
- **Scheduler**: Laravel Scheduler
- **Hosting**: cPanel compatible (Apache)

## User Roles

1. **SUPER ADMIN** - Full system access
2. **MANAGER** - Branch management and reporting
3. **ASSOCIATE/CASHIER** - Sales and basic operations

## Installation

### Requirements
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm (for assets)

### Setup Steps

```bash
# Clone repository
git clone https://github.com/digitexsmartsolutions/rikas-digital-pos-backend.git
cd rikas-digital-pos-backend

# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure database in .env
# Then run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Build assets
npm run build

# Start development server
php artisan serve
```

## API Documentation

The system provides RESTful API endpoints for mobile integration.

### Authentication Endpoints
- `POST /api/v1/auth/login` - User login
- `POST /api/v1/auth/logout` - User logout
- `POST /api/v1/auth/refresh` - Refresh token
- `GET /api/v1/auth/user` - Get current user

### Sales Endpoints
- `POST /api/v1/sales` - Create sale
- `GET /api/v1/sales` - List sales
- `GET /api/v1/sales/{id}` - Get sale details
- `POST /api/v1/sales/{id}/refund` - Refund sale
- `POST /api/v1/sales/{id}/print` - Print receipt

### Product Endpoints
- `GET /api/v1/products` - List products
- `GET /api/v1/products/{id}` - Get product details
- `GET /api/v1/products/search/{barcode}` - Search by barcode

### Inventory Endpoints
- `GET /api/v1/inventory` - Get stock levels
- `POST /api/v1/inventory/sync` - Sync inventory data

## Security Features

- CSRF protection on all forms
- Rate limiting on API endpoints
- JWT token-based authentication
- Role-based access control (RBAC)
- SQL injection prevention
- XSS protection
- Input validation everywhere
- Encrypted sensitive data

## Deployment

### cPanel Deployment

1. Upload files to public_html
2. Set file permissions (755 for folders, 644 for files)
3. Configure database credentials in .env
4. Run migrations: `php artisan migrate --force`
5. Set up cron job for scheduler
6. Enable mod_rewrite for .htaccess

## License

Proprietary - All Rights Reserved
