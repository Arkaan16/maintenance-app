Sistem Manajemen Aset - Dokumentasi Teknis
1. Ringkasan
Nama Modul: Manajemen Aset
Tujuan: Mengelola data master aset dan informasi terkait (lokasi, kategori, status, model/merek)
Pengguna: Admin dan Karyawan (read-only), dalam pembuatan aplikasi inifokus sederhana saja pengimplementasiaanya dengan konsep Model-View-Controller pada umumnya
2. Fitur Utama
Untuk Admin

Manajemen Pengguna

CRUD pengguna (Admin, Karyawan, Client)
Client: tidak punya akses login, hanya sebagai penanda kepemilikan aset


Manajemen Aset

CRUD aset dengan atribut: Tag Unik, Serial Number, Model/Merek, Status, Lokasi, Pengguna pemegang aset, Tanggal Pembelian, Gambar
QR Code Auto-Generate: Setiap aset baru otomatis mendapat QR code unik
QR code mengarah langsung ke halaman detail aset


Manajemen Data Master

CRUD Lokasi (contoh: Lantai 1, Ruang Server)
CRUD Kategori (contoh: Laptop, Printer, Server)
CRUD Status (contoh: Aktif, Dalam Perbaikan, Rusak, Dihapus)
CRUD Merek/Model (contoh: ThinkPad T480 - Lenovo)



Untuk Karyawan

View daftar semua aset
Pencarian aset (nama, tag, serial number)
Scan QR Code: Gunakan kamera untuk scan dan buka detail aset
View detail aset

3. Alur Pengguna Admin
Login → Dashboard (Statistik Aset) → Menu Management:
├─ Data Master (Lokasi, Kategori, Status, Merek/Model)
├─ Manajemen Pengguna
└─ Manajemen Aset (Input + Auto QR Code)
4. Database Schema
users
sqlCREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'karyawan', 'client') NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
locations
sqlCREATE TABLE locations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
categories
sqlCREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
asset_statuses
sqlCREATE TABLE asset_statuses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
manufacturers
sqlCREATE TABLE manufacturers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
models
sqlCREATE TABLE models (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    manufacturer_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (manufacturer_id) REFERENCES manufacturers(id) ON DELETE CASCADE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
assets
sqlCREATE TABLE assets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    asset_tag VARCHAR(255) NOT NULL UNIQUE,
    serial_number VARCHAR(255) NULL,
    purchase_date DATE NULL,
    image_path VARCHAR(255) NULL,
    model_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    location_id BIGINT UNSIGNED NOT NULL,
    status_id BIGINT UNSIGNED NOT NULL,
    assigned_to_user_id BIGINT UNSIGNED NULL,
    FOREIGN KEY (model_id) REFERENCES models(id),
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (location_id) REFERENCES locations(id),
    FOREIGN KEY (status_id) REFERENCES asset_statuses(id),
    FOREIGN KEY (assigned_to_user_id) REFERENCES users(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
5. Tech Stack

Backend: Laravel 12
Frontend: Tailwind CSS v4
Database: MySQL

6. Fitur Khusus

Auto-generate QR Code untuk setiap aset
Upload dan manage gambar aset
Search & filter aset
QR Code scanner (mobile-friendly)


🏢 BAGIAN 1: Manajemen Aset
Package khusus untuk modul Manajemen Aset:
bash# 1. QR Code Generator
composer require simplesoftwareio/simple-qrcode

# 2. Search & Filter Aset
composer require spatie/laravel-query-builder
Penjelasan:

simple-qrcode: Auto-generate QR code untuk setiap aset baru
laravel-query-builder: Filter & search aset (by tag, serial number, kategori, lokasi, dll)
laravel-medialibrary (sudah diinstall di Shared): Upload gambar aset

Frontend untuk QR Scanner:
Tambahkan di Blade template (untuk scan QR code via kamera):
html<!-- Tambahkan di layout atau halaman yang butuh scanner -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
Total Package Bagian 1:
bash# Shared (sudah diinstall)
✓ laravel/breeze
✓ spatie/laravel-permission  
✓ spatie/laravel-medialibrary

# Khusus Manajemen Aset
composer require simplesoftwareio/simple-qrcode
composer require spatie/laravel-query-builder