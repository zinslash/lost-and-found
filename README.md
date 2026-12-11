# ULAB Lost and Found System

A simple PHP + MySQL web app for reporting and browsing lost and found items at ULAB. Users register, log in, post lost/found listings, and browse/search all listings. Admins get a separate dashboard view.

> Built with plain PHP (`mysqli`), sessions for auth, and server-rendered HTML/CSS — no framework, no build step.

---

## Features

- **Registration & login** — passwords hashed with `password_hash()`, role selectable at signup (User / Admin)
- **Role-based redirect** — admins land on `admin.php`, regular users on `user.php`
- **Post an item** — title, type (Lost/Found), category, location, description
- **Browse & search listings** (`list.php`) — search by title, category, location or type; delete a listing
- **User dashboard** (`user.php`) — post new items, see recent listings
- **Admin dashboard** (`admin.php`) — same layout with admin-flavored stats/actions
- **Main menu** (`Main_menu.php`) — public landing page

---

## File overview

| File | Purpose |
|---|---|
| `register.php` | Sign-up form + insert into `users` |
| `login.php` | Sign-in form, starts session, routes by role |
| `user.php` | Logged-in user dashboard; also handles posting a listing |
| `admin.php` | Admin dashboard (static demo stats + sample listings) |
| `post_item.php` | Standalone "report an item" form + insert into `items` |
| `list.php` | Browse/search all listings, delete a listing |
| `delete.php` | Deletes one item by `item_id` (used by `list.php`'s delete links) |
| `Main_menu.php` | Public landing page (static) |
| `register.css`, `register_style.css`, `style.css`, `Untitled-1.css`, `user.css` | Stylesheets for the pages above |
| `images.png`, `ulab.jpg`, `student.jpg`, `profile.jpg` | Logo / illustration / avatar images used in the pages |

---

## Requirements

- PHP 7.4+ (uses `mysqli`, `password_hash`/`password_verify`)
- MySQL or MariaDB
- Any local PHP server (XAMPP, MAMP, Laragon, or `php -S`)

---

## Setup

### 1. Database

Create a database and the two tables the code expects:

```sql
CREATE DATABASE lost_and_found;
USE lost_and_found;

CREATE TABLE users (
    user_id   INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      VARCHAR(20)  NOT NULL DEFAULT 'User'
);

CREATE TABLE items (
    item_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT,
    category    VARCHAR(100),
    type        VARCHAR(20)  NOT NULL,       -- 'Lost' or 'Found'
    status      VARCHAR(20)  NOT NULL DEFAULT 'Active',
    location    VARCHAR(150),
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);
```

### 2. `config.php` (missing — you need to add this)

Every PHP page `include`s `config.php`, but it isn't in this upload. Create it in the project root:

```php
<?php
$conn = mysqli_connect("localhost", "root", "", "lost_and_found");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

Adjust host/username/password/database name to match your local setup.

### 3. Run it

Place all files in your server's document root (e.g. `htdocs/lost-and-found/`), start MySQL and PHP, then visit:

```
http://localhost/lost-and-found/register.php
```

---

## Known gaps to fix before this is usable end-to-end

These are referenced by the code or links but aren't included in the upload:

- **`config.php`** — the DB connection file (see above)
- **`logout.php`** — linked from `user.php`/`admin.php`, should `session_destroy()` and redirect to `login.php`
- **`manage_users.php`** — linked from the sidebar, not present
- **`edit_item.php`** — linked from `admin.php`'s Edit button
- **`delete_item.php`** — `user.php`'s inline `confirmDelete()` script calls this, but the actual working delete link in `list.php` points to `delete.php` (the file you do have) — decide which name you want and make it consistent everywhere
- **`admin.css`, `list.css`** — referenced by `admin.php` and `list.php` but not uploaded; `user.css` looks like the intended stylesheet for the dashboard, so you may just want to rename/copy it
- **`assets/style.css`** — `post_item.php` links here but the actual file is `style.css` in the root
- **Image paths** — `list.php` references `images/ulab_logo.png`, but the logo you uploaded is `images.png` at the root. Pick one path and use it consistently

## Things worth cleaning up

- **SQL injection:** every query builds SQL with string interpolation (`mysqli_real_escape_string` only, no prepared statements). Fine for a class project, but switch to `mysqli`/PDO prepared statements before this touches real data.
- **`register.php`** has a stray duplicate `<form action="register.php" method="POST">` opening tag (the outer one is never closed before the inner one starts) — remove the first one.
- **`post_item.php`** reads `$_POST['item_name']` etc. at the top of the file *before* checking `$_SERVER["REQUEST_METHOD"] == "POST"`, so visiting the page directly (a GET request) throws PHP warnings. Wrap that whole insert block in an `if ($_SERVER["REQUEST_METHOD"] == "POST") { ... }` check, the way `user.php` does it. Also note its form fields are named `title`/`category` while the PHP reads `item_name`/`category_choice` — these don't match.
- **Passwords in `login.php`** are checked with `password_verify`, good — just make sure every account was created through `register.php` (which hashes), not inserted manually as plain text.

---

## Roles

- **User** — can register, log in, post items, view/search listings
- **Admin** — sees the same kind of dashboard with admin-labeled stats and actions (currently using static placeholder numbers/listings in `admin.php` rather than live data from `items`)
