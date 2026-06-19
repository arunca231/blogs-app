## project documentation
📘 Blog Management System (Laravel 11)
📌 Project Overview

This is a Laravel 11-based Blog Management System with authentication, role-based access, AJAX CRUD operations, comments system with nesting, and REST API support.

It is designed for both web + API usage and supports admin and user roles.


<!-- Authentication -->
User Registration
User Login
Admin Login
Laravel Breeze Authentication
Secure password hashing
Session-based authentication

<!-- Admin Seeder -->
A default admin user is created using database seeder:
Email: admin@admin.com
Password: password

<!-- Blog CRUD -->
Create Blog
Update Blog
Delete Blog
AJAX CRUD
Image Upload
WYSIWYG Editor (TinyMCE)

<!-- Blog Fields -->
Name
Date
Author
Content
Image

<!-- Comments System -->
Create Comments
Edit Comments
Delete Comments
Nested Comments (Replies)
Each comment shows:
Timestamp
Reply count
Blog shows total comment count

<!-- Authorization (Spatie Role System) -->
Roles:
Admin
User

<!-- Admin can: -->
Manage all blogs

<!-- User can: -->
View blogs
Add comments
Manage own comments only

<!-- API Features (Sanctum) -->

Authentication API
POST /api/login
body :
{
  "email": "admin@admin.com",
  "password": "password"
}

Blog Listing API
GET /api/blogs
Authorization: Bearer TOKEN

## Installation Guide

<!-- Clone Repository -->

git clone https://github.com/arunca231/blogs-app.git
cd blogs-app

<!-- Requirements -->
PHP 8.2+
Composer
MySQL
Node.js & NPM

<!-- Install PHP Dependencies -->
composer install
npm install
npm run build
npm run dev

<!-- Environment Configuration -->
cp .env.example .env
php artisan key:generate

<!-- Configure your database credentials -->
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_db
DB_USERNAME=root
DB_PASSWORD=

<!-- Database Migration & Seeding -->
php artisan migrate
php artisan db:seed

<!-- Start Application -->
php artisan serve
