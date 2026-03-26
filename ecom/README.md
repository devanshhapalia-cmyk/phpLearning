# ShopNow — PHP + MySQL E-Commerce

## Folder placement
Put the `ecom/` folder inside your server's web root:
- XAMPP  → `C:/xampp/htdocs/ecom/`
- WAMP   → `C:/wamp64/www/ecom/`
- Linux  → `/var/www/html/ecom/`

Then open: `http://localhost/ecom/public/`

---

## 1. Database setup
1. Open phpMyAdmin → `http://localhost/phpmyadmin`
2. Run the contents of `database.sql` (import or paste in SQL tab)
3. This creates the `ecom` database with all tables + sample products

---

## 2. Config (if needed)
Edit `config/db.php` — change `DB_USER` / `DB_PASS` if your MySQL isn't root/empty.

Edit `config/app.php` — change `BASE_URL` if your folder name differs:
```php
define('BASE_URL', '/ecom/public');
```

---

## 3. Enable mod_rewrite (Apache)
XAMPP: open `httpd.conf`, find `AllowOverride None` for your htdocs and change to `AllowOverride All`.
Then restart Apache.

---

## Project Structure
```
ecom/
├── public/              ← Web root (point your browser here)
│   ├── index.php        ← Front controller / router
│   └── .htaccess        ← URL rewriting
├── src/
│   ├── controllers/     ← AuthController, ProductController, CartController...
│   ├── models/          ← UserModel, ProductModel, CartModel, OrderModel...
│   ├── views/
│   │   ├── layouts/     ← header.php, footer.php, 404.php
│   │   ├── auth/        ← login.php, register.php
│   │   ├── products/    ← index.php, show.php
│   │   ├── cart/        ← index.php
│   │   ├── address/     ← index.php
│   │   └── checkout/    ← index.php, success.php
│   └── helpers/         ← (add shared utility functions here)
├── config/
│   ├── db.php           ← PDO connection
│   └── app.php          ← Constants, session, helpers (e, redirect, flash, CSRF)
├── assets/
│   ├── css/style.css    ← Full design system with dark/light mode
│   ├── js/main.js       ← Theme toggle, qty controls, flash dismiss
│   └── images/          ← Put product images here
└── database.sql         ← Full schema + sample data
```

---

## Routes
| Method | URL                    | Description           |
|--------|------------------------|-----------------------|
| GET    | /                      | Product listing       |
| GET    | /products              | Product listing       |
| GET    | /product?id=X          | Product detail        |
| GET    | /register              | Register form         |
| POST   | /register              | Create account        |
| GET    | /login                 | Login form            |
| POST   | /login                 | Authenticate          |
| GET    | /logout                | Logout                |
| GET    | /cart                  | Cart page             |
| POST   | /cart/add              | Add item              |
| POST   | /cart/update           | Update qty            |
| POST   | /cart/remove           | Remove item           |
| GET    | /address               | Address list + form   |
| POST   | /address/save          | Save address          |
| GET    | /checkout?address_id=X | Review order          |
| POST   | /checkout/place        | Place order           |
| GET    | /checkout/success      | Order confirmation    |

---

## Security features included
- CSRF tokens on every POST form
- Password hashing with `password_hash()` (bcrypt cost 12)
- Session regeneration on login (prevents session fixation)
- Full session destroy on logout
- PDO prepared statements everywhere (no SQL injection)
- `htmlspecialchars()` on all output via `e()` helper
- Auth guard `requireAuth()` on all protected routes
- Generic "Invalid email or password" message (doesn't leak which is wrong)
- DB transaction for order creation (atomic, stock checked)
