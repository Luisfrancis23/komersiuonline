# PHP E-commerce Platform

A complete full-stack e-commerce platform built with PHP, MySQL, Bootstrap 5, and JavaScript.

## Features

### Client Features
- User registration and login
- Product browsing with categories
- Session-based shopping cart with AJAX
- Order placement and history
- Responsive Bootstrap UI

### Admin Features
- Secure admin login
- Product CRUD (Create, Read, Update, Delete)
- Category management
- Order management with status updates
- Dashboard overview

## Project Structure

- `assets/` - CSS, JS, and image files
- `ajax/` - AJAX endpoints for cart operations
- `config/` - Database connection and app configuration
- `classes/` - Core PHP classes (Product, Auth)
- `includes/` - Reusable header/footer components
- `admin/` - Admin dashboard and management pages
- `user/` - User authentication pages
- `schema.sql` - MySQL database schema

## Setup

1. Place the project in your web server's document root (e.g., `htdocs/tugastitu/`)
2. The database and initial data are created automatically on first visit
3. Default admin credentials: `admin@example.com` / `admin123`

## Database Schema

- `users` - User accounts (clients and admins)
- `categories` - Product categories
- `products` - Product catalog with images and pricing
- `orders` - Customer orders
- `order_items` - Individual items within orders

## Usage

### For Customers
1. Register or login at `/user/register.php` or `/user/login.php`
2. Browse products on the homepage
3. Add items to cart (AJAX-powered)
4. View cart at `/cart.php`
5. Checkout at `/checkout.php`
6. View order history at `/orders.php`

### For Admins
1. Login at `/admin/login.php`
2. Access dashboard at `/admin/dashboard.php`
3. Manage products at `/admin/products.php`
4. Manage categories at `/admin/categories.php`
5. Manage orders at `/admin/orders.php`

## Security Features

- Password hashing with `password_hash()`
- Session-based authentication
- Input validation and sanitization
- Admin role-based access control
- PDO prepared statements for SQL injection prevention
"# komersiuonline" 
