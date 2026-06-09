# 🏢 Eclat Algorithm Bundling System - Toko Bangunan

## Deskripsi Proyek

Sistem implementasi **Algoritma Eclat** untuk menentukan pola bundling produk pada toko bangunan menggunakan Laravel 6. Proyek skripsi dengan fitur-fitur excellent level.

## ✨ Fitur Utama

- ✅ Implementasi Algoritma Eclat (Equivalence Class Transformation)
- ✅ Perbandingan Algoritma (Eclat vs Apriori vs FP-Growth)
- ✅ AI-Powered Recommendations dengan OpenAI
- ✅ Real-time Analytics & Visualization
- ✅ Product Bundling Analysis
- ✅ Performance Benchmarking
- ✅ Complete Testing & Validation
- ✅ Export Reports PDF & Excel
- ✅ Mobile Responsive UI dengan Stisla
- ✅ RESTful API dengan Authentication

## 🛠️ Tech Stack

- **Framework**: Laravel 6.x
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5, Chart.js, Stisla Template
- **Backend**: PHP 7.2+
- **APIs**: OpenAI, RESTful API
- **Testing**: PHPUnit, Pest

## 📦 Instalasi & Setup

### Prerequisites
```bash
- PHP 7.2+
- Composer
- MySQL 5.7+ / MariaDB 10.2+
- Git
```

### Step 1: Clone Repository
```bash
git clone https://github.com/tokoajplafonpvc-spec/eclat-bundling-system.git
cd eclat-bundling-system
```

### Step 2: Setup Environment
```bash
cp .env.example .env
composer install
php artisan key:generate
```

### Step 3: Configure Database
Edit `.env` file:
```
DB_DATABASE=eclat_bundling_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

### Step 5: Run Development Server
```bash
php artisan serve
```

Akses di: `http://localhost:8000`

**Default Credentials:**
- Email: `admin@eclat.local`
- Password: `password`

## 📁 Struktur Direktori

```
eclat-bundling-system/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   ├── Services/
│   └── Algorithms/
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
├── resources/views/
├── public/
├── storage/
└── tests/
```

## 🚀 Usage

### Product Management
```
GET    /products              # List all products
POST   /products              # Create new product
PUT    /products/{id}         # Update product
DELETE /products/{id}         # Delete product
```

### Transaction Management
```
GET    /transactions          # List all transactions
POST   /transactions          # Create new transaction
GET    /transactions/{id}     # Show transaction detail
```

### Run Eclat Algorithm
```
GET    /algorithm/eclat                      # List executions
POST   /algorithm/eclat/run                  # Run algorithm
GET    /algorithm/eclat/result/{executionId} # View results
```

### Bundling Analysis
```
GET    /bundling/dashboard    # Bundling Dashboard
GET    /bundling/bundles      # List bundles
GET    /bundling/analyze/{id} # Analyze product
```

## 📊 Database Schema

### Main Tables
- `products` - Master produk
- `categories` - Kategori produk
- `transactions` - Transaksi pembelian
- `transaction_details` - Detail item per transaksi
- `itemsets` - Itemset hasil mining
- `association_rules` - Association rules
- `algorithm_results` - Hasil eksekusi algoritma
- `recommendations` - Rekomendasi bundling
- `analytics` - Analytics data
- `users` - User management

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test tests/Feature/EclatAlgorithmTest.php

# Generate coverage report
php artisan test --coverage
```

## 🤖 Algoritma Eclat

### Karakteristik
- **Approach**: Depth-first search dengan vertical data format
- **Data Format**: TID sets (Transaction ID sets)
- **Pruning**: Optimisasi dengan equivalence class partitioning
- **Time Complexity**: O(|N|^2) dalam worst case
- **Space Complexity**: O(|I|) untuk itemset storage

### Metrik Perbandingan
- Execution Time
- Memory Usage
- Number of Itemsets Generated
- Algorithm Efficiency
- Scalability

## 📖 API Documentation

API documentation tersedia di: `/api/documentation`

### Contoh API Request

```bash
# Get products
curl -X GET http://localhost:8000/api/products \
  -H "Authorization: Bearer TOKEN"

# Run Eclat algorithm
curl -X POST http://localhost:8000/api/algorithm/eclat \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "min_support": 0.01,
    "min_confidence": 0.5,
    "start_date": "2024-01-01",
    "end_date": "2024-12-31"
  }'
```

## 🤖 AI Integration

### Setup OpenAI
1. Dapatkan API key dari [OpenAI](https://platform.openai.com)
2. Tambahkan ke `.env`:
```
OPENAI_API_KEY=your_api_key_here
OPENAI_MODEL=gpt-3.5-turbo
```

### Features
- Smart bundle recommendations
- Pricing optimization suggestions
- Customer behavior predictions
- Natural language analysis

## 📈 Dashboard Features

- Real-time sales statistics
- Product performance metrics
- Bundling recommendations
- Algorithm execution history
- Customer analytics
- Export reports (PDF/Excel)

## 🔒 Security

- Password hashing with bcrypt
- CSRF protection
- SQL injection prevention
- XSS protection
- Rate limiting on APIs
- Role-based access control (RBAC)

## 📝 Dokumentasi Lengkap

- `/docs/INSTALLATION.md` - Panduan instalasi detail
- `/docs/API.md` - API documentation
- `/docs/ALGORITHM.md` - Penjelasan algoritma
- `/docs/USER_GUIDE.md` - Panduan pengguna
- `/docs/DEVELOPER_GUIDE.md` - Panduan developer

## 🎓 Skripsi Information

**Project Title**: Implementasi Algoritma Eclat untuk Analisis Pola Bundling Produk pada Toko Bangunan Menggunakan Laravel 6

**Key Components for Thesis**:
1. Literature Review - Algoritma Eclat & Market Basket Analysis
2. System Design - Architecture & Database Design
3. Implementation - Code & Algorithm Implementation
4. Testing & Validation - Unit Tests & Performance Benchmarks
5. Results & Analysis - Comparison & Performance Metrics
6. Conclusion - Findings & Recommendations

## 📄 License

MIT License - Open for academic & commercial use

## 👨‍💻 Author

Toko Bangunan System - Skripsi Project 2026

## 📞 Support

Untuk pertanyaan atau issue, silakan buat issue di repository atau hubungi developer.

---

**Happy Coding!** 🚀
