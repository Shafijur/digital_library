# Digital Library - Quick Start Guide with XAMPP

## Prerequisites
- XAMPP installed and working
- Project is located in: `xampp/htdocs/digital_library/digital_library`
- Composer dependencies installed
- NPM dependencies installed

---

## Step 1: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **Start** for:
   - **Apache** (web server)
   - **MySQL** (database)

---

## Step 2: Verify Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Confirm the `digital_library` database exists
   - If not, create it or run migrations

---

## Step 3: Open Terminal in Project Directory

In VS Code or command prompt, navigate to the project root:
```bash
cd c:\xampp\htdocs\digital_library\digital_library
```

---

## Step 4: Run the Application

### Option A: Using PHP Built-in Server (Recommended for Development)
```bash
php artisan serve
```
- Application runs at: `http://localhost:8000`
- Press `Ctrl + C` to stop

### Option B: Access via Apache
- Application runs at: `http://localhost/digital_library/public`
- (Make sure `.env` has `APP_URL=http://localhost/digital_library/public`)

---

## Step 5: (Optional) Compile Frontend Assets

If you need to compile CSS/JS:
```bash
npm run dev
```

Or for production build:
```bash
npm run build
```

---

## Common Commands

| Command | Purpose |
|---------|---------|
| `php artisan serve` | Start dev server |
| `php artisan migrate` | Run database migrations |
| `php artisan seed` | Seed database with sample data |
| `php artisan cache:clear` | Clear application cache |
| `php artisan config:clear` | Clear config cache |

---

## Troubleshooting

**Port 8000 already in use?**
```bash
php artisan serve --port=8001
```

**Database connection error?**
- Verify MySQL is running in XAMPP Control Panel
- Check `.env` credentials match your XAMPP MySQL setup

**Permission issues?**
- Ensure `storage/` and `bootstrap/cache/` folders are writable

---

## Stop Everything

1. Press `Ctrl + C` in terminal (if using `php artisan serve`)
2. Click **Stop** for Apache and MySQL in XAMPP Control Panel
3. Close XAMPP Control Panel
