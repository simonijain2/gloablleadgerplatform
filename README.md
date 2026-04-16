# GATE — Cross-Border Digital Currency Exchange Platform

A web-based simulation platform demonstrating how **Central Bank Digital Currencies (CBDCs)** can enable seamless, secure, and efficient cross-border transactions.

Built with **HTML5, CSS3, JavaScript, and PHP**.

---

## 📁 Project Structure

```
GATE-CBDC-Platform/
│
├── config.php                    # App configuration & database settings
├── index.php                     # Landing page
├── login.php                     # User login
├── register.php                  # User registration
├── dashboard.php                 # Main dashboard
├── exchange.php                  # Currency exchange engine
├── transactions.php              # Transaction history
├── wallet.php                    # Wallet management
├── logout.php                    # Session logout handler
│
├── assets/
│   ├── css/
│   │   └── style.css             # Complete design system (1100+ lines)
│   └── js/
│       └── app.js                # Frontend JavaScript logic
│
├── backend/
│   ├── helpers.php               # Core PHP functions (CRUD, auth, exchange)
│   ├── auth.php                  # Login/Register POST handler
│   ├── exchange_handler.php      # Exchange API handler
│   ├── wallet_handler.php        # Wallet API handler
│   └── transactions_handler.php  # Transactions API handler
│
├── includes/
│   ├── header.php                # Reusable HTML head
│   ├── sidebar.php               # Dashboard sidebar component
│   └── footer.php                # Reusable footer
│
├── data/                         # JSON data storage (auto-created)
│   ├── users.json
│   ├── wallets.json
│   └── transactions.json
│
├── database/
│   └── gate_cbdc.sql             # MySQL schema (optional)
│
└── README.md                     # This file
```

---

## 🚀 Installation & Deployment

### Prerequisites
- **XAMPP** or **WAMP** (Apache + PHP)
- Any modern web browser
- (Optional) MySQL for database mode

### Step-by-Step Setup

#### 1. Install XAMPP / WAMP
Download from [apachefriends.org](https://www.apachefriends.org/) and install.

#### 2. Copy Project
Copy the entire `GATE-CBDC-Platform` folder to:
- **XAMPP**: `C:/xampp/htdocs/`
- **WAMP**: `C:/wamp/www/`

#### 3. Start Apache
Open XAMPP Control Panel → Start **Apache** module.

#### 4. Open in Browser
Navigate to:
```
http://localhost/GATE-CBDC-Platform/
```

#### 5. Login
Use the demo account:
- **Email**: `anil@gate.com`
- **Password**: `password123`

Or create a new account via Register.

---

## ⚙️ Configuration

### Storage Mode

The platform supports two storage modes (set in `config.php`):

| Mode | Setting | Description |
|------|---------|-------------|
| **JSON** (default) | `STORAGE_MODE = 'json'` | File-based storage, no database needed |
| **MySQL** | `STORAGE_MODE = 'mysql'` | Full database support |

### Using MySQL (Optional)

1. Start MySQL in XAMPP
2. Open phpMyAdmin → Import `database/gate_cbdc.sql`
3. Edit `config.php`:
   ```php
   define('STORAGE_MODE', 'mysql');
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'gate_cbdc');
   ```

---

## 🎯 Features

- ✅ User Authentication (Login / Register / Logout)
- ✅ Secure password hashing (`password_hash()`)
- ✅ Session management with `session_regenerate_id()`
- ✅ Multi-currency digital wallets (INR, USD, EUR, GBP, JPY, CNY + more)
- ✅ Real-time currency exchange engine
- ✅ Transaction logging with full history
- ✅ Server-side input validation & sanitization
- ✅ CSV export of transactions
- ✅ Responsive design (Desktop, Tablet, Mobile)
- ✅ Dark fintech theme with glassmorphism effects
- ✅ Animated UI with smooth transitions

---

## 🛡️ Security

- Passwords hashed with `password_hash()` / `password_verify()`
- Sessions secured with `session_regenerate_id(true)`
- All inputs sanitized with `htmlspecialchars()`
- Request method validation (GET/POST)
- XSS prevention via output encoding

---

## 👤 Demo Credentials

| Field | Value |
|-------|-------|
| Email | `anil@gate.com` |
| Password | `password123` |

---

## 📖 Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, JavaScript (ES6+) |
| Backend | PHP 7.4+ |
| Storage | JSON files / MySQL |
| Server | Apache (XAMPP/WAMP) |
| Fonts | Google Fonts (Inter, Space Grotesk) |

---

## 📝 License

Academic project — built for educational purposes.

© 2026 GATE Platform. All rights reserved.
