# VulnBoard

University web security project demonstrating **Reflected XSS**, **Stored XSS**, **DOM-based XSS**, and **CSRF** in a local PHP 8+ & MySQL environment, with side-by-side vulnerable and secured implementations.

## Tech Stack
- PHP 8+ (PDO with prepared statements)
- MySQL / MariaDB (XAMPP)
- HTML / CSS / Vanilla JavaScript

## Project Structure
```text
VulnBoard/
├── config/database.php
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── vulnerable/
│   ├── reflected_xss.php
│   ├── stored_xss.php
│   ├── dom_xss.php
│   └── csrf.php
├── secured/
│   ├── reflected_xss.php
│   ├── stored_xss.php
│   ├── dom_xss.php
│   └── csrf.php
├── assets/
│   ├── style.css
│   └── script.js
├── database/schema.sql
├── index.php
├── login.php
├── register.php
├── logout.php
├── profile.php
├── REPORT.md
└── README.md
```

## Setup (XAMPP)
1. Copy `VulnBoard/` into your XAMPP `htdocs/` directory.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `database/schema.sql`.
4. If your MySQL `root` user has a password, update `$password` in `config/database.php`.
5. Open `http://localhost/VulnBoard/register.php`, create a local test account, and log in.

## Documentation
See [`REPORT.md`](./REPORT.md) for the full project report, vulnerability analysis, before-and-after code comparisons, and testing checklist.
