# Online Shopping Store (Laravel E-Commerce Platform)

A full-featured e-commerce web application built with **Laravel**, **PHP**, **Blade**, **Bootstrap**, and **AdminLTE**. Developed as a solo university Web Programming course project, the platform includes a customer-facing storefront for browsing products and placing orders, alongside a role-protected Admin Dashboard for managing inventory, categories, and customer orders.

---

## Features

### Customer Storefront
* **Product Catalog & Filtering:** Browse products by category and brand, view detailed product pages, and explore featured items on the storefront home page.
* **Shopping Cart Management:** Add products to the cart, adjust item quantities, and remove items dynamically.
* **Checkout & Order Confirmation:** Complete purchases through a structured checkout flow with instant order confirmation summaries.
* **Authentication & Order History:** User registration and login (`AuthController`) with personal order history tracking (`OrderController`).

### Admin Panel (AdminLTE)
* **Role-Based Access Control:** Protected admin routes enforced via custom `AdminMiddleware` and `Role` / `User` relationships.
* **Product Management (CRUD):** Create, view, edit, and delete products, including brand details and category assignments (`Admin\ProductController`).
* **Category Management (CRUD):** Organize store inventory with full category creation and editing (`Admin\CategoryController`).
* **Order Management:** Review incoming customer orders and inspect itemized order details (`Admin\OrderController`).

---

## Tech Stack

* **Backend:** PHP, Laravel Framework
* **Frontend:** Laravel Blade Templates, HTML5, CSS3, Bootstrap, JavaScript, Vite
* **Admin UI:** AdminLTE (`jeroennoten/laravel-adminlte`), FontAwesome
* **Database:** Relational SQL (MySQL / PostgreSQL / SQLite via Laravel Migrations & Eloquent ORM)

---

## Project Structure

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   └── ProductController.php
│   │   │   ├── AuthController.php
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── OrderController.php
│   │   │   └── ShopController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── Category.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Product.php
│       ├── Role.php
│       └── User.php
├── database/
│   ├── migrations/        # Users, Roles, Categories, Products, Orders, OrderItems
│   └── seeders/           # AdminUserSeeder & DatabaseSeeder
├── resources/views/
│   ├── admin/             # AdminLTE views for categories, products, and orders
│   ├── layouts/           # Main shop and admin layouts
│   └── shop/              # Home, catalog, product details, cart, checkout, orders
└── routes/
    └── web.php            # Storefront, auth, and admin route definitions
```

---

## Local Setup & Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/TareqAljawhary/LaravelProject.git
   cd LaravelProject
   ```

2. **Install PHP & Frontend dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Open `.env` and update your database credentials (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
   *(This sets up the tables and runs `AdminUserSeeder` to create the default admin account.)*

5. **Start the development server**
   ```bash
   php artisan serve
   ```
   In a separate terminal (if compiling frontend assets with Vite):
   ```bash
   npm run dev
   ```

6. **Visit the application**
   Open `http://127.0.0.1:8000` in your browser.

---

## Author

**Tareq Aljawhary**  
* GitHub: [@TareqAljawhary](https://github.com/TareqAljawhary)  
* LinkedIn: [linkedin.com/in/tareqaljawhary](https://www.linkedin.com/in/tareqaljawhary/)
