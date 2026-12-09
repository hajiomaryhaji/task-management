# Task Management System

A simple task management web application built with Laravel,
PHP and MySQL.

## Features

- Create tasks.
- Edit tasks.
- Delete tasks.
- Drag and drop task reordering.
- Automatic priority assignment.
- MySQL database persistence.
- Task creation and modification timestamps.
- Project management.
- Project-specific task filtering.

## Technology Stack

- PHP 8.3+
- Laravel 12+
- MySQL 8+
- Blade
- Tailwind CSS
- JavaScript
- SortableJS

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js and NPM
- MySQL

## Installation

Clone the repository:

    git clone <repository-url>

Navigate to the project:

    cd task-management

Install PHP dependencies:

    composer install

Install frontend dependencies:

    npm install

Create environment configuration:

    cp .env.example .env

Generate application key:

    php artisan key:generate

Configure your MySQL database in .env.

Run migrations:

    php artisan migrate --seed

Build frontend assets:

    npm run build

Start the application:

    php artisan serve

Open:

    http://localhost:8000

## Deployment

1. Upload the application to your server.
2. Install Composer dependencies.
3. Configure production environment variables.
4. Configure the MySQL database.
5. Run database migrations.
6. Build frontend assets.
7. Configure the web server document root to point to public/.
8. Set appropriate storage and bootstrap/cache permissions.
9. Set APP_ENV=production and APP_DEBUG=false.
10. Configure HTTPS.

## License

This project is developed as a technical assessment for TestRecruit Interview.
