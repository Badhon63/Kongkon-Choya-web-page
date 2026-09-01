# Kongkon Choya — Handmade Bangles & Antique Jewels 💎✨

A web application for **Kongkon Choya**, specializing in handmade bangles, traditional jewelry, and custom appointment bookings. Built with PHP, MySQL, and responsive HTML/CSS.

---

## 🚀 Features

- **Storefront & Product Catalog**: Browse collections, featured items, and handcrafted bangles (`index.php`, `shop.php`, `collections.php`, `product.php`).
- **Order Management**: Customers can place orders online (`place_order.php`, `thankyou.php`).
- **Appointment Booking**: Book custom design consultations (`about.php`).
- **Admin Dashboard**: Admin login and portal to view customer orders and manage appointments (`login.php`, `login_check.php`, `admin_orders.php`, `admin_appointments.php`).

---

## 📁 Database Consolidation

> [!NOTE]
> All database calls are centralized in **[`db_connect.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/db_connect.php)**. 
> It dynamically supports both **Local Development** (defaulting to `localhost`, `root`, ``, `jewellery_shop`) and **Live Cloud Hosting** (via environment variables).

---

## 💻 Localhost Setup Guide

### 1. Prerequisites
- **PHP**: Installed locally (PHP 8.x). Verify with `php -v`.
- **MySQL / MariaDB**: Installed via XAMPP, WAMP, Laragon, or standalone MySQL Server.

### 2. Local Database Setup
1. Start your local MySQL server (e.g., open XAMPP Control Panel and start **MySQL** & **Apache**).
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) or MySQL CLI.
3. Create a new database named `jewellery_shop`:
   ```sql
   CREATE DATABASE jewellery_shop;
   USE jewellery_shop;
   ```
4. Create the required tables:

   **Admins Table:**
   ```sql
   CREATE TABLE admins (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL
   );

   INSERT INTO admins (username, password) VALUES ('admin', 'admin123');
   ```

   **Orders Table:**
   ```sql
   CREATE TABLE orders (
       id INT AUTO_INCREMENT PRIMARY KEY,
       product VARCHAR(255) NOT NULL,
       customer_name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL,
       phone VARCHAR(20) NOT NULL,
       address TEXT NOT NULL,
       quantity INT NOT NULL,
       message TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

   **Appointments Table:**
   ```sql
   CREATE TABLE appointments (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL,
       appointment_date DATE NOT NULL,
       message TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

### 3. Running Locally

Option A: **PHP Built-in Server**
Run the following command in the project directory:
```bash
php -S localhost:8000
```
Open your browser and navigate to `http://localhost:8000`.

Option B: **XAMPP / Apache**
Copy this repository directory into your XAMPP `htdocs` folder:
`C:\xampp\htdocs\b1t.Kongkon-Choya-web-page`
Access it via `http://localhost/b1t.Kongkon-Choya-web-page/index.php`.

---

## 🌐 Live Host Deployment Guide (Vercel & Cloud DB)

### Why Vercel Requires `vercel.json`
Vercel is natively designed for static assets and Serverless Node.js functions. Uploading raw `.php` files directly without runtime configuration causes Vercel to serve `.php` files as raw downloadable files (browser downloads an unknown file).

To fix this, our repository includes a **[`vercel.json`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/vercel.json)** pointing all routes to a single Serverless Function router ([`api/index.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/api/index.php)):

```json
{
  "version": 2,
  "builds": [
    {
      "src": "api/index.php",
      "use": "vercel-php@0.7.1"
    }
  ],
  "routes": [
    {
      "handle": "filesystem"
    },
    {
      "src": "/(.*)",
      "dest": "/api/index.php"
    }
  ]
}
```

### 1. Database Hosting Setup (Supabase / Remote Cloud Database)
Since Vercel serverless functions are stateless, `localhost` MySQL does not exist on Vercel.

1. Create a remote database project on **Supabase** or cloud database provider (e.g. Railway, Aiven, PlanetScale, TiDB Cloud).
2. Create the SQL schema (`orders`, `appointments`, `admins`) in your remote database.

### 2. Configure Vercel Environment Variables
In your Vercel Project Settings (`Settings > Environment Variables`), add the following:

| Environment Variable | Description | Example Value |
| :--- | :--- | :--- |
| `DB_HOST` | Remote database host domain | `aws-0-us-east-1.pooler.supabase.com` / `db.xxx.railway.app` |
| `DB_USER` | Database username | `postgres` / `root` |
| `DB_PASS` | Database password | `your_secret_password` |
| `DB_NAME` | Database name | `postgres` / `jewellery_shop` |
| `DB_PORT` | Database connection port | `5432` / `3306` |

### 3. Deploy to Vercel
- Push code to your GitHub repository connected to Vercel, or deploy using Vercel CLI:
```bash
npx vercel --prod
```

---

## 🛠 Tech Stack
- **Backend**: PHP 8.x
- **Database**: MySQL / PostgreSQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Hosting**: Vercel (Serverless PHP) + Cloud DB / XAMPP Localhost

---

## 📜 Version History

### `v1.2.0` (2026-09-01)
- **Vercel Hobby Plan 12 Serverless Functions Limit Fix**: Created a central Serverless Function router at `api/index.php` and updated `vercel.json` to route requests through a single function entry point instead of creating 14 separate functions for each `.php` file.

### `v1.1.0` (2026-07-25)
- **Vercel Serverless PHP Support**: Added `vercel.json` using the `@vercel/php` runtime builder to process PHP dynamically on Vercel instead of triggering unhandled static downloads.
- **Database Connection Consolidation**: Unified all database connection logic into [`db_connect.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/db_connect.php) with environment variable support (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`) for cloud databases (e.g. Supabase) while preserving local fallback defaults.
- **Codebase Standardization & Cleanup**: Removed redundant `db_connect1.php` file and updated [`about.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/about.php), [`admin_appointments.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/admin_appointments.php), [`login_check.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/login_check.php), [`admin_orders.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/admin_orders.php), and [`place_order.php`](file:///c:/Users/.../Documents/GitHub/%5Bpersonal%5D/b1t.Kongkon-Choya-web-page/place_order.php) to use `db_connect.php`.
- **Project Setup Documentation**: Created `README.md` with localhost (XAMPP / PHP built-in server) and live host (Vercel + Supabase) installation guides.

### `v1.0.0`
- Initial release of Kongkon Choya e-commerce platform with product catalog, order placement, appointment booking, and admin management system.

