# BIC21203 Lab 5b - PHP CRUD Form with Login

- **Name:** Muhamad Amirul Aiman Bin Sulehan
- **Matric No:** AI240107

## Setup (XAMPP)
1. Start **Apache** and **MySQL** in XAMPP.
2. Open `http://localhost/phpmyadmin`, click **Import**, choose `database.sql` and run it (creates database `Lab_5b` and table `users`).
3. Copy this folder to `C:\xampp\htdocs\lab_5b`.
4. Open `http://localhost/lab_5b/register.php` and register some users, then `login.php`.

## Files
| File | Purpose |
|---|---|
| `database.sql` | Creates database and `users` table |
| `config.php` | Database connection |
| `auth.php` | Session check used by every page except register/login |
| `register.php` | Registration form (INSERT, password hashed) |
| `login.php` | Login with session; error message on failure |
| `users.php` | Lists matric, name, level with Update/Delete (READ) |
| `update.php` | Update form (UPDATE) |
| `delete.php` | Delete user (DELETE) |
| `logout.php` | Ends the session |
| `style.css` | Styling |

Security notes: passwords use `password_hash()` / `password_verify()`, all queries use prepared statements, and output is escaped with `htmlspecialchars()`.
