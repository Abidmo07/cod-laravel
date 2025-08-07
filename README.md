# 🛍️ Laravel E-Commerce Project (Backend)

## Overview
This Laravel-based **eCommerce backend** is built to support small to medium businesses that sell products online using **cash on delivery** (COD). The system supports product and category management, customer order tracking, and simple checkout without authentication.

---

## Features

- Product Management (Add / Edit / Delete)
- Category Management
- Order System with COD (Cash on Delivery)
- Admin Panel for Managing Orders
- Order Status Tracking (`confirmée`, `en livraison`, `livrée`, `retour`, `annulée`)
- Delivery Fee per Wilaya
- RESTful API Integration (optional)

---

## Requirements

- **PHP**: 8.1 or higher  
- **Composer**: Latest version  
- **Database**: MySQL 5.7+  
- **Laravel**: 11.x  

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/ecommerce-laravel.git
cd ecommerce-laravel
```
### 2. Install Dependencies

```bash
composer install

```
### 3. Set Up Environment Variables
```bash
cp .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```
### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Seed Database
```bash
php artisan db:seed
```
### 7. Serve the Application
```bash
php artisan serve
```
