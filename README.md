# Task Management System
A Laravel 11 + Vanilla.js task management system with a RESTful API.

## Tech Stack
## Features
- Create tasks (title + due date must be unique)
- List tasks sorted by priority → due date
- Filter tasks by status
- Advance task status (pending → in_progress → done only)
- Delete completed tasks only
- Bonus: Daily report by priority & status

## Running Locally

### 1. Clone the repository

```bash
git clone https://github.com/mwendwavickie/task-management-system.git
cd task-management-system
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your MySQL credentials:

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the database

```sql
-- In MySQL shell or client:
CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. (Optional) Seed sample data

```bash
php artisan db:seed
```

This inserts 10 sample tasks across all priorities and statuses for testing.

### 7. Start the development server

```bash
php artisan serve
```

Open **http://localhost:8000** in your browser.
