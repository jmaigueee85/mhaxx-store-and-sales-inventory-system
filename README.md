# Mhaxx Store - Sales and Inventory System

A student-friendly web-based sales and inventory management system built with CodeIgniter 4 and MySQL.

## Features

- Dashboard with statistics and recent sales
- Product management (add, edit, delete, view)
- Category management
- Sales tracking and management
- Authentication system
- Sleek, modern design using Bootstrap 5

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache, Nginx, etc.)

## Installation

### Step 1: Install Composer Dependencies

Open your terminal, navigate to the project directory, and run:

```bash
composer install
```

### Step 2: Create Database

1. Open phpMyAdmin or your MySQL client
2. Create a new database named `mhaxx_store`
3. Import the `mhaxx_store.sql` file into the database

### Step 3: Configure Environment

The `.env` file is already configured with default settings. If you need to change database credentials, edit the `.env` file:

```env
database.default.hostname = localhost
database.default.database = mhaxx_store
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### Step 4: Set Up Virtual Host (Optional but Recommended)

For better URL handling, set up a virtual host pointing to the `public` directory.

Or you can access the system via:
```
http://localhost/mhaxx store/public
```

### Step 5: Login Credentials

Use the following credentials to log in:
- **Username**: `admin`
- **Password**: `password`

## Common Issues & Fixes

### Issue 1: Class 'Config\Paths' not found or system directory not found

**Fix**: Make sure you have run `composer install` to install all dependencies, including the CodeIgniter framework.

### Issue 2: 404 Not Found errors

**Fix**: 
- Ensure Apache's mod_rewrite is enabled
- Check that the `.htaccess` file exists in the `public` directory
- Verify your base URL in `.env` is correct

### Issue 3: Database connection errors

**Fix**: 
- Verify your database credentials in `.env`
- Make sure the `mhaxx_store` database exists
- Check that MySQL is running

### Issue 4: Writable directory permissions

**Fix**: Ensure the `writable` directory and all its subdirectories are writable by your web server. On Windows, this is usually not an issue, but on Linux/macOS, run:
```bash
chmod -R 777 writable
```

## Directory Structure

```
mhaxx store/
├── app/                # Application directory
│   ├── Config/         # Configuration files
│   ├── Controllers/    # Controllers
│   ├── Filters/        # Filters
│   ├── Models/         # Models
│   └── Views/          # Views
├── public/             # Public directory (web root)
├── writable/           # Writable files (cache, logs, sessions)
├── composer.json       # Composer configuration
└── mhaxx_store.sql     # Database schema
```

## License

MIT
