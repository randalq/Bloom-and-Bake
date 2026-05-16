# Bloom & Bake — Milestone 3 Plan

**Project:** Bloom & Bake — Online Bakery & Flowers Store
**Stack:** XAMPP · PHP 8 · MySQL · HTML/CSS · JavaScript
**Milestone:** M3 — Dynamic full-stack conversion
**Goal:** Convert all static HTML pages to PHP, connect to MySQL via XAMPP, implement sessions, cookies, file uploads, and complete admin + user flows.

---

## What Was Missing in M2

Two features were identified as missing from Milestone 2 and must be completed in M3:

### 1 — Admin Search (in Admin Products page)

The admin had no way to search through products. We will implement this in M3 using one of two approaches:

| Option A | Option B (Recommended) |
|----------|------------------------|
| PHP queries the database using a LIKE keyword. The search form submits to the same page, PHP checks if a search term was sent, then adds `WHERE name LIKE '%keyword%'` to the SELECT query and prints filtered results in the same table. | JS live filter — loops through existing table rows and hides any row that does not contain the typed text. No page reload, no DB query. Faster UX but only works on already-loaded rows. |

### 2 — Help Window on the Product Details Page

No help or guidance was available to the user on the product details page. We will add a Help button in M3 using one of two approaches:

| Option A | Option B (Recommended) |
|----------|------------------------|
| `window.open()` popup — a small browser window that opens when the user clicks Help or ⓘ. Contains helpful text about how to use the page. | Hidden div that appears/disappears — a `<div>` already in the HTML set to `display:none`. The Help button triggers a JS function that toggles it to `display:block`. No new page needed, cleaner UX. |

---

## M3 Page Map — 15 Pages

We reduce to exactly 15 pages by merging and removing duplicates. The admin promotions section is folded into `admin.php`. The separate customers page is removed because customer data already appears in the orders table.

| # | Page | PHP File | Status |
|---|------|----------|--------|
| 1 | Home | `index.php` | Needs modification |
| 2 | Category / Shop | `category.php` | Needs modification |
| 3 | Product Details | `product_details.php` | Needs modification |
| 4 | Shopping Cart | `cart.php` | Needs modification |
| 5 | Checkout | `checkout.php` | Needs modification |
| 6 | Order Confirm | `order_confirm.php` | **New page** |
| 7 | Login / Signup | `login.php` | Needs modification |
| 8 | Account | `account.php` | Needs modification |
| 9 | Wishlist | `wishlist.php` | Needs modification |
| 10 | About | `about.php` | Almost ready |
| 11 | Contact | `contact.php` | Needs modification |
| 12 | Terms | `terms.php` | Almost ready |
| 13 | Admin Dashboard | `admin.php` | Merge + modify |
| 14 | Admin Products | `admin_products.php` | Needs modification |
| 15 | Admin Orders | `admin_orders.php` | Needs modification |

**Consolidation notes:**
- `AdminDashboard.html` → `admin.php` — merge promotions section into this page
- `Users.html` / admin_customers → removed — customer name & email already appear in the orders table
- `Orders.html` → `admin_orders.php` — existing page, needs PHP conversion

---

## M3 Project Structure

```
bloom-bake/
├── includes/
│   ├── db_connect.php       ← replaces DbConnection.php + Queries.php
│   ├── navbar.php           ← replaces Header.html component
│   ├── footer.php           ← replaces Footer.html component
│   └── session_check.php   ← NEW: protects admin + account pages
├── assets/
│   ├── icons/
│   ├── images/
│   ├── uploads/             ← product images uploaded by admin
│   └── Style.css            ← keep existing stylesheet
├── js/
│   ├── validation.js
│   └── cart.js
├── index.php
├── category.php
├── product_details.php
├── cart.php
├── checkout.php
├── order_confirm.php
├── login.php
├── account.php
├── wishlist.php
├── about.php
├── contact.php
├── terms.php
├── admin.php
├── admin_products.php
└── admin_orders.php
```

### Existing Actions → New Destinations

The current `src/actions/` folder contains standalone PHP handlers. In M3 these are absorbed directly into the pages that use them — no separate action files.

| Current File (`src/actions/`) | M3 Destination |
|-------------------------------|----------------|
| `AddToCart.php` | Logic moves into `product_details.php` (POST handler) |
| `ClearCart.php` | Logic moves into `cart.php` |
| `RemoveItem.php` | Logic moves into `cart.php` |
| `UpdateCart.php` | Logic moves into `cart.php` |

### Shared Includes Rule

> ⚠ **CRITICAL:** `session_start()` must be called ONCE. Put it at the top of `navbar.php`. Never call it again on individual pages or PHP will throw an error.

- **`db_connect.php`** — must be included at the very top of every page that queries the DB, before any HTML output
- **`navbar.php`** — already calls `session_start()`; reads `$_SESSION['cart']` to display item count
- **`session_check.php`** — included at top of `admin.php`, `admin_products.php`, `admin_orders.php`, and `account.php`

---

## Final Rubric Checklist

### Cart
- [ ] Displays products from the database as images
- [ ] Displays product details (price, quantity, description) from DB
- [ ] Allows quantity adjustment on the product page
- [ ] Add to Cart button checks available stock quantity
- [ ] Cart icon reflects the number of products (session count in navbar)
- [ ] Checkout page displays all products in the cart
- [ ] Calculates the total for each product in the cart
- [ ] Deletes a single product from the cart
- [ ] Edits the quantity of a product in the cart
- [ ] Empty Cart button works
- [ ] Buy button: empties cart + updates inventory in DB

### Admin
- [ ] Admin logs in from the database
- [ ] Error message if login information is incorrect
- [ ] Admin pages cannot be accessed without login (`session_check.php`)
- [ ] Admin adds a new product (name, price, image, quantity)
- [ ] Uploads product image (File Upload)
- [ ] New product appears in the customer store
- [ ] Admin searches for a product ← **WAS MISSING IN M2**
- [ ] Admin edits a product and its image (uploads new image)
- [ ] Admin deletes a product and it disappears from the store

### Cookie + JS + Style
- [ ] Cookie saves previous purchases (set in `order_confirm.php`, read in `account.php`)
- [ ] JS Form Validation at Checkout (all fields)
- [ ] Help Window displays help messages on the product details page ← **WAS MISSING IN M2**
- [ ] Professional and consistent style across all pages

### Integration
- [ ] Website functions as a fully integrated real-world store
- [ ] User flow works end-to-end: Browse → Cart → Checkout → Confirm
- [ ] Admin flow works end-to-end: Login → Add/Edit/Delete/Search Products → View Orders

---

## Page-by-Page Conversion Guide

---

### 1. Home — `index.php`
`[DB + PHP]` `[Session]`

*Stack: PHP reads DB for products + category counts. Navbar reads session cart.*

**What must become dynamic:**
- Featured products section: PHP queries the DB for 4 products (cakes & flowers) and prints them in a loop
- Category counts: PHP counts products per category from the DB and prints the real numbers
- Navbar cart icon: PHP reads `$_SESSION['cart']` and shows how many items are in it

**Key things:**
- ⚠ **CRITICAL:** include `db_connect.php` at the very top before any HTML — otherwise all DB queries will fail
- Product images are stored as filenames in the DB (e.g. `rose-bouquet.jpg`) — the PHP loop builds the full path as `uploads/rose-bouquet.jpg` when printing the `img` tag
- `navbar.php` already calls `session_start()` — never call it twice or PHP will throw a headers-already-sent error
- If the products table is empty, the page shows nothing. Always insert sample products in XAMPP before testing

---

### 2. Category / Shop — `category.php`
`[DB + PHP]`

*Stack: PHP loop replaces all hardcoded product cards. Category filter uses GET parameter.*

**What must become dynamic:**
- Replace all hardcoded product cards with a PHP loop that fetches from the `products` table
- Category filter: real HTML form — when the user selects "Cakes" or "Flowers", the page reloads and PHP queries `WHERE category = 'cakes'`
- Each product card links to `product_details.php?id=X` using the product's real DB id

**Key things:**
- The link on each card must pass the product ID in the URL — this is how `product_details.php` knows which product to show
- If no category filter is selected, show all products. PHP checks if the filter variable exists before adding it to the query
- Product images come from `uploads/` — write the path as: `uploads/` + whatever filename is stored in the DB
- ⚠ **CRITICAL:** If the products table is empty the page will show nothing. Always insert at least 5 sample products before testing

---

### 3. Product Details — `product_details.php`
`[DB + PHP]` `[Session]` `[JS]`

*Stack: PHP reads `?id` from URL. JS handles quantity +/−. Session stores cart. Help window via JS.*

**What must become dynamic:**
- PHP reads the id from the URL (`?id=3`), queries the DB for that specific product, prints its real name, price, description, and stock
- The +/− buttons use JavaScript to update the quantity number shown on screen
- Add to Cart submits a form to PHP which stores the `product_id` and chosen quantity into the Session
- A "Help ?" button added near the quantity selector — JS shows/hides a help panel (this was missing in M2)

**Key things:**
- ⚠ **CRITICAL:** must check that the product id in the URL actually exists in the DB. If someone types a random id, show "Product not found" — do not crash
- Stock check: when Add to Cart is clicked, PHP must compare chosen quantity against the product's stock in DB. If stock is 2 and user wants 5, reject with a clear message
- The Help window: a hidden div already in the HTML (`display:none`). The "Help ?" button triggers a JS function that toggles it to `display:block` — no new page needed
- Help content should explain: how to use the quantity selector, what Add to Wishlist does, delivery/pickup information
- This page receives cart actions previously in `src/actions/AddToCart.php` — that logic now lives inline in this page

---

### 4. Shopping Cart — `cart.php`
`[Session]` `[DB + PHP]`

*Stack: PHP reads session cart, queries DB for fresh prices/names/images per item.*

**What must become dynamic:**
- PHP reads `$_SESSION['cart']` (filled in `product_details.php`) and loops through each item to display it
- For each item in the Session, PHP queries the DB for the current name, price, and image
- Subtotal per item = price × quantity (PHP calculates this)
- Grand total = sum of all subtotals (PHP adds them up)
- Remove button submits a form — PHP removes that item from the Session and reloads the page
- Update quantity: PHP updates the quantity for that item in the Session
- Empty Cart button: PHP unsets the entire cart array from the Session

**Key things:**
- The Session cart is an array — each entry has `product_id` and `quantity`. PHP uses those ids to look up names and prices from DB fresh every time
- ⚠ **CRITICAL:** If the cart is empty, show a friendly "Your cart is empty" message with a link to the shop — do not show a broken empty table
- The cart count in the navbar shows the real number — PHP counts items in the Session cart array
- `ClearCart.php`, `RemoveItem.php`, and `UpdateCart.php` logic all move into this file

---

### 5. Checkout — `checkout.php`
`[Session]` `[DB + PHP]` `[JS]`

*Stack: JS validates all fields. PHP saves order to DB, updates stock, clears cart.*

**What must become dynamic:**
- Right side order summary reads from the Session cart and shows real products with real totals
- JavaScript validates all fields before allowing submit (name not empty, valid email format, phone digits only)
- On submit: PHP saves the order to the `orders` table and order items to `order_items` table
- PHP then updates the stock quantity in the `products` table (subtracts what was bought)
- After saving, PHP clears `$_SESSION['cart']` and redirects to `order_confirm.php`

**Key things:**
- ⚠ **CRITICAL:** JS validation runs first (client-side) but PHP must also check that the cart is not empty before saving to DB — never trust the browser alone
- ⚠ **CRITICAL:** The order total is calculated by PHP reading the Session — do NOT let the browser send the total as a hidden field because users can manipulate that
- After a successful order, PHP must clear `$_SESSION['cart']` completely — otherwise the user's next cart visit shows old items
- A JS validation error div should explain what the user did wrong per field

---

### 6. Order Confirm — `order_confirm.php` *(New Page)*
`[New Page]` `[Cookie]` `[DB]`

*Stack: New page. PHP shows order summary. JS sets a cookie for `account.php` to read later.*

**What must become dynamic:**
- Show a success message: "Your order has been placed!" with the real order number
- Display a summary of what was just ordered (read from DB using the order id)
- Write a Cookie: JS saves the order id in the browser — this is what the Past Purchases section in `account.php` reads later
- Provide a "Continue Shopping" button back to `category.php`

**Key things:**
- The order id must be passed from `checkout.php` to this page — either through the URL (`?order_id=42`) or stored temporarily in the Session
- The Cookie: JavaScript sets it as `last_order=42` with an expiry of 30 days. Even if the user logs out and back in, `account.php` can still read it
- ⚠ **CRITICAL:** If the user manually types this page's URL without placing an order, show a redirect to the home page — do not show an empty confirmation

---

### 7. Login / Signup — `login.php`
`[DB + PHP]` `[Session]` `[JS]`

*Stack: PHP checks credentials against DB. Passwords hashed. Session stores user on login.*

**What must become dynamic:**
- Sign In: PHP takes the email and password, queries the users table, checks if the email exists and password matches using `password_verify()`
- If login is correct: PHP starts a Session, stores the user's id and name, then redirects to `account.php`
- If login fails: PHP sets an error message and shows it on the same page — "Invalid email or password"
- Sign Up: PHP takes name, email, password — hashes the password — and inserts a new row into the users table
- JS validates the form before submit (email format, password length, name not empty)

**Key things:**
- ⚠ **CRITICAL:** NEVER store passwords as plain text in the DB — always use PHP's `password_hash()` when saving, and `password_verify()` when checking
- Sign Up must check if the email already exists before inserting — if it does, show "This email is already registered"
- After successful Sign In, the Session must store at minimum: `user_id` and `user_name` — these are used on `account.php` and `wishlist.php`
- The CSS tab switching trick for Sign In / Sign Up tabs can stay exactly as it is — only the form action changes

---

### 8. Account — `account.php`
`[Session]` `[Cookie]` `[DB]`

*Stack: Protected page. PHP reads session for user name. JS reads cookie for last order.*

**What must become dynamic:**
- PHP reads the Session to get the logged-in user's name and shows it in the welcome heading
- PHP queries the orders table filtered by this user's id to show real past orders
- Past Purchases section: JavaScript reads the Cookie (`last_order=42`) and displays the last order id
- If no user is logged in (no Session), redirect immediately to `login.php`

**Key things:**
- ⚠ **CRITICAL:** This page MUST be protected — if someone accesses `account.php` without logging in, PHP redirects them to `login.php` at the very first line
- The Cookie read is done by JavaScript — it scans `document.cookie` for the `last_order` key and displays that number. No DB query needed for the cookie part
- If no Cookie is found (first-time buyer or cookie expired), show "No recent purchases found" gracefully

---

### 9. Wishlist — `wishlist.php`
`[Session]` `[DB]`

*Stack: Session-based wishlist. PHP reads session array and queries DB for product details.*

**What must become dynamic:**
- When user clicks "Add to Wishlist" on `product_details.php`, PHP adds that product id to `$_SESSION['wishlist']`
- `wishlist.php` reads the Session array and queries the DB for each product's details to display them
- Remove button: PHP removes that product id from the Session wishlist array

**Key things:**
- Session-based wishlist is perfectly acceptable at this academic level — simpler and gets the job done
- If the user is not logged in, the wishlist still works via Session — items are lost when the browser closes. That is acceptable for M3
- ⚠ **CRITICAL:** Show an empty wishlist message gracefully if no products have been added — do not show a broken empty layout

---

### 10. Contact — `contact.php`
`[PHP]` `[JS]`

*Stack: PHP receives form data. JS validates fields before submit.*

**What must become dynamic:**
- The form: PHP receives the submitted data and saves it to a DB table or shows a "Thank you for reaching out!" message
- JS validates all form fields before submit (name not empty, valid email format, message not empty)

**Key things:**
- A simple insert into a `messages` or `contact_us` table is enough — no need for actual email sending
- Show a success message on the same page after submit using PHP — do not redirect to a new page

---

### 11. Admin Dashboard — `admin.php`
`[DB + PHP]` `[Session]`

*Stack: Session-protected admin hub. PHP shows live stats. Promotions merged into this page.*

**What must become dynamic:**
- Very first line: PHP checks if the admin Session exists — if not, redirect to login page immediately
- Stats: PHP counts rows in the `products` table (total products) and `orders` table (total orders) and displays them
- Logout button: PHP destroys the Session completely, then redirects to `login.php`
- Promotions section from `AdminDashboard.html` is merged here — saves one page from the count

**Key things:**
- ⚠ **CRITICAL:** The Session check must be the very first thing — before any HTML is printed. If you print HTML first then redirect, admin content may flash to unauthorized users
- The Admin Session uses a different key: `$_SESSION['admin_logged_in']` — this must not conflict with the user session key
- Admin login is checked against the DB — create an `admins` table or a role column in the users table

---

### 12. Admin Products — `admin_products.php`
`[DB + PHP]` `[Session]` `[File Upload]`

*Stack: Full CRUD on products. Search was missing in M2 — must be clearly visible and working.*

**What must become dynamic:**
- Products table: PHP queries all products from DB and prints a real row for each one
- **Search (was missing in M2):** a text input at the top — PHP queries `WHERE name LIKE '%keyword%'` and shows only matching products
- Add Product: a form on the same page that PHP processes — inserts new row into `products` table and uploads image file to `assets/uploads/`
- Edit: clicking Edit loads that product's data into the form fields — PHP runs `UPDATE` on the DB row when saved
- Delete: clicking Delete — PHP runs `DELETE WHERE id = that product's id`, then the table refreshes

**Key things:**
- ⚠ **CRITICAL:** Image upload — the Add/Edit form MUST use `enctype="multipart/form-data"` — without this attribute PHP will never receive the uploaded file
- ⚠ **CRITICAL:** When editing a product, if no new image is uploaded, keep the old image — do not overwrite the image field with an empty value
- After Delete, the product disappears from `category.php` for customers too — both pages read from the same DB table
- Search must be clearly visible and tested: type part of a product name — only matching rows should appear. This was the item specifically called out as missing from M2
- Simplest search flow: search box + button at top → form submits to same page → PHP checks if search term exists → adds `LIKE` condition → prints filtered results in same table

---

### 13. Admin Orders — `admin_orders.php`
`[DB + PHP]` `[Session]`

*Stack: PHP reads orders table. Admin can update order status. Session protected.*

**What must become dynamic:**
- PHP queries the orders table and prints each real order as a table row
- Each row shows: order id, customer name, email, total, date, status
- Admin can update order status — a form submits the new status and PHP runs `UPDATE` on that order row

**Key things:**
- ⚠ **CRITICAL:** The orders only exist if `checkout.php` correctly wrote them to the DB — test the full flow: Add to Cart → Checkout → Confirm → then check this page
- Session check is mandatory here too — same as `admin.php`. Use `session_check.php` include at the very top
- Customer name and email already appear in the orders table — no separate customers page is needed

---

## Key Reminders for the Whole Team

**`session_start()` — call it ONCE**
Put `session_start()` at the top of `navbar.php`. Every page includes `navbar.php` so the session is always started. Never call it again on individual pages.

**Never store plain-text passwords**
Always use PHP's `password_hash()` when saving a new password to the DB, and `password_verify()` when checking a login. Plain-text passwords in the DB is an automatic deduction.

**Image uploads need enctype**
Any form that uploads a file MUST have `enctype="multipart/form-data"` on the `<form>` tag. Without it, PHP receives nothing and the upload silently fails.

**Admin session ≠ User session**
Use `$_SESSION['admin_logged_in']` for the admin and `$_SESSION['user_id']` for the customer. They must not share the same key or one will accidentally grant the other's permissions.

**Test with XAMPP running**
All pages must be tested through `http://localhost/bloom-bake/` — not by opening the `.php` files directly. Direct file opening skips PHP and breaks everything.

**Insert sample data first**
Before testing any page, use phpMyAdmin to insert at least 5 products with images. The shop pages will show nothing until data is in the DB.

**`uploads/` folder must exist**
The `assets/uploads/` folder must be created manually before testing image uploads. PHP cannot create it automatically. Also check that XAMPP has write permission on it.

**Test the full order flow**
Add to Cart → Checkout → Order Confirm → then open `admin_orders.php`. If the order does not appear in admin, `checkout.php` is not writing to the DB correctly.

**`db_connect.php` before HTML**
Include `db_connect.php` as the very first line of any page that queries the DB, before any HTML or echo statements. Outputting HTML before the DB connection causes headers-already-sent errors.

**Cookie is client-side JS**
The `last_order` cookie is written by JavaScript in `order_confirm.php` and read by JavaScript in `account.php`. PHP cannot read this cookie unless you also access it via `$_COOKIE` — for M3 JS reading it is enough.

---

*Good luck team — follow this guide page by page and the M3 submission will be solid. When in doubt, test the full flow from the browser, not just the individual page.*
