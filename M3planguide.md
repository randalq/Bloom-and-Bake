# Bloom & Bake — M3 Audit Report

**Project:** Bloom & Bake — Online Bakery & Flowers Store
**Stack:** XAMPP · PHP 8 · MySQL · HTML/CSS · JavaScript
**Audited by:** Claude Code

---

## Summary

| | Count |
|---|---|
| Total requirements checked | 103 |
| Already done / compatible | 9 |
| Missing / needs work | 94 |
| Blockers (critical issues) | 7 |

---

## Critical Blockers

> These must be resolved **before any page work begins**. They will break multiple pages if left unfixed.

### 1 — Merge conflict in `Contact.html`
Raw git conflict markers on lines 69–79 (`<<<<<<< HEAD`, `=======`, `>>>>>>> 312d6e2`). The file produces broken HTML as-is and cannot be served. Fix this first — takes 2 minutes.

### 2 — Plain-text passwords everywhere
The `admin` table stores `'12345'`, `'1111'` etc. as plain text. `Login.html` hardcodes the same passwords in **client-side JavaScript** — visible to anyone who opens DevTools. All admin passwords must be re-hashed with `password_hash()` in the DB. Login must use `password_verify()` in PHP. This is a graded security requirement.

### 3 — `session_start()` called in the wrong places
`AddToCart.php`, `ClearCart.php`, `RemoveItem.php`, and `UpdateCart.php` each call `session_start()` independently. In M3, `session_start()` must be called **exactly once** inside `navbar.php`. If any page includes `navbar.php` AND calls `session_start()` itself, PHP will throw a "session already started" warning that corrupts the page.

### 4 — SQL injection in `Queries.php`
Every existing query function uses raw string interpolation — `WHERE product_id = $id`, `WHERE category = '$category'` etc. None use prepared statements. These must **not** be ported to M3 without being rewritten using `$conn->prepare()` / `bind_param()`.

### 5 — No `includes/session_check.php` exists
`admin.php`, `admin_products.php`, and `admin_orders.php` are completely unprotected. Any user who knows the URL can access the admin panel without logging in.

### 6 — `\r\n` embedded in product names and image filenames
Rows like `'Red Roses Bouquet\r\n'` and `'Red Roses Bouquet.jpg\r\n'` will produce broken `<img src>` paths and broken display names on every PHP page that queries products. Must be cleaned with `UPDATE` in SQL, or defensively wrapped with `trim()` in every PHP output.

### 7 — `db_connect.php` does not exist at `includes/db_connect.php`
Every page in M3 that queries the DB will fail with a fatal `require_once` error until this file is created at the correct path.

---

## Recommended Build Order

Work in this exact order to avoid blocking dependencies:

1. **Fix merge conflict** in `Contact.html`
2. **Create `includes/db_connect.php`** — copy from `src/data/DbConnection.php`, adjust path
3. **Create `includes/session_check.php`** — 5 lines of PHP, required by all admin pages
4. **Create `includes/navbar.php`** — fix broken `Header.html` structure, add `session_start()`, add cart count from `$_SESSION['cart']`
5. **Create `includes/footer.php`** — port from `Footer.html`, update `.html` links to `.php`
6. **Fix DB** — re-hash admin passwords, clean `\r\n` data with SQL `UPDATE`, add `messages` table
7. **Build `login.php`** — depends on DB + session, must work before any protected page can be tested
8. **Build `index.php`** — depends on includes + DB
9. **Build `category.php`** — depends on DB, consolidates `Cakes.html` + `Flowers.html`
10. **Build `product_details.php`** — depends on DB + cart session. **Add Help ? button here (graded M2 item)**
11. **Build `cart.php`** — absorbs action files, depends on session
12. **Build `checkout.php`** — depends on cart session + orders tables
13. **Build `order_confirm.php`** — depends on checkout completing successfully
14. **Build `account.php`** — depends on login session + orders table
15. **Build `wishlist.php`** — depends on session + product_details Add-to-Wishlist form
16. **Build `admin.php`** — depends on session_check + DB counts
17. **Build `admin_products.php`** — depends on session_check, DB, file upload. **Wire search to real PHP query (graded M2 item)**
18. **Build `admin_orders.php`** — depends on session_check + orders table
19. **Build `about.php`, `contact.php`, `terms.php`** — static/near-static, can be built any time after includes are ready
20. **Create `assets/uploads/`** + **`js/validation.js`** + **`js/cart.js`** — before testing upload and checkout validation

---

## File-by-File Audit

---

### `index.php` — currently `src/pages/HomePage.html`

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:**
- Static HTML content (hero, featured cards, footer) gives a solid visual starting point to port into PHP
- `Style.css` linked correctly (relative path will need updating in M3 flat structure)

❌ **Missing:**
- File is `.html` not `.php` — must be converted
- `db_connect.php` not included anywhere
- No `navbar.php` / `footer.php` includes — header and footer are fully inline on every page
- Featured products section is 100% hardcoded HTML — no PHP loop, no DB query
- Category counts are hardcoded — no PHP count from DB
- No `$_SESSION['cart']` read anywhere — cart icon shows no live count
- Product image paths hardcoded to `assets/images/` — M3 needs `assets/uploads/`
- All product links go to `ProductDetails.html` — must change to `product_details.php?id=X`

⚠ **Needs change:**
- Nav links still point to `.html` pages — every `href` must be rewritten to `.php`
- `ADD TO CART` buttons are dead `<button>` elements with no form or action

> The page is fully static. Every product card must be replaced with a PHP `while` loop. The nav is copied manually on every page — once `navbar.php` exists, all inline headers get deleted.

---

### `category.php` — currently split between `Cakes.html` and `Flowers.html`

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:**
- Good visual card layout and category filtering UI exists across `Cakes.html` + `Flowers.html` as a reference
- 8 cake products and 8 flower products are hardcoded — gives a realistic dataset to validate against

❌ **Missing:**
- No `category.php` file exists — must be created
- No `db_connect.php` include
- Products are all hardcoded — no PHP loop from `products` table
- No real HTML `<form>` GET parameter for category filter — buttons are dead `<button type="button">` elements
- No `WHERE category = ?` query — filtering is cosmetic only
- No product card links to `product_details.php?id=X` — all go to `ProductDetails.html`

⚠ **Needs change:**
- M3 collapses `Cakes.html`, `Flowers.html`, and the product listing into a single `category.php` — both HTML files must be deleted after migration

> Two source files merge into one PHP file. The visual design is reusable; the entire product-display logic must be rewritten.

---

### `product_details.php` — currently `src/pages/ProductDetails.html`

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:**
- +/− quantity buttons are visually present (`qty-btn` class) — JS behaviour needs to be verified/added
- Product layout, image gallery, specs table, and "You May Also Like" section are well-designed and can be reused as a template

❌ **Missing:**
- No `db_connect.php` include
- Page shows one hardcoded product ("Red Rose Bouquet") — no `?id` URL read, no DB query
- No "Product not found" guard — page would crash if `?id` is missing
- ⚠ **GRADED M2 MISSING FEATURE: "Help ?" button does not exist anywhere in this file — zero trace of it**
- No Help `<div>` or JS toggle function anywhere
- `ADD TO CART` is an `<a href="Checkout.html">` anchor — not a form POST, does not store anything in Session
- `ADD TO WISHLIST` is a dead `<button>` — no Session write
- No stock check against DB
- `AddToCart.php` logic not absorbed — page still links to `Checkout.html`
- "You May Also Like" links all go to `ProductDetails.html` instead of `product_details.php?id=X`

⚠ **Needs change:**
- Quantity display is a `<span>` — when turned into a form POST, the quantity value must be submitted as a hidden input or a proper `<input>` field
- Price is displayed as `$29.99` (USD) — most other pages use SAR — needs unification

> **The Help ? button is a graded item that was flagged missing in M2 and is still completely absent.** Must be built from zero: add `<button id="help-btn">Help ?</button>`, a hidden `<div id="help-div">` with content, and a JS `toggle()` call.

---

### `cart.php` — currently `src/pages/Checkout.html`

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:**
- Cart table layout (Product / Price / Quantity / Total / Remove columns) exists in `Checkout.html` and can be reused as the HTML template
- Update quantity input and Delete button are visually present

❌ **Missing:**
- No `db_connect.php` include
- Cart items are hardcoded HTML rows — no `$_SESSION['cart']` read, no PHP loop
- No per-item DB query for current name/price/image
- No subtotal or grand total calculated by PHP
- Remove button has no action (dead `<button class="delete-btn">`)
- Update button has no action (dead `<button class="update-btn">`)
- "Delete All" button has no action
- No "Your cart is empty" message — hardcoded table rows always shown
- No navbar cart count from Session
- Logic from `ClearCart.php`, `RemoveItem.php`, `UpdateCart.php` not absorbed

⚠ **Needs change:**
- Current `Checkout.html` acts only as a cart view — it has no delivery/payment form. M3 splits this into two pages: `cart.php` (this file's content) and `checkout.php` (a new form to be built)

> The existing action files have the right session logic and can be absorbed almost directly. The key migration is removing standalone files and handling everything via `$_POST` on `cart.php` itself.

---

### `checkout.php` — does not exist (`Checkout.html` is the cart, not a checkout form)

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:** Nothing — this page does not exist in any form

❌ **Missing:**
- File does not exist
- No `db_connect.php` include
- No customer info form (name, email, phone, address fields)
- No JS validation of form fields
- No PHP validation that cart is not empty
- No `INSERT INTO orders` on submit
- No `INSERT INTO order_items` on submit
- No stock subtraction from `products` table
- Order total not calculated server-side — no protection against tampered hidden fields
- Cart not cleared after success
- No redirect to `order_confirm.php`

> This entire page must be built from scratch. It is the most complex page in the project — it touches three tables (`orders`, `order_items`, `products`) in a single transaction. A database transaction (`BEGIN` / `COMMIT` / `ROLLBACK`) is strongly recommended to prevent partial order saves.

---

### `order_confirm.php` — does not exist (New Page)

**Status: NOT STARTED** | Estimated work: **Medium**

✅ **Done:** Nothing — file does not exist

❌ **Missing:**
- File does not exist
- No "Your order has been placed!" message with real order number
- No order summary read from DB by order ID
- No JS cookie set (`last_order=ORDER_ID`, 30-day expiry)
- No "Continue Shopping" link to `category.php`
- No redirect guard if accessed without a valid order ID

---

### `login.php` — currently `src/pages/Login.html`

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:**
- Form UI (username/password fields, submit button) is complete and styled

❌ **Missing:**
- File is `.html` not `.php`
- **CRITICAL: Authentication is 100% client-side JavaScript — credentials are hardcoded in the page source, visible to anyone who opens DevTools**
- No PHP `password_verify()` check against DB
- No PHP `password_hash()` on sign-up (no sign-up form exists at all)
- No session storage of `user_id` / `user_name` on login success
- No "Invalid email or password" shown on same page (currently uses `alert()`)
- No check for duplicate email before insert
- No server-side form validation
- Login only handles admin — no customer login flow exists
- No `db_connect.php` include

⚠ **Needs change:**
- Page uses `localStorage` (`isLoggedIn`, `adminName`) instead of PHP Sessions — fundamentally wrong for M3
- No separate Sign Up tab/section exists — M3 requires both Sign In and Sign Up on the same page

> **This is a critical security failure.** Plain-text passwords are hardcoded in JavaScript. The entire authentication system must be replaced with PHP + `password_hash()` / `password_verify()` against the DB. The `localStorage` approach must be completely removed.

---

### `account.php` — does not exist

**Status: NOT STARTED** | Estimated work: **Medium**

✅ **Done:** Nothing

❌ **Missing:**
- File does not exist
- No `session_check.php` include
- No check for `$_SESSION['user_id']` — no redirect to `login.php` if not logged in
- No display of logged-in user's name from Session
- No PHP query on `orders` table filtered by user ID
- No JS `document.cookie` read for `last_order`
- No "No recent purchases found" fallback

---

### `wishlist.php` — does not exist

**Status: NOT STARTED** | Estimated work: **Medium**

✅ **Done:** Nothing

❌ **Missing:**
- File does not exist
- No "Add to Wishlist" form in `product_details.php` (button is a dead `<button>` with no action)
- No `$_SESSION['wishlist']` array read
- No DB query for each product's details
- No remove button that writes to Session
- No empty wishlist message

---

### `about.php` — currently `src/pages/About.html`

**Status: NEEDS WORK** | Estimated work: **Small**

✅ **Done:**
- Static content exists and is suitable
- Header and footer markup are present

❌ **Missing:**
- File is `.html` not `.php` — must be renamed/converted
- No `navbar.php` include (header is inline)
- No `footer.php` include (footer is inline)

⚠ **Needs change:**
- Nav links all point to `.html` pages — must be updated to `.php`

> Content is complete. Conversion is primarily renaming and swapping inline header/footer for include statements.

---

### `contact.php` — currently `src/pages/Contact.html`

**Status: NEEDS WORK — BLOCKER** | Estimated work: **Medium**

✅ **Done:**
- Basic contact information (email, WhatsApp, Instagram, map section) is present

❌ **Missing:**
- File is `.html` not `.php`
- No `db_connect.php` include
- No contact form (name, email, message fields) — page only has direct links, no form
- No PHP that inserts into `messages` / `contact_us` table (table doesn't exist in DB either)
- No JS validation
- No success message on same page

⚠ **Needs change:**
- **BLOCKER: File has an unresolved git merge conflict — lines 69–79 contain raw `<<<<<<< HEAD`, `=======`, `>>>>>>> 312d6e2` conflict markers. The file will produce broken HTML as-is and cannot be served.**
- The duplicated `<section class="map-section">` block means the map section appears twice in the file
- Nav links point to `.html` pages

> Fix the merge conflict **first** before any other work on this file. A contact form + `messages` table also needs to be designed and added to `database.sql`.

---

### `terms.php` — does not exist

**Status: NOT STARTED** | Estimated work: **Small**

✅ **Done:** Nothing — footer has a "Terms of Service" `href="#"` placeholder link — content never existed

❌ **Missing:**
- File does not exist
- No `navbar.php` / `footer.php` includes
- No static terms content

> Purely static page — no DB needed. Just needs the file created with includes and placeholder text.

---

### `admin.php` — currently `src/pages/AdminDashboard.html`

**Status: NOT STARTED** | Estimated work: **Medium**

✅ **Done:**
- Dashboard card layout (Users / Orders / Products) exists
- Logout button link exists (currently points to `Login.html`)

❌ **Missing:**
- File is `.html` not `.php`
- **CRITICAL: No `session_check.php` include — page is accessible without login**
- No `$_SESSION['admin_logged_in']` check anywhere
- No PHP count of total products from DB
- No PHP count of total orders from DB
- Logout button is just an `<a href="Login.html">` anchor — it does **not** destroy the session
- No promotions section merged in (required by M3 plan)
- No `db_connect.php` include

⚠ **Needs change:**
- Currently uses `localStorage` for login state (checked via `Header.html` script) — must be replaced with PHP Sessions
- Dashboard stats ("Users", "Orders", "Products") are just static labels with no numbers

---

### `admin_products.php` — currently `src/pages/Products.html`

**Status: NOT STARTED** | Estimated work: **Large**

✅ **Done:**
- A search input is visually present (`<input type="text" placeholder="Search products...">`)
- Table structure (ID, Name, Category, Price, Stock, Image columns) exists
- Category filter buttons (All / Cakes / Flowers) are present in the UI

❌ **Missing:**
- File is `.html` not `.php`
- **CRITICAL: No `session_check.php` include**
- ⚠ **GRADED M2 MISSING FEATURE: Search input has no `<form>` wrapper, no `method`, no `action`, and no `WHERE name LIKE '%keyword%'` query behind it. It is a visual placeholder only.**
- Category filter buttons are dead `<button type="button">` elements — no PHP query behind them
- `<tbody>` is completely empty — no PHP loop querying products from DB
- No "Add Product" form with `enctype="multipart/form-data"` for file uploads
- No PHP `INSERT INTO products` logic
- No PHP `move_uploaded_file()` to `assets/uploads/`
- No edit form that loads product data into fields
- No PHP `UPDATE` on edit submit
- No "keep old image if none uploaded" logic
- No PHP `DELETE WHERE id = ?`
- No `db_connect.php` include

⚠ **Needs change:**
- Table header has "Admin ID" column — not required per M3 plan, needs redesign
- "Add Product" link is `href="#"` — completely non-functional

> **Both M2 missing features are flagged on this page and `product_details.php`.** The search input looks done but is entirely fake — it must be rewired end-to-end with a `<form method="GET">`, PHP filtering, and a real query.

---

### `admin_orders.php` — currently `src/pages/Orders.html`

**Status: NOT STARTED** | Estimated work: **Medium**

✅ **Done:**
- Table structure (Order ID, Customer ID, Admin ID, Total Price, Order Date, Order Status) is present
- A search input exists (non-functional — same issue as admin products)
- Filter buttons (All / Pending / Processing / Shipped) are present in the UI

❌ **Missing:**
- File is `.html` not `.php`
- **CRITICAL: No `session_check.php` include**
- `<tbody>` is completely empty — no PHP loop
- No PHP `SELECT` from `orders` table
- No customer name or email displayed (table only shows Customer ID)
- No "Update Status" form on each row → no PHP `UPDATE orders SET order_status`
- No `db_connect.php` include

⚠ **Needs change:**
- "Admin ID" column is not useful for the admin — replace with customer name/email per M3 row spec

---

## Includes Audit

---

### `includes/db_connect.php`

**Status: NEEDS WORK (exists at wrong path)** | Estimated work: **Small**

✅ **Done:**
- `src/data/DbConnection.php` exists and contains a working `mysqli` connection to `bloom_bake` DB
- Credentials match XAMPP defaults (root, empty password)
- Connection error handling (`die()`) is present

❌ **Missing:**
- File is at `src/data/DbConnection.php` — must be moved to `includes/db_connect.php`
- No page currently includes this file — every page that queries the DB needs `require_once 'includes/db_connect.php'` added

> File content is fine. It is a copy + move + path-fix operation.

---

### `includes/navbar.php`

**Status: NOT STARTED** | Estimated work: **Medium**

✅ **Done:**
- `src/components/Header.html` exists and has nav link structure to reference

❌ **Missing:**
- `includes/navbar.php` does not exist
- **CRITICAL: `Header.html` has a broken HTML structure — line 39 has a stray `</header>` closing tag with no matching open, and the `<script>` block appears outside any element**
- No `session_start()` call (must live here and only here per M3 rules)
- No `$_SESSION['cart']` read for live cart count
- Cart count badge does not exist anywhere

⚠ **Needs change:**
- `Header.html` uses `localStorage` for login state — must be replaced with `$_SESSION` check
- All nav links point to `.html` pages

---

### `includes/footer.php`

**Status: NOT STARTED** | Estimated work: **Small**

✅ **Done:**
- `src/components/Footer.html` exists with correct content and is clean HTML

❌ **Missing:**
- `includes/footer.php` does not exist — must be created from `Footer.html`
- Footer links point to `.html` pages (`About.html`, `Contact.html`)

---

### `includes/session_check.php`

**Status: NOT STARTED** | Estimated work: **Small (< 5 lines)**

✅ **Done:** Nothing

❌ **Missing:**
- File does not exist
- No `$_SESSION['admin_logged_in']` check
- No redirect to `login.php` if not set

---

## Assets & JS Audit

| Item | Status | Notes |
|------|--------|-------|
| `assets/uploads/` folder | ❌ MISSING | Must be created manually. No uploaded images exist. |
| `js/validation.js` | ❌ MISSING | No `js/` folder exists at all. |
| `js/cart.js` | ❌ MISSING | No `js/` folder exists at all. |
| `assets/Style.css` | ✅ EXISTS at `src/assets/Style.css` | Path will change in M3 flat structure — all page `<link>` tags must be updated. |

---

## Database Audit

### `src/data/database.sql` — Critical Schema Mismatches

The actual DB column names differ from what the M3 plan assumes. All PHP code must use the **actual** column names below:

| M3 Plan Expects | Actual DB Column | Status |
|-----------------|-----------------|--------|
| `products.id` | `products.product_id` | ⚠ Mismatch — use `product_id` in all PHP |
| `products.name` | `products.product_name` | ⚠ Mismatch — use `product_name` in all PHP |
| `users` table | `customers` table | ❌ Wrong table name — `login.php` must query `customers` |
| `users.id` | `customers.customer_id` | ⚠ Mismatch |
| `users.name` | `customers.customer_name` | ⚠ Mismatch |
| `users.email` | `customers.customer_email` | ⚠ Mismatch |
| `users.password` | `customers.Password` | ⚠ Mismatch — capital P will break case-sensitive queries |
| `orders.user_id` | `orders.customer_id` | ⚠ Mismatch |
| `orders.total` | `orders.total_price` | ⚠ Mismatch |
| `orders.status` | `orders.order_status` | ⚠ Mismatch |
| `orders.created_at` | `orders.order_date` | ⚠ Mismatch |
| `order_items.price` | `order_items.unit_price` | ⚠ Mismatch |
| `admins` table | `admin` table (singular) | ⚠ Minor mismatch — must be consistent in all PHP |

### Other Schema Issues

- ❌ **Admin passwords stored as plain text** — `'12345'`, `'1111'` etc. are in the SQL dump. Must be replaced with `password_hash()` bcrypt hashes before M3 submission
- ❌ **No `messages` / `contact_us` table** — M3 contact form has nowhere to write
- ❌ **No sample customers seeded** — `customers` table has no rows, meaning end-to-end testing of the checkout/order flow will fail unless a test customer is manually inserted or registration is built first
- ❌ **`\r\n` embedded in product names and image filenames** — e.g. `'Red Roses Bouquet\r\n'` and `'Red Roses Bouquet.jpg\r\n'` will produce broken `<img src>` paths across every page. Must be cleaned with SQL `UPDATE` or wrapped with `trim()` in every PHP output
- ✅ `products` table exists with 16 seeded rows (exceeds the 5-product minimum)
- ✅ `orders` table exists with correct foreign key structure
- ✅ `order_items` table exists with `unit_price` and `item_total`
- ✅ `admin` table exists (passwords need re-hashing)
- ✅ `AUTO_INCREMENT` configured on all tables

### `Queries.php` — Do Not Port As-Is

Every function in `Queries.php` uses raw string interpolation and is vulnerable to SQL injection:

```php
// ALL of these are injectable — do not copy to M3
getProductById($conn, $id)        → WHERE product_id = $id
getProductsByCategory($conn, $cat) → WHERE category = '$category'
addProduct() / updateProduct()    → all values injected directly
```

`Queries.php` will be **deleted** in M3 (query logic moves inline into each page). However, its function signatures are a useful reference for what SQL queries are needed — rewrite each one with prepared statements when embedding into individual pages.

---

## Final Notes

### Required page header order — establish this pattern once and use it everywhere

Every PHP page must follow this exact order to avoid `session already started` / `headers already sent` errors:

```php
<?php require_once 'includes/db_connect.php'; ?>   // first line, before any HTML
<?php include 'includes/navbar.php'; ?>             // calls session_start() inside
```

If `db_connect.php` is included after any `echo` or HTML output, PHP will throw a `headers-already-sent` warning.

### The two graded M2 missing features are still 100% absent

- **Help ? button on `product_details.php`** — zero implementation, not even a comment placeholder. Must be built from scratch: `<button id="help-btn">Help ?</button>` + hidden `<div id="help-div">` with content + JS toggle.
- **Admin product search** — the input looks done but has no `<form>` tag, no `method`, no `action`, and no PHP query. It is a UI decoration. Must be rewired with a `<form method="GET">` and `WHERE name LIKE '%keyword%'`.

### The `Checkout.html` / `cart.php` / `checkout.php` split

This is the most confusing part of the migration. Currently `Checkout.html` **is** the cart (shows items in a table). In M3 this becomes `cart.php`. A separate `checkout.php` with a customer info form (name, email, phone, address) does **not exist anywhere** in the codebase and must be built entirely from scratch.

### No sample customers in DB

The `customers` table has no rows. End-to-end testing of the checkout → order flow (which requires a `customer_id` foreign key) will fail unless a test customer row is manually inserted via phpMyAdmin, or customer registration (`login.php` sign-up flow) is implemented and tested first.

---

*Fix the 7 blockers first. Then follow the build order top to bottom. Do not skip foundations.*
