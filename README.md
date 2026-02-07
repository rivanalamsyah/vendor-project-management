# Vendor Project Management System

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Production%20Ready-blue?style=for-the-badge)

> **Modern. Scalable. Comprehensive.**
> Sistem manajemen proyek vendor enterprise-grade untuk streamline kolaborasi, monitoring, dan pembayaran antara perusahaan dan vendor eksternal.

---

## 📋 Overview

**Vendor Project Management System** adalah solusi fullstack yang dirancang untuk mengatasi kompleksitas pengelolaan vendor dalam proyek berskala besar. Sistem ini menentralisasi seluruh siklus hidup proyek, mulai dari pengadaan (procurement), kontrak, milestone tracking, hingga manajemen pembayaran (invoicing).

Dibangun di atas fondasi **Laravel 12** yang modern dan menggunakan **PHP 8.2+**, aplikasi ini menawarkan performa tinggi, keamanan role-based access control (RBAC), dan antarmuka pengguna yang responsif.

### 🔑 Key Problems Solved

- **Fragmented Communication**: Menghilangkan ketergantungan pada email/spreadsheet dengan platform terpusat.
- **Opacity in Progress**: Memberikan visibilitas real-time terhadap status milestone dan risiko proyek.
- **Payment Bottlenecks**: Mempercepat siklus procure-to-pay dengan manajemen invoice digital.
- **Vendor Performance Tracking**: Memonitor kinerja vendor melalui sistem evaluasi berbasis data.

---

## 🚀 Fitur Utama

### 🛠️ Core Modules

- **User Authentication**: Sistem login/register aman dengan verifikasi email dan "Forgot Password" flow.
- **Role-Based Access Control (RBAC)**: Hak akses granular menggunakan `spatie/laravel-permission`.

### 👨‍💼 Project Management (PM)

- **Dashboard PM**: Monitoring budget, milestone aktif, dan risiko kritis.
- **Project Tracking**: Manajemen siklus hidup proyek (Initiation, Planning, Execution, Closing).
- **Milestone & Risk Management**: Pelacakan deliverable dan mitigasi risiko proaktif.

### 💰 Finance & Procurement

- **Invoice Management**: Pembuatan, review, approval, dan pembayaran invoice.
- **Financial Dashboard**: Visualisasi cash flow, pending payables, dan budget variance.
- **Contract Management**: Penyimpanan dan pelacakan kontrak vendor digital.
- **RFQ System**: Manajemen Request for Quotation untuk seleksi vendor transparan.

### 🏢 Vendor Portal

- **Dashboard Vendor**: Akses mandiri untuk melihat kontrak aktif dan peluang bidding.
- **Self-Service Invoicing**: Vendor dapat mengajukan invoice langsung melalui portal.
- **Document Management**: Upload dan manajemen dokumen legalitas/admin.

---

## 🏗️ Architecture & Tech Stack

### Backend Stack

- **Framework**: Laravel 12.0
- **Language**: PHP 8.2+
- **Database**: MySQL / MariaDB
- **Auth**: Laravel Sanctum & Fortify
- **Permissions**: Spatie Laravel Permissions

### Frontend Stack

- **Styling**: Tailwind CSS v4.0
- **Build Tool**: Vite v7
- **Interactivity**: Alpine.js & Livewire 3.7
- **Charts**: Chart.js for Analytics
- **Icons**: FontAwesome 7

### Design Patterns

- **Service-Repository Pattern**: Memisahkan bisnis logic (Service) dari data access (Repository) untuk maintainability.
- **Blade Component Architecture**: Penggunaan komponen UI reusable untuk konsistensi desain.

---

## 📂 Struktur Folder

```text
manajemen-proyek-vendor/
├── app/
│   ├── Application/         # Business Logic Domains
│   │   ├── Dashboard/Services/
│   │   └── Projects/Services/
│   ├── Http/Controllers/    # Request Handling
│   ├── Models/              # Eloquent Models
│   ├── Repositories/        # Data Access Layer
│   └── Policies/            # Authorization Logic
├── database/
│   ├── migrations/          # Database Schema
│   └── seeders/             # Dummy Data & Init Setup
├── resources/
│   ├── css/                 # Tailwind Config
│   └── views/               # Blade Templates
│       ├── auth/            # Authentication Pages
│       ├── dashboard/       # Role-specific Dashboards
│       └── layouts/         # Master Layouts
└── routes/                  # Route Definitions (web.php, api.php)
```

---

## 🗄️ Database Schema Overview

Sistem menggunakan skema relasional yang kuat dengan integritas referensial penuh:

- **Users & Roles**: `users`, `roles`, `permissions`, `model_has_roles`
- **Core Entities**: `vendors`, `projects`
- **Operational Data**: `contracts`, `rfqs`, `invoices`
- **Tracking**: `project_milestones`, `project_risks`, `audit_logs`

---

## ⚡ Installation Guide

Ikuti langkah berikut untuk menjalankan project di environment lokal Anda.

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL

### 1. Clone Repository

```bash
git clone https://github.com/rivanalamsyah/vendor-project-management.git
cd vendor-project-management
```

### 2. Install Dependencies

```bash
# Backend Dependencies
composer install

# Frontend Dependencies
npm install
```

### 3. Environment Configuration

Copy file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database.

```bash
cp .env.example .env
php artisan key:generate
```

**Konfigurasi Database (.env):**

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Database Setup

Jalankan migrasi dan seeder untuk membuat tabel dan data dummy awal.

```bash
php artisan migrate:fresh --seed
```

> **Note**: Command ini akan membuat data user default untuk testing.

### 5. Run Application

```bash
# Terminal 1: Run Laravel Server
php artisan serve

# Terminal 2: Run Vite (Frontend)
npm run dev
```

Akses aplikasi di: `http://localhost:8000`

---

## 🔐 Default Credentials

Gunakan akun berikut untuk login dan menguji sistem sesuai role masing-masing.

| Role                | Email                 | Password   |
| :------------------ | :-------------------- | :--------- |
| **Super Admin**     | `superadmin@app.com`  | `password` |
| **Project Manager** | `pm@app.com`          | `password` |
| **Finance Manager** | `finance@app.com`     | `password` |
| **Procurement**     | `procurement@app.com` | `password` |
| **Vendor**          | `vendor@app.com`      | `password` |
| **Auditor**         | `auditor@app.com`     | `password` |

---

## 🛡️ Security Implementation

- **Data Protection**: Semua password di-hash menggunakan Bcrypt.
- **CSRF Protection**: Token validasi pada setiap form submission.
- **Roles & Permissions**: Middleware protection pada setiap route dan controller action `authorize()`.
- **Input Validation**: `FormRequest` classes untuk memvalidasi data masuk dan mencegah SQL Injection.

---

## 🧪 Testing

Jalankan test suite untuk memastikan integritas sistem.

```bash
php artisan test
```

---

## 🚀 Roadmap Future Improvements

- [ ] **Notification System**: Email & Real-time in-app notifications.
- [ ] **Mobile App**: Versi mobile (Flutter/React Native) untuk Vendor.
- [ ] **AI Forecasting**: Prediksi budget variance menggunakan Machine Learning.
- [ ] **Integration**: Webhook integration dengan SAP / Netsuite.

---

## 📄 License

Project ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Author & Contact

Dikembangkan dengan standar profesional tinggi oleh:

**Rivan Alamsyah**  
_Fullstack Laravel Developer_

- 🐙 **GitHub**: [rivanalamsyah](https://github.com/rivanalamsyah)
- 📧 **Email**: alamsyahrivan14@gmail.com
- 📱 **WhatsApp**: 0855-9114-2923

---

_Dibuat untuk kebutuhan Enterprise Project Management. 2026. All Rights Reserved._
