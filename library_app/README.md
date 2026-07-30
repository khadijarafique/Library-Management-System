# 📚 LibraFlow – Library Management System
> PHP + MySQL · Dark Luxury UI · Fully Responsive

---

## 🗂️ Project Structure

```
library_app/
├── index.php                  ← Root redirect
├── database.sql               ← Full schema + sample data
├── config/
│   └── database.php           ← DB credentials
├── includes/
│   ├── header.php             ← Sidebar + topbar
│   └── footer.php
├── pages/
│   ├── dashboard.php          ← Stats + recent activity
│   ├── books.php              ← Books CRUD
│   ├── authors.php            ← Authors CRUD
│   ├── categories.php         ← Categories CRUD
│   ├── publishers.php         ← Publishers CRUD
│   ├── members.php            ← Members CRUD
│   ├── issues.php             ← Book Issues CRUD
│   ├── requests.php           ← Book Requests CRUD
│   ├── fines.php              ← Fines Due CRUD
│   ├── payments.php           ← Fine Payments CRUD
│   ├── staff.php              ← Library Staff CRUD
│   └── locations.php          ← Shelf Locations CRUD
└── assets/
    ├── css/style.css          ← Dark luxury theme
    └── js/app.js              ← Modal + search logic
```

---

## ⚙️ Prerequisites

| Tool    | Required Version |
|---------|-----------------|
| PHP     | 8.0+            |
| MySQL   | 5.7+ / MariaDB 10+ |
| Apache / Nginx OR PHP built-in server | Any |

---

## 🚀 Setup & Run

### Option A — PHP Built-in Server (fastest, no Apache needed)

```bash
# 1. Clone / copy the project
cp -r library_app /your/projects/folder
cd /your/projects/folder/library_app

# 2. Create database and import schema
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS library_db;"
mysql -u root -p library_db < database.sql

# 3. Edit DB credentials (if needed)
nano config/database.php
# Change DB_USER / DB_PASS to match your MySQL setup

# 4. Start PHP server
php -S localhost:8000

# 5. Open in browser
# http://localhost:8000
```

---

### Option B — XAMPP (Windows/Mac/Linux)

```bash
# 1. Copy project to XAMPP's htdocs
cp -r library_app C:/xampp/htdocs/library_app     # Windows
cp -r library_app /opt/lampp/htdocs/library_app   # Linux

# 2. Start XAMPP (Apache + MySQL)
# Windows: Open XAMPP Control Panel → Start Apache & MySQL
# Linux:
sudo /opt/lampp/lampp start

# 3. Import database via phpMyAdmin
# Open: http://localhost/phpmyadmin
# Click "New" → Create DB named: library_db
# Click "Import" tab → Choose database.sql → Go

# 4. Open in browser
# http://localhost/library_app
```

---

### Option C — WAMP (Windows)

```bash
# 1. Copy to WAMP www folder
cp -r library_app C:/wamp64/www/library_app

# 2. Start WAMP (tray icon → Start All Services)

# 3. Import DB via phpMyAdmin
# http://localhost/phpmyadmin → Create library_db → Import database.sql

# 4. Open browser
# http://localhost/library_app
```

---

### Option C — Ubuntu / Debian (Apache)

```bash
# Install LAMP stack
sudo apt update
sudo apt install apache2 mysql-server php php-mysqli libapache2-mod-php -y

# Copy project
sudo cp -r library_app /var/www/html/library_app
sudo chown -R www-data:www-data /var/www/html/library_app

# Import database
sudo mysql -u root -e "CREATE DATABASE library_db;"
sudo mysql -u root library_db < /var/www/html/library_app/database.sql

# Start services
sudo systemctl start apache2
sudo systemctl start mysql

# Open browser
# http://localhost/library_app
```

---

## 🔧 Database Configuration

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');   // DB server
define('DB_USER', 'root');        // MySQL username
define('DB_PASS', '');            // MySQL password
define('DB_NAME', 'library_db'); // Database name
```

---

## 📋 Features

| Module         | Operations               |
|----------------|--------------------------|
| 📚 Books       | Add / Edit / Delete / Search |
| ✍️ Authors      | Full CRUD                |
| 🏷️ Categories  | Full CRUD                |
| 🏢 Publishers  | Full CRUD                |
| 👥 Members     | Full CRUD + Status       |
| 📤 Book Issues | Issue / Return tracking  |
| 🕐 Requests    | Request queue management |
| ⚠️ Fines       | Fine tracking            |
| 💳 Payments    | Payment recording        |
| 👨‍💼 Staff      | Staff management         |
| 📍 Locations   | Shelf/Floor management   |

---

## 🎨 UI Features

- **Dark luxury theme** with gold accents
- **Playfair Display** serif headings + **DM Sans** body
- Responsive sidebar (mobile hamburger menu)
- Animated modals for all CRUD forms  
- Live search on every table
- Color-coded badges (stock levels, statuses)
- Auto-dismiss success alerts
- Low stock indicator on dashboard

---

## 📝 Default Sample Data

- **7 Books** (1984, Harry Potter, Sapiens, etc.)
- **5 Members** with different membership types
- **3 Library Staff** members
- **5 Book Issues** (mix of issued/returned)
- **Fine and payment** records

---

*Built with PHP 8, MySQL, Font Awesome 6, Google Fonts*
