# Library & Bookstore Management System - Backend

Laravel 11 REST API with Admin Panel

## Installation

1. Install dependencies:
```bash
composer install
```

2. Copy environment file:
```bash
cp .env.example .env
```

3. Generate application key:
```bash
php artisan key:generate
```

4. Configure database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookstore_db
DB_USERNAME=root
DB_PASSWORD=
```

5. Run migrations:
```bash
php artisan migrate --seed
```

6. Create storage link:
```bash
php artisan storage:link
```

7. Start server:
```bash
php artisan serve
```

## API Documentation

API Base URL: `http://localhost:8000/api/v1`

See `API_DOCUMENTATION.md` for detailed endpoint documentation.

## Admin Panel

Access admin panel at: `http://localhost:8000/admin`

Default admin credentials:
- Email: admin@bookstore.com
- Password: password

## Testing

Run PHPUnit tests:
```bash
php artisan test
```


