# Ujian POS

Proyek Laravel untuk mengelola suppliers dan sales.

## Setup

1. Install dependencies:
   ```bash
   composer install
   npm install
   ```

2. Copy .env.example to .env and configure database.

3. Generate app key:
   ```bash
   php artisan key:generate
   ```

4. Run migrations:
   ```bash
   php artisan migrate
   ```

5. Run seeders:
   ```bash
   php artisan db:seed
   ```

6. Build assets:
   ```bash
   npm run build
   ```

7. Start server:
   ```bash
   php artisan serve
   ```

## Features

- CRUD for Suppliers
- CRUD for Sales
- Foreign key relationship between Sales and Suppliers
- Seeded with 100 suppliers and 200 sales

## Routes

- / - Home page with links to suppliers and sales
- /suppliers - Manage suppliers
- /sales - Manage sales

## Database

- suppliers table: id, name, address, phone, email
- sales table: id, supplier_id (FK), total

Images folder: public/images (for logo and favicon)

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
