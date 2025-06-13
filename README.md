# PrediQueue - Queue Management System

A modern, web-based queue management system built with Laravel for managing customer queues in service environments.

## Features

- **Customer Interface**: Generate tickets for different services
- **Employee Dashboard**: Call and manage customer tickets
- **Admin Panel**: Monitor queues, manage employees, and view statistics
- **Real-time Display**: Live queue status display for customers
- **Multi-service Support**: Handle multiple service types simultaneously

## Prerequisites

Before setting up PrediQueue, ensure you have the following installed:

- **PHP 8.1 or higher**
- **Composer** (PHP dependency manager)
- **MySQL 5.7+ or MariaDB 10.3+**
- **Web Server** (Apache, Nginx, or XAMPP for development)
- **Node.js and NPM** (for frontend assets)

## Installation & Setup

### 1. Clone or Download the Project

```bash
# If using Git
git clone <repository-url> prediqueue
cd prediqueue

# Or download and extract the ZIP file
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

1. Create environment file:
   ```bash
   # Windows
   copy .env.example .env
   
   # Linux/Mac
   cp .env.example .env
   ```

2. Update the `.env` file with your configuration:
   ```env
   APP_NAME=PrediQueue
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost/prediqueue/public

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=prediqueue
   DB_USERNAME=root
   DB_PASSWORD=your_mysql_password
   
   SESSION_DRIVER=database
   CACHE_STORE=database
   ```

3. Generate application key:
   ```bash
   php artisan key:generate
   ```

### 4. Database Setup

1. **Create Database**:
   - Open your MySQL client (phpMyAdmin, MySQL Workbench, etc.)
   - Create a new database named `prediqueue`

2. **Import Database Structure**:
   ```bash
   # Option 1: Use the provided SQL file
   mysql -u root -p prediqueue < prediqueue_database.sql
   
   # Option 2: Run Laravel migrations
   php artisan migrate
   ```

3. **Seed Initial Data** (if needed):
   ```bash
   php artisan db:seed
   ```

### 5. File Permissions (Linux/Mac only)

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 6. Build Frontend Assets

```bash
# Development
npm run dev

# Production
npm run build
```

## Running the Application

### Development Server

```bash
# Option 1: Laravel built-in server
php artisan serve
# Access at: http://localhost:8000

# Option 2: Using XAMPP/WAMP
# Place project in htdocs/www folder
# Access at: http://localhost/prediqueue/public
```

### Web Server Setup (Apache/Nginx)

For production deployment, configure your web server to point to the `public` directory:

**Apache Example:**
```apache
<VirtualHost *:80>
    DocumentRoot /path/to/prediqueue/public
    ServerName prediqueue.local
    
    <Directory /path/to/prediqueue/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Default Access Credentials

### Admin Panel
- **URL**: `http://your-domain/admin/login`
- **Username**: `admin`
- **Password**: Create during first login

### Employee Login
- **URL**: `http://your-domain/employee/login`
- Employees are managed through the Admin Panel

## Application URLs

- **Home/Customer Interface**: `http://your-domain/`
- **Queue Display**: `http://your-domain/display`
- **Admin Panel**: `http://your-domain/admin/login`
- **Employee Login**: `http://your-domain/employee/login`

## Configuration

### Services Setup
1. Access the Admin Panel
2. Navigate to the employee management section
3. Services are managed through the database or can be added via admin interface

### Employee Management
1. Login to Admin Panel
2. Use the "Manage Employees" section to:
   - Add new employees
   - Assign services to employees
   - Activate/deactivate employees
   - Reset employee passwords

## Troubleshooting

### Common Issues

1. **Database Connection Error**:
   - Verify database credentials in `.env`
   - Ensure MySQL service is running
   - Check if database exists

2. **Session Table Error**:
   ```bash
   php artisan migrate
   ```

3. **Permission Denied**:
   ```bash
   # Linux/Mac
   sudo chmod -R 755 storage bootstrap/cache
   ```

4. **Blank Page/500 Error**:
   - Check Laravel logs: `storage/logs/laravel.log`
   - Ensure `.env` file exists
   - Run `php artisan config:clear`

5. **Assets Not Loading**:
   ```bash
   npm run dev
   # or
   npm run build
   ```

### Clearing Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## System Requirements

- **PHP**: 8.1+
- **MySQL**: 5.7+ or MariaDB 10.3+
- **Memory**: 512MB minimum
- **Disk Space**: 100MB minimum
- **Browser Support**: Modern browsers (Chrome, Firefox, Safari, Edge)

## Support

For technical support or questions:
1. Check the troubleshooting section above
2. Examine Laravel logs in `storage/logs/`
3. Ensure all dependencies are properly installed

## License

This project is built on Laravel framework which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
