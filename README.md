# Employee Directory

A simple Laravel application for managing an employee directory — list, create, edit, and delete employees.

## Features

- View all employees in a directory list
- Add a new employee
- Edit an existing employee's details
- Delete an employee

## Requirements

- PHP ^8.3
- Composer
- Node.js & npm
- SQLite (used by default; see `.env` to switch databases)

## Installation

1. Clone the repository and install PHP dependencies:

   ```bash
   composer install
   ```

2. Install JavaScript dependencies:

   ```bash
   npm install
   ```

3. Copy the environment file and generate an application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create the SQLite database file (the app is configured to use SQLite by default):

   ```bash
   touch database/database.sqlite
   ```

5. Run the database migrations:

   ```bash
   php artisan migrate
   ```

## Running the App

Start the local development environment (server, queue listener, and Vite):

```bash
composer run dev
```

Or serve the app with Laravel Herd, which serves the project automatically at `https://employee-directory.test`.

Alternatively, run each piece manually:

```bash
php artisan serve
npm run dev
```

Then visit `/employees` to view the directory.

## Running Tests

```bash
php artisan test
```

## Tech Stack

- Laravel 13
- Pest 4 (testing)
- Tailwind CSS 4
- Vite
