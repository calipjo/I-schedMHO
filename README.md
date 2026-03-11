# IschedMHO - Scheduling System (Capstone)

PHP-based scheduling system with **Client**, **Staff**, and **Admin** dashboards.

## Setup (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. In browser go to: **http://localhost/MHO/install.php**
3. Run it once to create the database, tables, and admin account.
4. Delete or rename `install.php` after setup for security.

## Logins

| Role   | How to get account        | After login        |
|--------|---------------------------|--------------------|
| **Admin** | Use the single built-in account | Admin dashboard    |
| **Client** | Register at Register link, then Login | Client dashboard   |
| **Staff**  | Admin creates username/password in Admin dashboard | Staff dashboard    |

### Admin account (only one)

- **Username:** `mho_admin`
- **Password:** `MHO@Admin#2025`

## Features

- **Client:** Register, login, book appointments, view appointment status (pending/approved/rejected).
- **Staff:** Login with admin-created credentials; view all appointments; **approve** or **reject** appointments.
- **Admin:** View all client records (names and details); **create** temporary staff accounts (username/password); **delete** staff accounts.

## Folder structure

- `config/db.php` – database connection
- `auth/` – register, login, logout
- `dashboard/client/` – client dashboard and booking
- `dashboard/staff/` – staff dashboard and approve/reject
- `dashboard/admin/` – admin dashboard, create/delete staff
- `includes/` – header, footer, role checks
- `assets/css/style.css` – styles

## Running from VS Code

You have two ways to run the app:

### Option A: XAMPP (recommended)

1. Start **MySQL** and **Apache** in XAMPP (the project is in `htdocs\MHO`).
2. In VS Code, open the project folder (`MHO`).
3. In a browser go to **http://localhost/MHO/** (or press `Ctrl+Click` on that link in the terminal).

### Option B: PHP built-in server from VS Code

1. **MySQL must be running** (start it in XAMPP, or use your own MySQL).
2. In VS Code: **Terminal → Run Task…** (or `Ctrl+Shift+B`) → choose **"Start PHP server (MHO)"**.
3. Open a browser and go to **http://localhost:8000** (install: **http://localhost:8000/install.php**).

If the task says `php` is not found, add PHP to your system PATH (e.g. `C:\xampp\php`) or in `.vscode/tasks.json` change `"command": "php"` to the full path, e.g. `"C:\\xampp\\php\\php.exe"`.

## After install

- Home: **http://localhost/MHO/** (XAMPP) or **http://localhost:8000/** (PHP server)
- Login: **auth/login.php**
- Register (clients): **auth/register.php**
