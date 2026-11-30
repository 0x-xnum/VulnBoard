# VulnBoard: Web Security Demonstration & Defense Report

## 1. Introduction
Cross-Site Scripting (XSS) and Cross-Site Request Forgery (CSRF) remain among the most common client-side and session-riding vulnerabilities in web applications. **VulnBoard** is a local PHP and MySQL application built to demonstrate how Reflected XSS, Stored XSS, DOM-based XSS, and CSRF occur in practice and how layered defenses prevent them without introducing unrelated flaws such as SQL injection or weak password storage.

---

## 2. Project Objectives
- Implement a clean, minimal PHP 8+ and MySQL web application with secure authentication, session management, and PDO prepared statements.
- Isolate and demonstrate **Reflected XSS**, **Stored XSS**, **DOM-based XSS**, and **CSRF** in dedicated `vulnerable/` pages.
- Implement corresponding **layered defenses** in `secured/` pages (context-aware output encoding, safe DOM sinks, Content Security Policy, synchronizer CSRF tokens, `SameSite` cookies, and `Origin`/`Referer` validation).
- Compare vulnerable and secured implementations side by side and verify each fix locally.

---

## 3. Technologies Used
- **Backend:** PHP 8+
- **Database:** MySQL / MariaDB via PDO (`ATTR_EMULATE_PREPARES => false`)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Local Environment:** XAMPP (Apache + MySQL + phpMyAdmin)

---

## 4. Application Overview
VulnBoard consists of:
- **Authentication & Profile:** `register.php`, `login.php`, `logout.php`, `profile.php`, and `index.php` (Dashboard). Passwords are hashed with `password_hash(..., PASSWORD_DEFAULT)` and verified with `password_verify()`. Sessions use `HttpOnly`, `SameSite=Lax`, and strict mode (`includes/auth.php`).
- **Database (`vulnboard`):** Defined in `database/schema.sql` with two tables: `users` (credentials, email, bio) and `comments` (persisted user comments linked via `user_id` foreign key).
- **Demonstration Modules:** Separate `vulnerable/` and `secured/` directories for each of the four vulnerabilities.

---

## 5. Reflected XSS Explanation and Demonstration
### Vulnerability Mechanics
Reflected XSS occurs when untrusted input from an HTTP request (such as a `GET` query parameter) is immediately echoed into the HTML response without context-aware encoding.

### Vulnerable Implementation (`vulnerable/reflected_xss.php`)
```php
echo $query; // Raw GET parameter echoed directly into HTML body
```

### Example Request & Response
```http
GET /VulnBoard/vulnerable/reflected_xss.php?q=%3Cb%3Ehello%3C%2Fb%3E HTTP/1.1
Host: localhost
```
The server responds with `<b>hello</b>` unescaped inside the results container, causing the browser to parse it as HTML markup.

### Fix (`secured/reflected_xss.php`)
```php
<?= e($query) ?>
// where e() calls htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
```
`sendSecurityHeaders()` also sets `Content-Security-Policy: default-src 'self'` and `X-Content-Type-Options: nosniff`.

---

## 6. Stored XSS Explanation and Demonstration
### Vulnerability Mechanics
Stored (persistent) XSS occurs when untrusted user input is saved in a database and later rendered to other users without output encoding. Even though the `INSERT` uses a PDO prepared statement (preventing SQL injection), the stored content is still dangerous when rendered raw in HTML.

### Vulnerable Implementation (`vulnerable/stored_xss.php`)
```php
echo $row['content']; // Persisted database content rendered unescaped
```

### Fix (`secured/stored_xss.php`)
```php
<div><?= e($row['content']) ?></div>
```
In addition, the secured comment form validates a session-bound CSRF token and `Origin`/`Referer` header on `POST`.

---

## 7. DOM-Based XSS Explanation and Demonstration
### Vulnerability Mechanics
DOM-based XSS occurs entirely in client-side JavaScript when data from an untrusted **source** flows into an unsafe **sink** that parses HTML or executes code.

- **Source:** `new URLSearchParams(window.location.search).get('name')`
- **Unsafe Sink:** `element.innerHTML`

### Vulnerable Implementation (`vulnerable/dom_xss.php`)
```javascript
const params = new URLSearchParams(window.location.search);
const userName = params.get('name');
if (userName) {
    document.getElementById('greeting-output').innerHTML = 'Hello, ' + userName;
}
```
Inspecting **View Page Source** shows only `Hello, Guest`, confirming the injection occurs in the browser DOM rather than on the server.

### Fix (`secured/dom_xss.php` & `assets/script.js`)
```javascript
output.textContent = 'Hello, ' + userName;
```
`textContent` inserts the string strictly as a text node and never invokes the HTML parser. Moving the script to `assets/script.js` also allows `Content-Security-Policy: default-src 'self'` to block inline scripts.

---

## 8. CSRF Explanation and Demonstration
### Vulnerability Mechanics
Cross-Site Request Forgery (CSRF) tricks an authenticated user's browser into sending an unintended state-changing request to a target application. Because browsers automatically attach session cookies to matching origins, an endpoint that relies solely on the session cookie cannot distinguish between a user-initiated form submission and a forged cross-site `POST`.

### Vulnerable Implementation (`vulnerable/csrf.php`)
The endpoint updates `email` and `bio` in MySQL on any `POST` request carrying a valid session cookie, without checking a CSRF token or request origin.

### Fix (`secured/csrf.php` & `includes/auth.php`)
1. **Synchronizer Token:** `getCsrfToken()` generates a 256-bit random token (`bin2hex(random_bytes(32))`) stored in `$_SESSION['csrf_token']`. Every state-changing form includes it as a hidden field, and `verifyCsrfToken()` validates it using `hash_equals()`.
2. **Origin / Referer Validation:** `verifySameOrigin()` verifies that `Origin` or `Referer` matches `HTTP_HOST`.
3. **Cookie Hardening:** `startSecureSession()` sets `HttpOnly` and `SameSite=Lax` on the session cookie.

### Why These Protections Work Together
- Cross-origin pages cannot read the synchronizer token due to the browser's Same-Origin Policy.
- `SameSite=Lax` prevents the session cookie from being attached to cross-site `POST` requests.
- `Origin` checks provide an additional server-side signal against unexpected cross-origin submissions.

---

## 9. Implemented Security Defenses (Summary)
- **Authentication & Passwords:** `password_hash()` / `password_verify()`, `session_regenerate_id(true)` on login.
- **Database Access:** PDO with `ATTR_EMULATE_PREPARES => false` and parameterized queries across all modules.
- **XSS Defenses:** Context-aware `htmlspecialchars()` (`ENT_QUOTES | ENT_SUBSTITUTE`, UTF-8), `textContent` DOM sink, external JS, and `Content-Security-Policy`.
- **CSRF Defenses:** Synchronizer CSRF token (`hash_equals`), `Origin`/`Referer` verification, and `SameSite=Lax` + `HttpOnly` cookies.

---

## 10. Before-and-After Comparison

| Vulnerability | Vulnerable Behavior | Secured Control | Result After Fix |
| :--- | :--- | :--- | :--- |
| **Reflected XSS** | `echo $query;` | `e($query)` + CSP | HTML tags rendered as literal text |
| **Stored XSS** | `echo $row['content'];` | `e($row['content'])` + CSRF token + CSP | Persisted HTML tags rendered as literal text |
| **DOM-Based XSS** | `el.innerHTML = ...` (inline script) | `el.textContent = ...` (`assets/script.js`) + CSP | URL input rendered strictly as text |
| **CSRF** | Session cookie only on `POST` | Synchronizer token + `Origin` check + `SameSite=Lax` | Missing/invalid token or foreign origin returns `403 Forbidden` |

---

## 11. Testing Results (Local XAMPP Verification Checklist)

Run each test locally against `http://localhost/VulnBoard/` and record your observed result and screenshot reference:

| Test ID | Module | Test Input / Action | Expected Result | Observed Status |
| :--- | :--- | :--- | :--- | :--- |
| **T1** | `vulnerable/reflected_xss.php` | Search `<b>hello</b>` | Renders bold **hello** (HTML parsed) | `[ ] Verified` |
| **T2** | `secured/reflected_xss.php` | Search `<b>hello</b>` | Displays literal `<b>hello</b>` + CSP header present | `[ ] Verified` |
| **T3** | `vulnerable/stored_xss.php` | Post comment `<u>stored</u>` | Renders underlined text for all users | `[ ] Verified` |
| **T4** | `secured/stored_xss.php` | View/post `<u>stored</u>` | Displays literal `<u>stored</u>` | `[ ] Verified` |
| **T5** | `vulnerable/dom_xss.php` | Submit `name=<em>alice</em>` | Renders italicized *alice* in DOM | `[ ] Verified` |
| **T6** | `secured/dom_xss.php` | Submit `name=<em>alice</em>` | Displays literal `Hello, <em>alice</em>` | `[ ] Verified` |
| **T7** | `vulnerable/csrf.php` | `POST` email/bio without CSRF token | Updates DB (`200 OK`) | `[ ] Verified` |
| **T8** | `secured/csrf.php` | `POST` without `csrf_token` or with foreign `Origin` | Blocked with `403 Forbidden`; DB unchanged | `[ ] Verified` |
| **T9** | `secured/csrf.php` | Normal form submit with valid token | Updates DB (`Account settings updated safely.`) | `[ ] Verified` |

---

## 12. Conclusion
VulnBoard demonstrates that XSS and CSRF vulnerabilities stem from missing trust boundaries: failing to encode/sanitize untrusted data for its output context (HTML body or DOM sink) and failing to verify request intent on state-changing endpoints. Applying context-aware output encoding, safe DOM APIs, CSP headers, synchronizer CSRF tokens, `SameSite` cookies, and `Origin` checks provides effective, defense-in-depth protection.

---

## 13. References
1. OWASP Cross-Site Scripting (XSS) Prevention Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html
2. OWASP DOM-Based XSS Prevention Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/DOM_based_XSS_Prevention_Cheat_Sheet.html
3. OWASP Cross-Site Request Forgery (CSRF) Prevention Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html
4. OWASP Content Security Policy Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Content_Security_Policy_Cheat_Sheet.html
5. PHP Manual: `htmlspecialchars`, `password_hash`, `hash_equals`, `PDO` — https://www.php.net/manual/en/
