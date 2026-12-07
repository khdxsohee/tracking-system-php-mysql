# 📦 Tracking System (PHP + MySQL)

A simple, lightweight, and fully functional **order tracking system** built with **pure PHP and MySQL** - no frameworks, no dependencies, no composer. Just drop it on any PHP host (XAMPP, cPanel, shared hosting) and it works.

Customers can check their order status using a tracking number. Admins can add orders, update statuses, edit details, and manage everything from a clean dashboard.

---

## ✨ Features

### 👤 Customer Side (Public)
- 🔍 Track order by **tracking number** - no login required
- 📊 Visual **progress bar** (Pending → Processing → Shipped → Out for Delivery → Delivered)
- 📦 Full order details - customer name, phone, product, quantity, price, courier, address
- ❌ Cancelled orders shown clearly with a red badge
- 📱 Fully responsive - works on mobile, tablet, and desktop
- ⚡ AJAX-based search - no page reload

### 🔐 Admin Side (Secured)
- 🔑 Login system with hashed passwords (`password_hash` / `password_verify`)
- ➕ Add new orders with auto-generated tracking numbers
- 📋 View all orders in a clean, searchable table
- 🔄 Update order status instantly via dropdown
- ✏️ Edit any order's full details
- 🗑️ Delete orders with confirmation
- 🔎 Search by tracking number, customer name, or phone
- 🚪 Secure logout

### 🛠️ Technical
- Pure PHP (no framework) - runs anywhere
- MySQL with PDO prepared statements (SQL injection safe)
- Session-based admin authentication
- XSS-safe output using `htmlspecialchars()`
- Zero external dependencies - no Composer, no npm
- Single `.sql` file for instant setup

---

## 🖼️ Screenshots

<img width="1366" height="768" alt="image" src="https://github.com/user-attachments/assets/2589234f-25be-4163-89f1-5a7b10de8087" />
<img width="1366" height="638" alt="image" src="https://github.com/user-attachments/assets/4b6721d6-5e39-4a69-b60f-9f11cc9418f8" />
<img width="1366" height="638" alt="image" src="https://github.com/user-attachments/assets/30b37149-587d-41a9-b7b4-827e4861cb2c" />
<img width="1366" height="635" alt="image" src="https://github.com/user-attachments/assets/3efa37cb-aaea-4fae-9296-603742aae038" />

---

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 7.4+ (works on 8.x too) |
| Database | MySQL 5.7+ / MariaDB |
| Frontend | Plain HTML, CSS, Vanilla JavaScript |
| Auth | PHP Sessions + `password_hash()` |
| DB Access | PDO with prepared statements |

**No frameworks. No libraries. No build step.**

---

## 📁 Folder Structure

```
tracking-system-php-mysql/
├── config.php              # DB connection + session config
├── db.sql                  # Database schema + default admin
├── index.php               # Customer tracking page
├── track.php               # AJAX endpoint for tracking lookup
├── makehash.php            # (TEMP) password hash generator - delete after use
├── README.md
└── admin/
    ├── auth.php            # Session guard - include in every admin file
    ├── login.php           # Admin login page
    ├── logout.php          # Destroy session
    ├── index.php           # Add new order
    ├── orders.php          # List all orders + update status
    ├── edit.php            # Edit existing order
    └── delete.php          # Delete order
```

---

## 🚀 Installation

### Requirements
- PHP **7.4 or higher**
- MySQL **5.7+** or MariaDB
- Apache / Nginx (or XAMPP for local testing)
- `pdo_mysql` extension enabled (default in XAMPP & most hosts)

---

### Option A: Local Setup with XAMPP

#### 1. Clone or download

```bash
git clone https://github.com/khdxsohee/tracking-system-php-mysql.git
```

Move the folder to your XAMPP `htdocs`:

| OS | Path |
|---|---|
| Windows | `C:\xampp\htdocs\tracking-system-php-mysql\` |
| macOS | `/Applications/XAMPP/htdocs/tracking-system-php-mysql/` |
| Linux | `/opt/lampp/htdocs/tracking-system-php-mysql/` |

#### 2. Start XAMPP services

Open **XAMPP Control Panel** → Start **Apache** and **MySQL**.

#### 3. Create database

1. Open `http://localhost/phpmyadmin`
2. Click **New** → Database name: **`tracking_db`** → Collation: `utf8mb4_general_ci` → **Create**
3. Select `tracking_db` → **Import** tab → Choose **`db.sql`** → **Go**

> ⚠️ If you get an error, open `db.sql` and remove the first two lines (`CREATE DATABASE` and `USE`) before importing.

#### 4. Generate a real password hash

Open `makehash.php` in the browser:

```
http://localhost/tracking-system-php-mysql/makehash.php
```

Copy the hash it outputs, then:

1. Open **phpMyAdmin** → `tracking_db` → **`admins`** table → **Edit** the `admin` row
2. Paste the hash into the `password` column → **Save**
3. **Delete `makehash.php`** from the server (security)

#### 5. Confirm DB config

Open `config.php` and make sure:

```php
$DB_HOST = 'localhost';
$DB_NAME = 'tracking_db';
$DB_USER = 'root';      // XAMPP default
$DB_PASS = '';          // XAMPP default = empty
```

#### 6. Open the app

| Page | URL |
|---|---|
| Customer tracking | `http://localhost/tracking-system-php-mysql/` |
| Admin login | `http://localhost/tracking-system-php-mysql/admin/login.php` |

**Default admin credentials:**

| Username | Password |
|---|---|
| `admin` | `admin123` |

> 🔒 **Change this password immediately after first login** (see *Changing Admin Password* below).

---

### Option B: Deploy to cPanel / Shared Hosting

1. Upload the whole `tracking-system-php-mysql` folder to `public_html` (via File Manager or FTP).
2. In cPanel → **MySQL Databases** → create a database and a user with full privileges.
3. In cPanel → **phpMyAdmin** → select your DB → **Import** → upload `db.sql`.
4. Edit `config.php` and enter the cPanel DB credentials:

   ```php
   $DB_HOST = 'localhost';
   $DB_NAME = 'cpaneluser_tracking';
   $DB_USER = 'cpaneluser_trackinguser';
   $DB_PASS = 'your_strong_password';
   ```
5. Generate the real password hash (Step 4 above) and update the `admins` table.
6. Delete `makehash.php`.
7. Enable HTTPS in cPanel (Let's Encrypt / AutoSSL).

Done ✅

---

## 🎯 Usage

### For Customers

1. Visit the homepage (e.g. `https://yoursite.com/`)
2. Enter the tracking number you received (e.g. `TRK123456`)
3. Click **Track** - full status and order details appear instantly

### For Admins

#### Add a new order
1. Log in at `/admin/login.php`
2. Fill in the form - click **Auto Generate** if you want a tracking number
3. Submit - the order is saved and immediately trackable

#### Update order status
- Go to `/admin/orders.php`
- Use the **Status dropdown** in any row - the page saves and refreshes automatically
- The customer's tracking page updates in real-time on next refresh

#### Search orders
- Use the search box on `/admin/orders.php` - searches by **tracking number**, **customer name**, or **phone**

#### Edit / delete
- **Edit** opens a full edit form
- **Delete** asks for confirmation, then removes the order

---

## 🔄 Order Status Flow

The system uses six states:

| Status | Meaning |
|---|---|
| `Pending` | Order received, not yet processed |
| `Processing` | Being prepared / packed |
| `Shipped` | Handed to courier |
| `Out for Delivery` | Courier is delivering today |
| `Delivered` | Successfully delivered |
| `Cancelled` | Order cancelled (progress bar hidden) |

---

## 🔐 Security Notes

This project includes several important security practices - read them before going live:

### ✅ Already included
- **PDO prepared statements** - all queries are parameterized (SQL injection safe)
- **Password hashing** - `password_hash()` with bcrypt; `password_verify()` on login
- **Session-based auth** - every admin file includes `auth.php` guard
- **XSS protection** - all output goes through `htmlspecialchars()`
- **Sensitive fields hidden** - customer tracking endpoint strips `id`, `email`, `notes`

### ⚠️ Before going to production
1. **Change the default password** from `admin123`
2. **Delete `makehash.php`** after generating your hash
3. **Use a strong DB password** - not empty
4. **Enable HTTPS** - Let's Encrypt is free
5. **Set `display_errors = Off`** in `php.ini` (or add at top of `config.php`):
   ```php
   ini_set('display_errors', 0);
   ```
6. **Add rate limiting** to `/admin/login.php` using cPanel's `.htaccess` (basic auth or IP limit) or a simple login attempt counter
7. **Backup your database** regularly via cPanel

### 🔑 Changing the Admin Password

1. Open `makehash.php` (recreate it if deleted):
   ```php
   <?php
   echo password_hash('YOUR_NEW_PASSWORD', PASSWORD_DEFAULT);
   ```
2. Copy the output
3. In phpMyAdmin → `admins` table → edit `password` column → paste → save
4. Delete `makehash.php` again

---

## 🧪 Testing Checklist

After setup, verify each of these:

- [ ] Customer page loads at `/`
- [ ] Admin login works with `admin` / `admin123`
- [ ] Add a new order → success message appears
- [ ] Same tracking number → duplicate error appears (unique constraint)
- [ ] Customer page finds the new order by tracking number
- [ ] Change status → progress bar moves forward
- [ ] Search works by tracking / name / phone
- [ ] Edit an order → changes saved
- [ ] Delete an order → removed from list and no longer trackable
- [ ] Cancelled status hides progress bar
- [ ] Logout redirects to login page
- [ ] Accessing `/admin/index.php` without login redirects to login

---

## 🛠️ Troubleshooting

| Error | Cause | Fix |
|---|---|---|
| `DB Connection failed` | MySQL down or wrong credentials | Check `config.php`; ensure MySQL running |
| `Object not found` / 404 | File in wrong folder | Confirm path `htdocs/tracking-system-php-mysql/` |
| Login says "Galat username ya password" | Hash not updated | Redo Step 4 (generate + update hash) |
| `Port 80 already in use` | Skype/another app using port 80 | Stop the app or change Apache port to 8080 |
| Tracking says "not found" | Order not in DB or typo | Verify in phpMyAdmin `orders` table |
| Blank white page | PHP error suppressed | Add `ini_set('display_errors', 1);` at top of `config.php` temporarily |
| Progress bar not updating | Browser cache | Hard refresh (`Ctrl+Shift+R`) |

---

## 🗺️ Roadmap / Planned Features

These are **not** included yet but are easy to add:

- [ ] **Order status history timeline** - timestamped log of every status change
- [ ] **WhatsApp / SMS notifications** - Twilio or WhatsApp Cloud API on status change
- [ ] **Email notifications** - PHPMailer or Resend
- [ ] **PDF invoice download** - TCPDF or FPDF
- [ ] **Bulk CSV import** of orders
- [ ] **Multiple items per order** - introduce `order_items` table
- [ ] **Customer accounts** - login to view full order history
- [ ] **Payment integration** - Stripe, JazzCash, Easypaisa
- [ ] **Admin dashboard stats** - pending / shipped / delivered counts
- [ ] **Dark mode** UI toggle

Contributions are welcome - open an issue or submit a PR.

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/my-feature`
3. Commit your changes: `git commit -m "Add my feature"`
4. Push: `git push origin feature/my-feature`
5. Open a Pull Request

Please keep code style consistent - plain PHP, no external dependencies, sanitize all inputs, escape all outputs.

---

## 📄 License

This project is released under the **MIT License** - free for personal and commercial use.

```
MIT License

Copyright (c) 2024 khdxsohee

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 👤 Author

**khdxsohee**

- GitHub: [@khdxsohee](https://github.com/khdxsohee)
- Repository: [tracking-system-php-mysql](https://github.com/khdxsohee/tracking-system-php-mysql)

---

## ⭐ Support

Agar ye project aapke kaam aaya, please **star the repo** ⭐ - it helps a lot!

Bug report ya feature request ke liye [Issues](https://github.com/khdxsohee/tracking-system-php-mysql/issues) kholo.

---

<div align="center">

**Built with ❤️ using plain PHP + MySQL**

No frameworks. No bloat. Just working code.

</div>
