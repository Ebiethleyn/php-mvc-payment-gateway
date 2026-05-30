# CoreMVC Xendit Engine 🚀

[![PHP Version](https://img.shields.io/badge/php-%3E%3D%208.0-777bb4.svg?style=flat-square)](https://www.php.net/)
[![Framework](https://img.shields.io/badge/framework-custom%20mvc-orange.svg?style=flat-square)](https://github.com/)
[![Payment Gateway](https://img.shields.io/badge/payment%20gateway-xendit%20v2-blue.svg?style=flat-square)](https://xendit.co/)
[![License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)

**CoreMVC Xendit Engine** adalah sebuah *payment gateway engine* yang dibangun di atas framework MVC (*Model-View-Controller*) buatan sendiri menggunakan **Native PHP** tanpa ketergantungan framework pihak ketiga. Proyek ini mendemonstrasikan pemahaman mendalam mengenai arsitektur web fundamental, siklus hidup data (*data lifecycle*), routing server, keamanan basis data, serta integrasi pembayaran digital menggunakan **Xendit API v2**.

---

## 👨‍💻 Developer Profile

* **Nama:** Gabriel Daten Leyn
* **Role:** Full Stack Web Developer
* **Fokus Pengembangan:** Backend Architecture, MVC Design Pattern, Payment Gateway Integration
* **Tahun Pengembangan:** 2026

---

## 🎯 Fitur Utama

### 🏗️ Custom MVC Architecture

* Implementasi pola MVC secara mandiri tanpa framework.
* Single Entry Point menggunakan `index.php`.
* Routing berbasis OOP.
* Struktur kode modular dan mudah dikembangkan.

### 💳 Integrasi Xendit Invoice v2

* Integrasi langsung menggunakan PHP cURL Native.
* Pembuatan invoice otomatis.
* Mendukung:

  * QRIS
  * Virtual Account
  * E-Wallet
  * Retail Outlet

### 🔄 Webhook Synchronization

* Endpoint webhook siap produksi (*production-ready*).
* Sinkronisasi status pembayaran secara real-time.
* Otomatis memperbarui status transaksi di database lokal.

### 🔐 Secure Database Layer

* Menggunakan PDO (*PHP Data Objects*).
* Prepared Statement untuk mencegah SQL Injection.
* Database Wrapper terpusat.

### ⚙️ Environment Configuration

* Menggunakan file `.env`.
* Secret API Key tidak tersimpan di source code.
* Konfigurasi terpisah antara development dan production.

---

## 🏗️ Struktur Arsitektur Proyek

```text
CoreMVC-Xendit-Engine/
├── app/
│   ├── controllers/
│   │   └── Menangani HTTP Request & Business Logic
│   │
│   ├── models/
│   │   └── Interaksi Database
│   │
│   └── views/
│       └── Template UI
│
├── core/
│   ├── App.php
│   ├── Controller.php
│   └── Database.php
│
├── public/
│   ├── css/
│   └── index.php
│
├── .env
├── .env.example
└── .htaccess
```

### Penjelasan Struktur

| Folder/File           | Fungsi                               |
| --------------------- | ------------------------------------ |
| `app/controllers`     | Menangani request dan alur aplikasi  |
| `app/models`          | Mengelola data dan query database    |
| `app/views`           | Menampilkan antarmuka pengguna       |
| `core/App.php`        | Router dan URL parser                |
| `core/Controller.php` | Base controller                      |
| `core/Database.php`   | PDO wrapper dan database abstraction |
| `public/index.php`    | Bootstrap aplikasi                   |
| `.env`                | Konfigurasi sensitif                 |
| `.htaccess`           | URL rewriting                        |

---

## 🛠️ Prasyarat Sistem

Pastikan lingkungan pengembangan memenuhi spesifikasi berikut:

| Komponen       | Versi Minimum         |
| -------------- | --------------------- |
| PHP            | 8.0+                  |
| Apache         | mod_rewrite aktif     |
| MySQL          | 5.7+                  |
| Xendit Account | Sandbox / Development |

### PHP Extensions

Pastikan ekstensi berikut aktif:

```ini
extension=curl
extension=pdo_mysql
```

---

## 🚀 Panduan Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username_kamu/coremvc-xendit-engine.git

cd coremvc-xendit-engine
```

---

### 2. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Isi file `.env`:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=coremvc_xendit

XENDIT_SECRET_KEY=xnd_development_isi_dengan_key_kamu
```

---

### 3. Persiapan Database

Buat database baru:

```sql
CREATE DATABASE coremvc_xendit;
```

Kemudian jalankan query berikut:

```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) NOT NULL UNIQUE,
    product_name VARCHAR(255) NOT NULL,
    gross_amount INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    checkout_url TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);
```

---

### 4. Jalankan Aplikasi

Tempatkan folder proyek pada direktori web server:

#### Laragon

```text
C:/laragon/www/
```

#### XAMPP

```text
C:/xampp/htdocs/
```

Kemudian buka browser:

```text
http://localhost/CoreMVC-Xendit-Engine/
```

---

## 🧪 Alur Pengujian Transaksi

### 1. Buka Halaman Utama

Pengguna akan melihat katalog produk yang tersedia.

### 2. Klik "Beli Sekarang"

Sistem akan:

* Membuat data transaksi lokal.
* Mengirim request ke API Xendit.
* Membuat invoice pembayaran.
* Menyimpan status `PENDING`.

### 3. Klik "Bayar Sekarang"

Pengguna akan diarahkan ke halaman pembayaran resmi Xendit.

Metode pembayaran yang dapat diuji:

* QRIS
* GoPay
* ShopeePay
* Virtual Account
* Retail Outlet

### 4. Simulasikan Pembayaran

Lakukan pembayaran simulasi melalui dashboard sandbox Xendit.

### 5. Sinkronisasi Webhook

Setelah pembayaran berhasil:

* Xendit mengirim notifikasi webhook.
* Server menerima callback.
* Status transaksi diperbarui otomatis.
* Order berubah menjadi:

```text
PAID
```

---

## 🔄 Siklus Data Sistem

```text
User
 │
 ▼
Controller
 │
 ▼
Model
 │
 ▼
Database
 │
 ▼
Xendit API
 │
 ▼
Invoice URL
 │
 ▼
User Payment
 │
 ▼
Webhook Callback
 │
 ▼
Database Update
 │
 ▼
Order Completed
```

---

## 🔐 Keamanan yang Diimplementasikan

* Prepared Statements PDO
* Environment Variables (`.env`)
* URL Rewriting dengan `.htaccess`
* Separation of Concerns (MVC)
* Secret Key Isolation
* Input Validation Layer
* Database Abstraction Layer

---

## 📚 Tujuan Pembelajaran Proyek

Proyek ini dibuat untuk mendemonstrasikan kemampuan dalam:

* Native PHP OOP
* MVC Architecture
* REST API Integration
* Payment Gateway Development
* Database Design
* Secure Coding Practices
* Webhook Handling
* Software Engineering Fundamentals

---

## 📜 Lisensi

Proyek ini didistribusikan di bawah lisensi **MIT License**.

Anda bebas menggunakan, memodifikasi, dan mendistribusikan ulang proyek ini untuk keperluan edukasi maupun pengembangan portofolio.

---

## ❤️ Credit

Dikembangkan dengan penuh dedikasi oleh **Gabriel Daten Leyn** 🚀

**CoreMVC Xendit Engine**
Custom MVC Framework + Xendit Integration Project
