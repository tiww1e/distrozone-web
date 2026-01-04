# 🛍️ DistroZone - Sistem Penjualan Kaos Distro

Aplikasi web modern untuk sistem penjualan kaos distro dengan fitur Point of Sale (POS), manajemen inventory, dan e-commerce customer.

## 🚀 Features

### ✅ Kasir (POS System)
- Real-time product search & filter
- Shopping cart management
- Multiple payment methods (Cash, QRIS, Bank Transfer)
- Auto calculate change
- Generate & print receipt
- Transaction history

### ✅ Admin Dashboard
- Employee management (CRUD)
- Product management (CRUD)
- Stock management
- Sales reports & analytics
- Profit/loss reporting
- Store operational hours settings

### ✅ Customer Portal
- Product catalog with search
- Shopping cart
- Online checkout with shipping cost calculator
- Order tracking
- Payment verification upload
- Order history

### ✅ Customer Service
- Live chat support
- Ticket system
- Order assistance

## 📋 Prerequisites

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL >= 8.0
- Laravel 11.x

## 🔧 Installation

### 1. Clone Repository
```bash
git clone <your-repo-url>
cd distrozone-web
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Configuration
```bash
# Copy .env.example to .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure .env File
Edit `.env` file:

```env
APP_NAME="DistroZone"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=distrozone
DB_USERNAME=root
DB_PASSWORD=your_password

# API Configuration
API_BASE_URL=http://127.0.0.1:8000/api
```

### 5. Database Setup
```bash
# Import the SQL file provided
mysql -u root -p distrozone < distrozone.sql

# Or run migrations if available
php artisan migrate --seed
```

### 6. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server
```bash
# Terminal 1: Laravel Server
php artisan serve

# Terminal 2: Vite Dev Server (for hot reload)
npm run dev
```

Visit: `http://localhost:8000`

## 👥 Default Login Credentials

### Admin
- Username: `admin`
- Password: `admin123`
- Access: Full system control

### Kasir (Cashier)
- Username: `kasir1`
- Password: `admin123`
- Access: POS, Reports

### Customer
- Username: `customer1`
- Password: `admin123`
- Access: Shopping, Orders

## 📁 Project Structure

```
distrozone-web/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   ├── kasir/
│   │   │   └── dashboard.blade.php  (POS System)
│   │   ├── admin/
│   │   └── customer/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── routes/
│   ├── web.php
│   └── api.php
├── public/
│   └── assets/
└── database/
    └── migrations/
```

## 🎨 Tech Stack

### Backend
- Laravel 11.x
- MySQL 8.0
- REST API

### Frontend
- Blade Templates
- Vanilla JavaScript (ES6+)
- Custom CSS (No framework dependency)
- Vite (Build tool)

### Design
- Custom CSS with CSS Variables
- Responsive Design
- Modern UI/UX
- Color Palette:
  - Primary: #9ECAD6
  - Secondary: #748DAE
  - Accent: #F5CBCB
  - Light: #FFEAEA

## 🔌 API Endpoints

Base URL: `http://localhost:8000/api`

### Authentication
- `POST /auth/login` - Login (admin/kasir)
- `POST /auth/customer/login` - Customer login
- `POST /auth/logout` - Logout

### Products
- `GET /kaos` - Get all products
- `GET /kaos/active` - Get active products
- `GET /kaos/{id}` - Get product detail
- `POST /kaos` - Create product (Admin)
- `PUT /kaos/{id}` - Update product (Admin)
- `DELETE /kaos/{id}` - Delete product (Admin)

### Transactions
- `POST /transaksi-offline` - Create offline transaction
- `GET /transaksi-offline` - Get transactions
- `GET /transaksi-offline/{id}` - Get transaction detail

### Reports
- `GET /laporan/penjualan` - Sales report
- `GET /laporan/laba-rugi` - Profit/loss report
- `GET /laporan/harian/{date}` - Daily report

### Customer Orders
- `POST /customer/pesanan` - Create order
- `GET /customer/pesanan` - Get customer orders
- `POST /customer/pesanan/{id}/upload-bukti` - Upload payment proof

See full API documentation in `api.php` file.

## 🛠️ Development

### Run Development Server
```bash
# Laravel
php artisan serve

# Vite (hot reload)
npm run dev
```

### Build for Production
```bash
npm run build
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📱 Features Usage

### Kasir POS System
1. Login as kasir
2. Search products using search bar
3. Click product to add to cart
4. Adjust quantity with +/- buttons
5. Select payment method
6. For cash: enter amount, see change calculation
7. Click "Proses Transaksi"
8. Print receipt

### Admin Management
1. Login as admin
2. Manage employees (CRUD)
3. Manage products & stock
4. View reports & analytics
5. Set store operational hours

### Customer Shopping
1. Register/Login as customer
2. Browse products
3. Add to cart
4. Checkout (calculate shipping)
5. Upload payment proof
6. Track order status

## 🔐 Security

- Password hashing with bcrypt
- CSRF protection
- XSS prevention
- SQL injection prevention
- JWT authentication for API
- Role-based access control

## 🐛 Troubleshooting

### Database Connection Error
```bash
# Check MySQL service
sudo service mysql status

# Check .env credentials
# Verify DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

### 404 Not Found
```bash
# Clear route cache
php artisan route:clear

# Regenerate routes
php artisan optimize
```

### Assets Not Loading
```bash
# Rebuild assets
npm run build

# Clear browser cache
# Hard refresh: Ctrl+Shift+R (Windows) / Cmd+Shift+R (Mac)
```

### API CORS Error
```bash
# Install Laravel CORS
composer require fruitcake/laravel-cors

# Publish config
php artisan vendor:publish --tag="cors"
```

## 📝 TODO / Future Features

- [ ] Multi-language support
- [ ] Email notifications
- [ ] SMS notifications
- [ ] Customer reviews & ratings
- [ ] Promo/discount system
- [ ] Loyalty points
- [ ] Advanced analytics dashboard
- [ ] Mobile app (React Native)
- [ ] Barcode scanner integration
- [ ] WhatsApp integration

## 👨‍💻 Developer

Created for LSP Project 2024

## 📄 License

This project is for educational purposes.

## 🙏 Credits

- Laravel Framework
- Blade Template Engine
- Vite Build Tool
- Custom CSS & JavaScript

---

**Happy Coding! 🚀**

Need help? Check the documentation or contact support.