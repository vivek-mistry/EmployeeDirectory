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
- MySQL

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/vivek-mistry/EmployeeDirectory.git
   cd EmployeeDirectory
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install JavaScript dependencies:

   ```bash
   npm install
   ```

4. Copy the environment file and generate an application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Create a MySQL database and update the following variables in `.env` to match your local setup:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=employee_directory
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Run the database migrations:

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
