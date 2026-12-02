# Office Supply Store

A small PHP/MySQL e-commerce application for browsing and managing office supplies. The project was built as a practical full-stack exercise using plain PHP rather than a framework, with a Bootstrap-based interface and a simple role-aware admin area.

The storefront covers the basic shopping flow: users can create an account, sign in, browse products by category, see active discounts, add available stock to their cart, and remove items from the cart. Administrators use the same application through a protected dashboard where they can maintain the catalogue and user access.

## What is included

### Customer area

- Account registration and login

- Session-based access control

- Product catalogue split into stationery, office supplies, and registrars and archiving

- Product images, prices, stock status, and active sale prices

- Add-to-cart flow with a quantity selector

- Stock reduction when an item is added to the cart

- Cart totals and item removal

- Sign out

### Admin area

- Restricted access for administrator accounts

- Add and update products

- Change price, stock quantity, category, manufacturer, and product status

- Delete products

- Add categories and manufacturers

- Create time-limited discounts for a product or a category

- Update and delete existing discounts

- Activate or block user accounts

## Tech stack

- **PHP** — server-side application logic

- **PDO** — database access with prepared statements

- **MySQL or MariaDB** — application data storage

- **Bootstrap 5** — responsive layout and UI components

- **Bootstrap Icons** — interface icons

- **HTML, CSS, and vanilla JavaScript** — presentation and small client-side interactions

There is no framework or build step. The application is made up of PHP pages and shared includes that can be served directly by Apache or another PHP-compatible web server.

## Requirements

- PHP 7.4+ with PDO MySQL enabled

- MySQL or MariaDB

- Apache, XAMPP, Laragon, or another local PHP server

- A browser with JavaScript enabled

## Local setup

1. Clone the repository into your web server's document root, for example `htdocs` when using XAMPP:

   ```bash
   git clone https://github.com/jelena-pavkovic/php_shop.git
   cd php_shop
   ```

1. Create a MySQL or MariaDB database for the application.

1. Copy the connection template and edit it with your local credentials:

   ```bash
   cp conn.example.php conn.php
   ```

   Update `conn.php` with the database host, database name, username, and password:

   ```php
   <?php
   $server = "localhost";
   $dbname = "shop_2023201325";
   $username = "shop_user";
   $password = "your_password";
   $pdo = new PDO("mysql:host=$server;dbname=$dbname", $username, $password);
   ```

1. Make sure the database contains the tables expected by the application:

   The repository does not include a database dump, so the schema and initial records need to be prepared separately.
  - `korisnici`
  - `kategorije`
  - `proizvodi`
  - `proizvodjaci`
  - `akcije`
  - `korpa`

1. Start Apache and MySQL/MariaDB, then open the project through the local server, for example:

   ```
   http://localhost/php_shop/index.php
   ```

## Project structure

```
.
├── index.php                 # Login page
├── register.php              # User registration form
├── user.php                  # Logged-in landing page and sale highlights
├── shop.php                  # Product catalogue
├── shop_prikaz.php           # Catalogue rendering by category
├── cart.php                  # Current user's cart
├── admin.php                 # Administrator dashboard
├── admin_product.php         # Product management UI
├── admin_sale.php            # Discount management UI
├── ins_*.php                 # Insert handlers
├── upd_*.php                 # Update handlers
├── delete_*.php              # Delete handlers
├── session_checker.php       # Login/session guard
├── nav.php                   # Shared navigation
├── conn.example.php          # Database connection template
├── style/                    # Page-specific stylesheets
└── images/                   # Store and product images
```

## Notes about the current implementation

This is a catalogue and cart application rather than a complete checkout system. It currently does not include order placement, payment processing, shipping, or an order history.

Adding an item to the cart also decreases the product's stock immediately. The current implementation does not provide a separate checkout or stock-restoration flow when an item is removed from the cart, so this behaviour is worth keeping in mind when extending the project.

The connection file is intentionally excluded from version control. Keep local credentials in `conn.php` and do not commit that file.

## Possible next steps

- Add a proper checkout and order history

- Move passwords to `password_hash()` and `password_verify()`

- Add server-side validation and CSRF protection to form handlers

- Add a database migration or seed script for easier setup

- Improve cart quantity editing and stock restoration

- Add automated tests for authentication, cart, and admin operations
