
# Core PHP E‑Commerce (Ready-to-run)

**What this includes**
- Full frontend: Home, Products, Cart, Checkout, Orders, Profile
- Admin panel: Dashboard, Products, Categories, Orders, Users, Settings
- Database migrations (SQL)
- Authentication for Admin and Customer (session-based)
- Stripe integration (server-side via curl)
- Responsive Bootstrap UI (CDN)
- Simple JSON APIs (mobile-ready)

**How to install (XAMPP / htdocs)**

1. Copy the `corephp_shop` folder into `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux).
2. Start Apache and MySQL from XAMPP control panel.
3. Create a MySQL database (e.g., `corephp_shop`) and a MySQL user or use `root` with no password for local dev.
4. Import the SQL migration: `database/migrations.sql` into the database (use phpMyAdmin or mysql CLI).
5. Open `config.php` and update DB credentials and Stripe keys (`STRIPE_SECRET_KEY`, `STRIPE_PUBLISHABLE_KEY`).
6. Visit `http://localhost/corephp_shop/` in your browser.
7. Admin panel: `http://localhost/corephp_shop/admin/` — use admin@example.com / password `admin123` (created by migration).

**Notes**
- Stripe: For testing, use test keys from your Stripe dashboard and test card 4242 4242 4242 4242.
- This scaffold focuses on clarity and ease-of-use. Enhance security (password hashing iterations, CSRF tokens, input validation) before production.

