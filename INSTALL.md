# 🚀 Quick Installation Guide

## Prerequisites Checklist

Before installation, make sure you have:
- [x] PHP >= 8.1 installed
- [x] Composer installed
- [x] Node.js >= 18 installed
- [x] MySQL/MariaDB installed and running
- [x] Web server (Apache/Nginx) configured

---

## 5-Minute Setup

### Step 1: Install Dependencies (2 min)

```bash
# PHP dependencies
composer install

# Node.js dependencies
npm install
```

### Step 2: Environment Setup (1 min)

```bash
# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### Step 3: Database Configuration (1 min)

Edit `.env` file:
```env
DB_DATABASE=money_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create database:
```bash
mysql -u root -p
CREATE DATABASE money_manager;
exit;
```

### Step 4: Migration (30 sec)

```bash
php artisan migrate
```

### Step 5: Build & Run (30 sec)

```bash
# Build assets
npm run build

# Start server
php artisan serve
```

---

## ✅ Verification

Open browser: **http://localhost:8000**

You should see:
- ✅ Dashboard with balance card
- ✅ Charts loading
- ✅ Navigation menu working
- ✅ Modals opening

---

## 🐛 Quick Fixes

### "No application key"
```bash
php artisan key:generate
```

### "Connection refused"
Check MySQL is running and credentials in `.env` are correct

### "Vite manifest not found"
```bash
npm run build
```

### Charts not showing
Clear cache: `Ctrl + Shift + R` in browser

---

## 📝 Default Configuration

- **URL**: http://localhost:8000
- **Database**: money_manager
- **Port**: 8000
- **Environment**: local/development

---

## 🎯 Next Steps

1. Add your first income/expense
2. Create a savings goal
3. Explore dashboard charts
4. Customize categories

---

## 📚 Full Documentation

See **README.md** for:
- Complete feature list
- Project structure
- Detailed configuration
- Deployment guide
- Troubleshooting

---

**Ready to start managing your money! 💰**
