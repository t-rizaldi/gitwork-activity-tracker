# PRODUCT REQUIREMENT DOCUMENT (PRD)

**Project Name:** GitWork Activity Tracker  
**Tech Stack:** Laravel 13, Livewire 4, Tailwind CSS, jQuery, Flatpickr, SweetAlert2  
**Target User:** Single Admin (Personal Owner) & Public Visitors (Clients / Managers)  
**Document Version:** 1.1 (Final Specs - Markdown Edition)  
**Last Updated:** July 2026  

---

## 1. Executive Summary & Product Vision

### 1.1 Overview
**GitWork Activity Tracker** adalah aplikasi pencatatan log pekerjaan harian berbasis web yang mengintegrasikan riwayat *commit* dari GitHub secara otomatis ke dalam tampilan *daily activity feeds*. Aplikasi ini dirancang untuk mengeliminasi pekerjaan repetitif berupa pencatatan *timesheet* / laporan harian manual bagi pengembang perangkat lunak.

### 1.2 Core Objectives
* **Automated Activity Logging:** Menarik *commit* dari repositori GitHub publik/privat milik Admin maupun repositori *contributor* secara berkala.
* **Dual-Access Level:** Menampilkan dashboard publik yang dapat diakses siapa saja tanpa autentikasi, serta menyembunyikan area administrasi & konfigurasi di balik pintu masuk Admin terotentikasi.
* **Manual Override & Flexibility:** Memungkinkan Admin menambah pekerjaan non-coding (meeting, sliced UI, deployment) serta merapikan pesan *commit* yang terlalu teknis/abstrak menjadi kalimat laporan yang profesional.
* **Multi-Format Export & Sharing:** Menyediakan generator format pesan chat WhatsApp cepat (sekali klik copy) serta ekspor dokumen PDF dan Excel (.xlsx).

---

## 2. Target User & Access Matrix

Sistem membedakan dua tingkat akses utama tanpa menggunakan kompleksitas role-permission berlebihan:

| Modul / Fitur | Public Visitor (Guest) | Admin / Owner |
| :--- | :---: | :---: |
| View Activity Dashboard & Feeds | ✅ Ya | ✅ Ya |
| Filter berdasarkan Tanggal / Proyek / Status | ✅ Ya | ✅ Ya |
| View Commit Details (Hash, Branch, Diff Link) | ✅ Ya | ✅ Ya |
| Copy Text Format WhatsApp | ✅ Ya | ✅ Ya |
| Export Report (PDF / Excel) | ✅ Ya | ✅ Ya |
| Management Repositori (Add / Delete Repo) | ❌ Tidak | ✅ Ya |
| Manual Activity Entry (Tambah Aktivitas) | ❌ Tidak | ✅ Ya |
| Edit / Delete Activity & Commit Message Override | ❌ Tidak | ✅ Ya |
| Change Activity Status (Selesai / In Progress) | ❌ Tidak | ✅ Ya |
| System Settings & GitHub API Token Config | ❌ Tidak | ✅ Ya |
| Force Manual Sync GitHub | ❌ Tidak | ✅ Ya |

---

## 3. Tech Stack & Library Specifications

### 3.1 Backend Architecture
* **Framework:** Laravel 13 (PHP 8.3+)
* **Database:** PostgreSQL
* **HTTP Client:** Built-in Laravel `Http::withToken()` / `Saloon` untuk mengonsumsi GitHub REST API v3.
* **PDF Generator:** `spatie/laravel-pdf` (menggunakan Node/Chromium atau WeasyPrint wrapper).
* **Excel Generator:** `maatwebsite/excel` (Laravel Excel) untuk manipulasi spreadsheet.

### 3.2 Frontend & UI Stack
* **CSS Framework:** Tailwind CSS v3 / v4 (Utility-first styling).
* **Reactivity Engine:** Livewire 4 (Handling state, dynamic filter, modal UI, dan real-time updates tanpa SPA complexity).
* **JavaScript Libraries & Plugins:**
  * **jQuery (v3.7+):** Penanganan DOM utility ringan, integrasi plugin legacy, dan penanganan event clipboard cepat.
  * **Flatpickr:** Plugin JavaScript datepicker untuk filter tanggal harian dan *range picker* rentang waktu laporan.
  * **SweetAlert2:** Modal konfirmasi cantik untuk aksi sensitif (hapus log, sync manual, hapus repo) dan notifikasi *toast success/error*.
  * **Clipboard API / AlpineJS / jQuery:** Untuk penanganan tombol "One-click Copy" format WhatsApp.

---

## 4. GitHub API Integration Architecture

### 4.1 Token & Scope
* Sistem menggunakan **GitHub Personal Access Token (PAT)** atau **Fine-grained Token** yang terdaftar di akun Admin.
* Scope wajib: `repo` (Membaca repositori publik dan privat tempat Admin berstatus sebagai *Owner* maupun *Contributor*).
* Token disimpan terenkripsi di database menggunakan fitur `Crypt::encryptString()` Laravel.

### 4.2 Contributor Filtering Algorithm
Saat sistem melakukan penarikan *commit* pada repositori yang terdaftar, API call wajib menyertakan filter parameter `author`:

```http
GET https://api.github.com/repos/{owner}/{repo}/commits?author={github_username}&since={last_synced_at}
```

* **Tujuan:** Memastikan bahwa jika Admin diikutsertakan dalam proyek tim besar sebagai *contributor*, **hanya commit buatan Admin** yang ditarik dan dikonversi menjadi log pekerjaan.

### 4.3 Sync Engine (Hybrid Strategy)
1. **Scheduled Sync (Laravel Scheduler):**
   * Cron Job mengeksekusi Artisan Command `php artisan github:sync-commits` setiap jam.
   * Menggunakan timestamp `last_synced_at` per repositori untuk mempercepat response time dan menghemat kuota *GitHub Rate Limit* (5,000 req/hour).
2. **Manual Force Sync:**
   * Tombol "Sync Now" di Dashboard Admin untuk memicu penarikan *commit* instan via Livewire action.

---

## 5. Functional Requirements (FR)

### FR-01: Public Activity Feed Component
* **Kebutuhan:** Menampilkan feed aktivitas harian secara terurut dari tanggal terbaru.
* **Struktur Tampilan:**
  $$\text{Tanggal (misal: Selasa, 24 Feb 2026)} \longrightarrow \text{Proyek / Repositori} \longrightarrow \text{Daftar Pekerjaan + Badge Status}$$
* **Livewire Reactivity:** Saat tanggal diubah via Flatpickr, feed langsung memperbarui data tanpa re-page load.

### FR-02: Commit Detail Modal
* **Kebutuhan:** Setiap aktivitas berbasis Git memiliki ikon GitHub. Ketika diklik, modal SweetAlert2 / Alpine Modal muncul menampilkan:
  * Commit Hash (Singkat & Full)
  * Branch Name (misal: `main`, `feature/payment-gateway`)
  * Commit Message Asli vs Kustom Teks
  * Waktu Commit
  * Direct Link URL ke GitHub Commit Diff page.

### FR-03: Repository Management (Admin)
* **Kebutuhan:** Admin dapat mendaftarkan repo dengan format `owner/repository-name`.
* **Validasi:** Sistem melakukan ping API ke GitHub untuk memverifikasi ketersediaan repo dan izin akses token sebelum menyimpan ke database.
* **Alias Name:** Admin dapat memberikan *Display Name* (misal: `RS Vina - SIMRS`) agar nama proyek di laporan terlihat lebih humanis dibandingkan nama repo teknis (`vina-simrs-fe`).

### FR-04: Manual Activity Logging (Admin)
* **Kebutuhan:** Admin dapat menambahkan aktivitas non-Git (meeting, riset, diskusi, testing server) pada tanggal manapun.
* **Fields:** Tanggal, Pilih Proyek/Repo, Judul Aktivitas, Status Pekerjaan (*Selesai*, *Dalam Proses*, *Pending*).

### FR-05: Activity Override & Management (Admin)
* **Kebutuhan:** Admin dapat mengedit judul aktivitas yang berasal dari *commit message* (karena seringkali pesan commit terlalu singkat/abstrak seperti `"fix bug"` atau `"wip"`).
* **Soft Delete / Hide:** Admin dapat menyembunyikan commit acak yang tidak ingin ditampilkan di dashboard publik.

### FR-06: WhatsApp Formatter Engine
* **Kebutuhan:** Komponen khusus yang mengubah log aktivitas pada tanggal terpilih menjadi format teks chat WhatsApp sederhana.
* **Contoh Format Output Teks:**

```text
Selasa, 24 Feb 2026
RS Vina - SIMRS
1. Form Asesmen Poli - Selesai
2. Update WS Antrol Statis - Selesai
3. Form Refraksi Mata - Dalam Proses

Internal Core System
1. Integrasi API GitHub & Migration Database - Selesai
```

* **Interaksi UI:** Klik tombol "Copy WA Format", sistem memunculkan toast notifikasi SweetAlert2 `"Teks berhasil disalin ke clipboard!"`.

### FR-07: Report Export Engine (PDF & Excel)
* **PDF Export:** Menggunakan layout HTML/Blade yang bersih dengan *header/footer* profesional, diringkas per rentang tanggal.
* **Excel Export:** Menyediakan file `.xlsx` terstruktur dengan kolom: Tanggal, Nama Proyek, Sumber (Git/Manual), Teks Aktivitas, Status, dan Link Commit.

---

## 6. Database Schema Design

### 6.1 Entity Relationship Diagram (ERD) Overview

```
+-------------------+       +-----------------------+
|       users       |       |     repositories      |
+-------------------+       +-----------------------+
| id                |       | id                    |
| name              |       | full_name (owner/repo)|
| email             |       | display_name (Alias)  |
| password          |       | description           |
| github_username   |       | is_active (boolean)   |
| github_token (enc)|       | last_synced_at        |
+-------------------+       +-----------------------+
                                        |
                                        | 1
                                        |
                                        | N
                            +-----------------------+
                            |      activities       |
                            +-----------------------+
                            | id                    |
                            | repository_id (null)  |
                            | log_date (date)       |
                            | title                 |
                            | source_type (git/man) |
                            | status (enum)         |
                            | is_visible (boolean)  |
                            +-----------------------+
                                        |
                                        | 1
                                        |
                                        | 1 (Optional)
                            +-----------------------+
                            |    github_commits     |
                            +-----------------------+
                            | id                    |
                            | activity_id           |
                            | commit_hash           |
                            | branch                |
                            | committed_at          |
                            | github_url            |
                            +-----------------------+
```

### 6.2 Table Definitions

#### `users`
* `id` (BigInt, PK)
* `name` (String)
* `email` (String, Unique)
* `password` (String)
* `github_username` (String, Nullable)
* `github_token` (Text, Nullable, Encrypted)
* `created_at` / `updated_at`

#### `repositories`
* `id` (BigInt, PK)
* `full_name` (String) — contoh: `organization/simrs-app`
* `display_name` (String) — contoh: `RS Vina - SIMRS`
* `is_active` (Boolean, Default: true)
* `last_synced_at` (Timestamp, Nullable)
* `created_at` / `updated_at`

#### `activities`
* `id` (BigInt, PK)
* `repository_id` (BigInt, FK ke `repositories`, Nullable jika proyek manual murni)
* `log_date` (Date) — Tanggal pekerjaan dilakukan
* `title` (Text) — Deskripsi pekerjaan yang tampil di dashboard
* `source_type` (Enum: `'github'`, `'manual'`)
* `status` (Enum: `'Selesai'`, `'Dalam Proses'`, `'Pending'`)
* `is_visible` (Boolean, Default: true)
* `created_at` / `updated_at`

#### `github_commits`
* `id` (BigInt, PK)
* `activity_id` (BigInt, FK ke `activities`, On Delete Cascade)
* `commit_hash` (String, Unique)
* `branch` (String)
* `author_name` (String)
* `author_email` (String)
* `committed_at` (Timestamp)
* `github_url` (Text)

---

## 7. UI/UX & Plugin Integration Specs

### 7.1 Integration Points

1. **Flatpickr DatePicker Integration:**
   * Diinisialisasi via JS/jQuery pada input elemen tanggal di Livewire component.
   * Konfigurasi mode: `range` untuk halaman ekspor laporan, dan mode `single` untuk filter dashboard harian.

2. **SweetAlert2 Use Cases:**
   * **Deletion Warning:** `Swal.fire()` dipicu sebelum Admin menghapus repo atau item aktivitas manual.
   * **Sync Progress Indicator:** `Swal.showLoading()` muncul saat tombol "Force Sync GitHub" ditekan hingga respon API selesai.
   * **Copy Toast:** Toast melayang di pojok kanan atas saat teks WhatsApp tersalin.

3. **jQuery & Clipboard API:**
   * Digunakan untuk *listening event* klik tombol `.btn-copy-wa` lalu mengambil isi *data-text* dari komponen Livewire untuk disalin ke `navigator.clipboard.writeText()`.

---

## 8. Non-Functional Requirements (NFR)

1. **Performance:**
   * Menggunakan *eager loading* Eloquent (`Activity::with(['repository', 'githubCommit'])`) untuk mencegah masalah *N+1 Query*.
   * Dashboard publik wajib merender halaman di bawah **250ms**.
2. **Security:**
   * Token GitHub disembunyikan sepenuhnya dari layer frontend/HTML response.
   * Middleware `auth` membatasi seluruh rute yang mengubah data (`POST`, `PUT`, `DELETE`, `PATCH`).
3. **API Rate Limit Safety:**
   * Penarikan commit menggunakan interval timestamp `since` berbasis kolom `last_synced_at` agar tidak menarik ulang puluhan commit lama yang sudah ada di database.

---

## 9. Implementation Milestones

* **Phase 1: Environment & Setup (1-2 Hari)**
  * Install Laravel 13, Livewire 4, Tailwind CSS, Setup Auth Admin.
  * Migrasi Database ERD.
* **Phase 2: GitHub API Core Engine (2-3 Hari)**
  * Pembuatan Service Class `GitHubSyncService`.
  * Penanganan token encryption & penarikan commit terfilter `author`.
  * Implementasi Laravel Scheduler Cron Job.
* **Phase 3: Livewire Feed & Dashboard (2-3 Hari)**
  * Dashboard Feed Publik (Group by Date & Repository).
  * Modal Commit Detail & Filter Flatpickr.
  * Form CRUD Admin & Activity Override.
* **Phase 4: WhatsApp Formatter & Export Engine (2 Hari)**
  * Teks generator format WhatsApp + jQuery Copy Clipboard.
  * Spatie PDF & Laravel Excel Export.
  * Refinement UI dengan SweetAlert2.
