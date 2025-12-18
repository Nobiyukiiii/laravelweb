# 💰 Money Manager - Modern Web Application

Aplikasi web modern untuk manajemen keuangan pribadi dengan UI/UX yang clean dan profesional.

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap)
![Node.js](https://img.shields.io/badge/Node.js-20-339933?logo=node.js)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php)

---

## ✨ Features

### 📊 Dashboard
- **Real-time Balance** - Total balance dengan income/expense summary
- **Interactive Charts** - Line chart untuk income vs expense (6 bulan terakhir)
- **Category Breakdown** - Pie chart untuk expense by category
- **Recent Activity** - 10 transaksi terbaru
- **Quick Actions** - Add income/expense dengan 1 klik

### 💸 Transaction Management
- ✅ Add Income (multiple categories)
- ✅ Add Expense (8+ categories dengan emoji icons)
- ✅ Edit & Delete transactions
- ✅ Filter by date, type, category
- ✅ Pagination untuk performa optimal
- ✅ Search functionality

### 🎯 Savings Goals
- ✅ Create savings target
- ✅ Visual progress bar
- ✅ Add money to goals
- ✅ Track multiple goals
- ✅ Completion status
- ✅ Target date tracking

### 📈 Statistics & Reports
- ✅ Monthly income/expense trends
- ✅ Category-wise expense analysis
- ✅ Visual charts (Line & Doughnut)
- ✅ Percentage calculations
- ✅ Responsive graphs

### 🎨 Modern UI/UX
- ✅ Clean Bootstrap 5 design
- ✅ Gradient backgrounds
- ✅ Smooth animations (Animate.css)
- ✅ Responsive layout (mobile-friendly)
- ✅ Font Awesome icons
- ✅ SweetAlert2 notifications
- ✅ Modal forms

---

## 🛠️ Tech Stack

### Backend
- **Laravel 10** - PHP Framework
- **MySQL/MariaDB** - Database
- **Eloquent ORM** - Database queries

### Frontend
- **Bootstrap 5.3** - UI Framework
- **Chart.js 4.4** - Interactive charts
- **Font Awesome 6.5** - Icon library
- **Animate.css** - CSS animations
- **SweetAlert2** - Beautiful alerts

### Build Tools
- **Node.js** - JavaScript runtime
- **Vite** - Fast build tool
- **Composer** - PHP dependency manager

---

## 📋 Requirements

- **PHP** >= 8.1
- **Composer** >= 2.5
- **Node.js** >= 18
- **MySQL** >= 5.7 atau **MariaDB** >= 10.3
- **Apache/Nginx** web server

---

## 🚀 Installation

### 1. Clone/Extract Project

```bash
# Extract ZIP file
unzip MoneyManagerWeb.zip
cd MoneyManagerWeb
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node.js Dependencies

```bash
npm install
```

### 4. Setup Environment

```bash
# Copy .env file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Configure Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=money_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Create Database

```bash
# Login ke MySQL
mysql -u root -p

# Create database
CREATE DATABASE money_manager;
exit;
```

### 7. Run Migrations

```bash
php artisan migrate
```

### 8. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 9. Start Development Server

```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 📂 Project Structure

```
MoneyManagerWeb/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── TransactionController.php
│   │   └── SavingsGoalController.php
│   └── Models/
│       ├── Transaction.php
│       └── SavingsGoal.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_transactions_table.php
│       └── 2024_01_01_000002_create_savings_goals_table.php
├── resources/
│   └── views/
│       ├── layout.blade.php          (Master layout)
│       ├── dashboard.blade.php       (Dashboard dengan charts)
│       ├── transactions/
│       │   └── index.blade.php       (Transaction list)
│       └── savings/
│           └── index.blade.php       (Savings goals)
├── routes/
│   └── web.php                       (Routes definition)
├── public/                           (Static assets)
├── composer.json                     (PHP dependencies)
├── package.json                      (Node.js dependencies)
└── .env.example                      (Environment template)
```

---

## 🎯 Usage

### Dashboard
1. Buka **http://localhost:8000**
2. Lihat balance, income, expense summary
3. View interactive charts
4. Click quick actions untuk add transactions

### Add Transaction
1. Click **"Add Income"** atau **"Add Expense"**
2. Pilih category (dengan emoji icons)
3. Input amount (Rupiah)
4. Pilih date
5. Add description (optional)
6. Submit

### Savings Goals
1. Navigate to **"Savings"** menu
2. Click **"Create New Goal"**
3. Set name, target amount, dan target date
4. Add money progressively
5. Track progress dengan visual bar

### View Reports
- **Monthly Trends**: Line chart di dashboard
- **Category Breakdown**: Doughnut chart di dashboard
- **Transaction History**: Full list di transactions page

---

## 🎨 Color Palette

```css
Primary Blue:   #2F4CDD
Income Green:   #00D09E
Expense Red:    #FF6B6B
Background:     #E8F1FF → #D4E7FF (gradient)
Text:           #333333
Accent:         #5A6FE8
```

---

## 📊 Database Schema

### transactions
```
id              BIGINT UNSIGNED
type            ENUM('income', 'expense')
category        VARCHAR(255)
amount          DECIMAL(15,2)
description     TEXT (nullable)
date            DATE
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

### savings_goals
```
id              BIGINT UNSIGNED
name            VARCHAR(255)
target_amount   DECIMAL(15,2)
current_amount  DECIMAL(15,2)
target_date     DATE (nullable)
icon            VARCHAR(10)
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

---

## 🔧 Configuration

### Vite Configuration
File: `vite.config.js`

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
```

### Composer Dependencies
- laravel/framework: ^10.0
- laravel/tinker: ^2.8

### NPM Dependencies
- bootstrap: ^5.3.2
- chart.js: ^4.4.1
- sweetalert2: ^11.10.3
- @fortawesome/fontawesome-free: ^6.5.1
- animate.css: ^4.1.1

---

## 🚀 Deployment

### Production Build

```bash
# Build assets untuk production
npm run build

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Server Configuration (Apache)

```apache
<VirtualHost *:80>
    ServerName money-manager.local
    DocumentRoot /path/to/MoneyManagerWeb/public

    <Directory /path/to/MoneyManagerWeb/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

---

## 📱 Responsive Design

- ✅ **Desktop**: Full features, sidebar layout
- ✅ **Tablet**: Optimized 2-column layout
- ✅ **Mobile**: Stacked layout, touch-friendly buttons

---

## 🐛 Troubleshooting

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "SQLSTATE connection refused"
- Check MySQL is running
- Verify .env database credentials

### Error: "Vite manifest not found"
```bash
npm run build
```

### Error: "Class not found"
```bash
composer dump-autoload
```

### Charts not showing
- Check Chart.js CDN is loaded
- Verify JavaScript console for errors
- Ensure data is passing from controller

---

## 🎯 Future Enhancements

- [ ] User authentication (multi-user)
- [ ] Budget planning feature
- [ ] Recurring transactions
- [ ] Export to PDF/Excel
- [ ] Email notifications
- [ ] Dark mode toggle
- [ ] Multi-currency support
- [ ] Bill reminders
- [ ] Receipt upload
- [ ] API endpoints

---

## 📄 License

MIT License - Feel free to use for personal or commercial projects.

---

## 👨‍💻 Developer

Created with ❤️ using Laravel + Bootstrap + Node.js

**Tech Stack:**
- Backend: Laravel 10 (PHP 8.1+)
- Frontend: Bootstrap 5.3
- Charts: Chart.js 4.4
- Build: Vite + Node.js

---

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Check **Troubleshooting** section
2. Verify all dependencies installed
3. Check Laravel/PHP version compatibility

---

## 🌟 Features Highlight

### Visual Design
- ✨ Gradient backgrounds
- ✨ Smooth animations
- ✨ Responsive cards
- ✨ Interactive hover effects
- ✨ Clean typography

### User Experience
- 🚀 Fast page loads (Vite)
- 🚀 Instant feedback (AJAX)
- 🚀 Modal forms (no page reload)
- 🚀 Real-time calculations
- 🚀 Beautiful alerts

### Developer Experience
- 🔧 Clean code structure
- 🔧 Eloquent ORM queries
- 🔧 Blade templating
- 🔧 Route model binding
- 🔧 Migrations for database

---

**Made with 💙 using Laravel, Bootstrap, and Chart.js**

*Modern, Clean, Professional Finance Management* 🚀
