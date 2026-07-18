# StepStyle - Shoes Store (Full Stack PHP + MySQL)

A complete e-commerce website for selling shoes, built with HTML5, CSS3, Bootstrap 5, JavaScript, PHP (mysqli, prepared statements) and MySQL.

## Setup Instructions (XAMPP)

1. Copy the whole `stepstyle` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create nothing manually — just click **Import**, choose `database/database.sql`, and run it. This creates the `stepstyle_db` database with all tables and sample products/categories.
4. Check `includes/db_connect.php` — the default XAMPP credentials (`root` / no password) are already set. Update if your MySQL setup differs.
5. Create your admin account by visiting: `http://localhost/stepstyle/admin/setup.php` (fill the one-time form). **Delete `admin/setup.php` after use** for security.
6. Visit the site:
   - Customer site: `http://localhost/stepstyle/index.php`
   - Admin panel: `http://localhost/stepstyle/admin/login.php`

## Folder Structure

```
stepstyle/
├── admin/              Admin panel (dashboard, products, categories, orders, customers)
│   └── includes/        Admin header/sidebar/footer
├── css/style.css        Global styles (dark + white + gold premium theme) + responsive rules
├── js/script.js         Global JS (cart AJAX, form validation, gallery, admin sidebar toggle)
├── images/              Product & category images (sample images included)
├── uploads/              Reserved for future uploads (e.g. profile photos)
├── includes/             Shared PHP includes (db connection, header, navbar, footer, functions)
│   ├── mail_config.php   PHPMailer + Gmail SMTP settings (edit this to receive emails)
│   └── PHPMailer/         PHPMailer library (do not edit)
├── database/database.sql Full schema + sample data
├── index.php, shop.php, product.php, cart.php, checkout.php, ...
```

---

## 📧 Email Notifications (Contact Form + New Orders)

Jab koi customer **Contact Us** form bhare, ya **checkout** karke order place kare, to message database mein save hone ke sath-sath aapki Gmail par bhi email chali jati hai (`includes/mail_config.php` mein set ki gayi address par — abhi `nomankhanaptech@gmail.com`).

### Setup (zaroori step)

1. **2-Step Verification ON karein:**
   `myaccount.google.com/security` → "2-Step Verification" → on-screen steps follow karein.

2. **App Password banayein:**
   `myaccount.google.com/apppasswords` → naam likhein (jaise `StepStyle Website`) → "Create" → jo 16-digit password milega usay copy kar lein.
   *(Normal Gmail password kaam nahi karega — Google App Password hi chalega.)*

3. **`includes/mail_config.php` file kholein**, is line mein wo 16-digit password paste kar dein:
   ```php
   define('MAIL_SMTP_PASSWORD', 'xxxx xxxx xxxx xxxx');
   ```
   Agar kisi aur Gmail par email lena/bhejna ho, to yehi file mein `MAIL_SMTP_USERNAME` aur `MAIL_TO_ADDRESS` bhi update kar dein.

4. **XAMPP ka `openssl` extension ON karein:** XAMPP Control Panel → Apache → Config → `php.ini` → `;extension=openssl` line se `;` hata dein → Save → Apache restart karein.

Test karne ke liye: website ka Contact Us form bhar kar submit karein, ya ek test order place karein — 1-2 minute mein email aa jani chahiye.

---

## 📱 Responsive Design

Poori website mobile, tablet aur desktop teenon par sahi tarah kaam karti hai:

- Navbar, hero banner, product/category cards, forms aur tables — sab chhoti screens par apna size/layout adjust karte hain (`css/style.css` ke end mein `@media` rules dekhein).
- Cart, orders aur admin panel ki saari tables `table-responsive` mein wrapped hain, taake mobile par table horizontally scroll ho jaye, layout na toote.
- Admin panel ka sidebar mobile par hamburger button se khulne wala off-canvas drawer ban jata hai.

Test karne ke liye: Chrome mein `F12` → **Toggle Device Toolbar** (mobile icon) → koi bhi phone size select karein.

## Features Implemented

**Customer site:** homepage with hero banner, categories, featured/new/best-seller sections,
search & filter, product detail pages with image gallery, cart (AJAX quantity/remove),
checkout with COD, register/login (bcrypt password hashing + sessions), profile editing,
password change, order history, About/Contact/FAQ/Privacy pages, newsletter footer form.

**Admin panel:** secure admin login/session, dashboard with revenue/orders/customers/products stats
and low-stock alerts, product CRUD with image upload & gallery, category CRUD, customer management
(block/unblock), order management with status updates (Pending → Confirmed → Processing → Shipped →
Delivered → Cancelled) and delete, contact message inbox.

## Payments

Cash on Delivery (COD) is fully functional end-to-end. The `payments` table and `orders.payment_method`
enum already include `Stripe`, `PayPal`, `JazzCash`, `Easypaisa` so a gateway can be wired into
`checkout.php` later without changing the database schema.

## Security Notes

- All queries use **prepared statements** (mysqli) to prevent SQL injection.
- Passwords are hashed with **bcrypt** (`password_hash` / `password_verify`).
- Sessions gate every protected page (`requireLogin()` / `requireAdmin()` in `includes/functions.php`).
- All form inputs are sanitized server-side (`clean()`) and validated client-side (`js/script.js`).

## Default Login (create your own)

There is intentionally **no hardcoded admin password** in the SQL file — bcrypt hashes are
server-specific. Run `admin/setup.php` once after import to create your own secure admin account,
then delete that file.
