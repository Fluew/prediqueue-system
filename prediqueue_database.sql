-- PrediQueue MySQL Database Setup
-- Run this script in your MySQL database

CREATE DATABASE IF NOT EXISTS prediqueue;
USE prediqueue;

-- Create migrations table (Laravel's migration tracking)
CREATE TABLE migrations (
    id int(10) unsigned NOT NULL AUTO_INCREMENT,
    migration varchar(255) NOT NULL,
    batch int(11) NOT NULL,
    PRIMARY KEY (id)
);

-- Create users table (for admin users)
CREATE TABLE users (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    name varchar(255) NOT NULL,
    email varchar(255) NOT NULL,
    email_verified_at timestamp NULL DEFAULT NULL,
    password varchar(255) NOT NULL,
    remember_token varchar(100) DEFAULT NULL,
    created_at timestamp NULL DEFAULT NULL,
    updated_at timestamp NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY users_email_unique (email)
);

-- Create services table
CREATE TABLE services (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    name varchar(255) NOT NULL,
    prefix varchar(10) NOT NULL,
    active tinyint(1) NOT NULL DEFAULT 1,
    created_at timestamp NULL DEFAULT NULL,
    updated_at timestamp NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY services_name_unique (name),
    UNIQUE KEY services_prefix_unique (prefix)
);

-- Create employees table
CREATE TABLE employees (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    name varchar(255) NOT NULL,
    username varchar(255) NOT NULL,
    password varchar(255) NOT NULL,
    service_id bigint(20) unsigned NOT NULL,
    active tinyint(1) NOT NULL DEFAULT 1,
    created_at timestamp NULL DEFAULT NULL,
    updated_at timestamp NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY employees_username_unique (username),
    KEY employees_service_id_foreign (service_id),
    CONSTRAINT employees_service_id_foreign FOREIGN KEY (service_id) REFERENCES services (id)
);

-- Create queue_tickets table
CREATE TABLE queue_tickets (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    ticket_number varchar(255) NOT NULL,
    service_id bigint(20) unsigned NOT NULL,
    employee_id bigint(20) unsigned DEFAULT NULL,
    status enum('waiting','serving','completed') NOT NULL DEFAULT 'waiting',
    called_at timestamp NULL DEFAULT NULL,
    completed_at timestamp NULL DEFAULT NULL,
    created_at timestamp NULL DEFAULT NULL,
    updated_at timestamp NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY queue_tickets_ticket_number_unique (ticket_number),
    KEY queue_tickets_service_id_foreign (service_id),
    KEY queue_tickets_employee_id_foreign (employee_id),
    CONSTRAINT queue_tickets_service_id_foreign FOREIGN KEY (service_id) REFERENCES services (id),
    CONSTRAINT queue_tickets_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES employees (id)
);

-- Insert migration records
INSERT INTO migrations (migration, batch) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2025_06_08_150346_create_queue_tickets_table', 1),
('2025_06_08_150358_create_services_table', 1),
('2025_06_08_150400_create_employees_table', 1),
('2025_06_08_150420_create_employees_table', 1);

-- Insert admin user (email: admin@prediqueue.com, password: admin123)
INSERT INTO users (name, email, password, created_at, updated_at) VALUES
('Admin User', 'admin@prediqueue.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- Insert services
INSERT INTO services (name, prefix, active, created_at, updated_at) VALUES
('Cashier', 'CS', 1, NOW(), NOW()),
('Registrar', 'RG', 1, NOW(), NOW()),
('Admission', 'AD', 1, NOW(), NOW());

-- Insert employees (all passwords are 'password')
INSERT INTO employees (name, username, password, service_id, active, created_at, updated_at) VALUES
('John Cashier', 'cashier1', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, NOW(), NOW()),
('Mary Registrar', 'registrar1', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, NOW(), NOW()),
('Bob Admission', 'admission1', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, NOW(), NOW());

-- Optional: Insert some sample queue tickets for testing
INSERT INTO queue_tickets (ticket_number, service_id, status, created_at, updated_at) VALUES
('CS001', 1, 'waiting', NOW(), NOW()),
('CS002', 1, 'waiting', NOW(), NOW()),
('RG001', 2, 'waiting', NOW(), NOW()),
('AD001', 3, 'waiting', NOW(), NOW());

-- Display setup completion message
SELECT 'PrediQueue database setup completed successfully!' AS message;

-- Display login credentials
SELECT 'LOGIN CREDENTIALS:' AS info;
SELECT 'Admin Login:' AS type, 'admin@prediqueue.com' AS username, 'admin123' AS password
UNION ALL
SELECT 'Employee Login:', 'cashier1', 'password'
UNION ALL
SELECT 'Employee Login:', 'registrar1', 'password'
UNION ALL
SELECT 'Employee Login:', 'admission1', 'password'; 