# Petty Cash Management System

A Laravel-based web application for managing petty cash transactions across multiple companies with fiscal year tracking and comprehensive audit logging.

## Features

- **Multi-Company Support**: Manage petty cash for multiple companies from a single system
- **Fiscal Year Management**: Track transactions by fiscal year periods
- **Category-Based Transactions**: Organize expenses and income by customizable categories
- **Transaction Management**: Record and track all petty cash inflows and outflows
- **Audit Logging**: Complete audit trail of all system activities
- **User Authentication**: Secure login system with Laravel Breeze
- **Responsive Design**: Modern UI built with Tailwind CSS

## Requirements

- PHP ^8.2
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Web Server (Apache/Nginx)

## Installation

1. Clone the repository
```bash
git clone <repository-url>
cd petty-cash
```

2. Install PHP dependencies
```bash
composer install
```

3. Install JavaScript dependencies
```bash
npm install
```

4. Create environment file
```bash
cp .env.example .env
```

5. Generate application key
```bash
php artisan key:generate
```

6. Configure database in `.env` file
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petty_cash
DB_USERNAME=root
DB_PASSWORD=
```

7. Run migrations
```bash
php artisan migrate
```

8. Seed categories (optional)
```bash
php artisan db:seed --class=CategorySeeder
```

9. Build assets
```bash
npm run build
```

10. Start development server
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Development

To run in development mode with hot reloading:

```bash
npm run dev
```

## Testing

Run the test suite:

```bash
php artisan test
```

## License

This project is open-sourced software licensed under the MIT license.