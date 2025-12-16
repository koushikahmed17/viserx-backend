# Laravel API Setup Instructions

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and NPM (optional, for frontend assets)

## Installation Steps

### 1. Install Dependencies

```bash
composer install
```

### 2. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 3. Database Setup

The project uses SQLite by default. Create the database file:

```bash
touch database/database.sqlite
```

Or configure MySQL/PostgreSQL in `.env` file.

Run migrations:

```bash
php artisan migrate
```

### 4. JWT Configuration

Generate JWT secret:

```bash
php artisan jwt:secret
```

### 5. Storage Link

Create symbolic link for storage:

```bash
php artisan storage:link
```

### 6. Queue Setup (For Email Notifications)

Configure queue in `.env`:

```env
QUEUE_CONNECTION=database
```

Start queue worker:

```bash
php artisan queue:work
```

### 7. Run Development Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Authentication
- `POST /api/v1/register` - Register new user
- `POST /api/v1/login` - Login user
- `POST /api/v1/logout` - Logout user (requires auth)
- `GET /api/v1/me` - Get current user (requires auth)

### Categories
- `GET /api/v1/categories` - List all categories (requires auth)
- `POST /api/v1/categories` - Create category (requires auth)
- `GET /api/v1/categories/{id}` - Get category (requires auth)
- `PUT /api/v1/categories/{id}` - Update category (requires auth)
- `DELETE /api/v1/categories/{id}` - Delete category (requires auth)

### Products
- `GET /api/v1/products` - List all products (requires auth)
- `POST /api/v1/products` - Create product with form-data (requires auth)
- `GET /api/v1/products/{id}` - Get product (requires auth)
- `PUT /api/v1/products/{id}` - Update product with form-data (requires auth)
- `DELETE /api/v1/products/{id}` - Delete product (requires auth)

## Email Configuration

Configure email settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
ADMIN_EMAIL=admin@example.com
```

After updating `.env`, clear config cache:

```bash
php artisan config:clear
```

## CORS Configuration

CORS is configured to allow requests from `http://localhost:5173` with credentials enabled.

## Testing

Import the Postman collection from `postman/Auth_API_Collection.json` to test the API endpoints.
