# ShopKart - Mini E-commerce Store (PHP + MySQL)

A small but complete e-commerce application built with **plain PHP 7.4+ and MySQL** (no framework). It demonstrates the core building blocks every PHP developer is expected to know: OOP with classes and autoloading, PDO with prepared statements, sessions, form validation, secure file uploads, password hashing, CSRF protection, and AJAX requests against PHP endpoints.

The frontend is built with **Bootstrap 5** plus a small amount of vanilla JavaScript for the AJAX cart actions.

---

## Features

### Storefront (public)
- Product catalog with category filter and search.
- Product detail page with stock awareness.
- Session-based shopping cart - add, update quantity, remove (all via AJAX).
- Checkout with server-side validation and confirmation page.
- Transactional order creation (order + line items + stock decrement, all-or-nothing).

### Admin panel (`/admin`)
- Username + password login with hashed passwords.
- Dashboard with product / order / revenue stats and low-stock alerts.
- Product CRUD with image upload (JPG, PNG, WEBP, max 2 MB).
- Order management with status updates.

### Cross-cutting
- CSRF token on every state-changing form.
- Output escaping via `e()` helper.
- PDO prepared statements everywhere.
- Per-session flash messages.

---

## Tech stack

| Layer    | Choice                                 |
|----------|----------------------------------------|
| Language | PHP 7.4 or newer                       |
| Database | MySQL 5.7+ / MariaDB 10.3+             |
| UI       | Bootstrap 5 (via CDN), custom CSS      |
| Scripts  | Vanilla JavaScript (`fetch` + JSON)    |

No Composer dependencies. A simple `spl_autoload_register` loads the classes.

---

## Folder structure

```
shopkart/
  index.php              Product catalog
  product.php            Product detail page
  cart.php               Cart page
  checkout.php           Checkout form
  order-success.php      Order confirmation page
  config/
    database.php         DB credentials and site constants
  classes/
    Database.php         Singleton PDO connection
    Product.php          Product model (CRUD, search)
    Cart.php             Session-backed cart
    Order.php            Order + transactional create()
    User.php             Admin login / register
  includes/
    init.php             Session, autoloader, helpers
    functions.php        e(), redirect(), url(), CSRF, image upload, flash
    header.php           Public site header
    footer.php           Public site footer
  ajax/
    add_to_cart.php
    update_cart.php
    remove_from_cart.php
  admin/
    index.php            Login page
    setup.php            First-time admin creation (delete after use)
    logout.php
    dashboard.php
    products.php         List + delete
    product-form.php     Add / edit
    orders.php           List + status update
    _layout_top.php      Admin chrome (top half)
    _layout_bottom.php   Admin chrome (bottom half)
  assets/
    css/style.css
    js/cart.js
  uploads/               Uploaded product images go here
  sql/schema.sql         Tables + seed data
```

---

## Setup with XAMPP (Windows / macOS / Linux)

1. **Install XAMPP** from https://www.apachefriends.org/ and start **Apache** and **MySQL** from the control panel.

2. **Copy the project** into `htdocs`:
   - Windows: `C:\xampp\htdocs\shopkart`
   - macOS:   `/Applications/XAMPP/htdocs/shopkart`
   - Linux:   `/opt/lampp/htdocs/shopkart`

3. **Create the database**: open http://localhost/phpmyadmin, click **New**, name it `shopkart`, create it.

4. **Import the schema**: open the new `shopkart` database in phpMyAdmin, click **Import**, choose `sql/schema.sql`, click **Go**. (Alternatively from the shell: `mysql -u root shopkart < sql/schema.sql`.)

5. **Verify the config** in `config/database.php`. The defaults (`root` user, no password, db `shopkart`) match a stock XAMPP install. If you set a MySQL root password, update `DB_PASS`. If you installed the app at a different URL prefix, update `BASE_URL`.

6. **Make `uploads/` writable** (Linux/macOS only):
   ```bash
   chmod 775 uploads
   ```

7. **Create the first admin user**: visit http://localhost/shopkart/admin/setup.php in your browser, pick a username and password. Then delete or rename `admin/setup.php`.

8. **Visit the store**: http://localhost/shopkart/

---

## PHP concepts demonstrated (interview cheat sheet)

| Concept                       | Where to find it                                                |
|-------------------------------|-----------------------------------------------------------------|
| OOP classes & static methods  | `classes/Product.php`, `classes/Cart.php`                       |
| Autoloading                   | `includes/init.php` (`spl_autoload_register`)                   |
| PDO + prepared statements     | every method in `classes/*.php`                                 |
| Database transactions         | `Order::create()`                                               |
| Sessions                      | `Cart`, `User::attemptLogin`, flash messages                    |
| Password hashing              | `User::register` / `User::attemptLogin` (`password_hash` / `password_verify`) |
| Form validation               | `checkout.php`, `admin/product-form.php`                        |
| File uploads with type checks | `includes/functions.php` `handle_image_upload()`                |
| CSRF protection               | `csrf_token()`, `csrf_field()`, `csrf_verify()` helpers          |
| XSS protection                | `e()` helper used in every template                             |
| AJAX with `fetch`             | `assets/js/cart.js` calling `ajax/*.php`                        |
| Pagination-friendly listing   | `Product::all()` accepts search + category filters              |

---

## What I would build next (talking points)

- Customer accounts and order history.
- Coupon codes and tax/shipping calculation.
- Payment-gateway integration (Razorpay or Stripe test mode).
- A REST/JSON API layer so a mobile app could hit the same backend.
- Unit tests for the model classes with PHPUnit.

---

## Notes

- This codebase is intentionally framework-free. The same patterns map directly to Laravel (PDO -> Eloquent, sessions -> `Session` facade, validation -> `FormRequest`, etc.) so it serves as a stepping stone.
- The seed data uses Indian rupees (`₹`) because the target audience is Indian users.
