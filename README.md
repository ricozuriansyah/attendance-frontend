# 📘 Frontend Documentation – Attendance Frontend (API Consumer)

## 📑 Overview

Aplikasi **Attendance Frontend** adalah antarmuka pengguna untuk sistem absensi karyawan.
Dibangun dengan **CodeIgniter 3**, frontend ini **berkomunikasi dengan REST API** di `backend.tld:5000`.

---

## 🌐 API Integration

Semua data frontend ditarik melalui AJAX (jQuery / fetch) ke backend API.
Contoh konfigurasi base URL (misal di `application/config/config.php` atau JS):

```js
const API_BASE = "http://backend.tld:5000/api";
```

Contoh request fetch:

```js
// Ambil list employees
fetch(`${API_BASE}/employees`)
  .then(res => res.json())
  .then(data => console.log(data));
```

---

## 🖥️ Screenshots & Features

### 1️⃣ Dashboard

Menampilkan ringkasan jumlah karyawan, statistik absensi harian, serta status keterlambatan.
*Data ditarik dari `/api/attendances/logs?date=today` + `/api/employees`*

![Dashboard](Screenshots/Dashboard.png)

---

### 2️⃣ Employees

Halaman CRUD karyawan.
Semua aksi → call ke endpoint:

* `GET /employees` → list
* `POST /employees` → tambah
* `PUT /employees/{id}` → update
* `DELETE /employees/{id}` → hapus

![Employees](Screenshots/Employees.png)

---

### 3️⃣ Departments

Mengatur struktur departemen & aturan jam masuk/keluar.
API yang dipakai:

* `GET /departments`
* `POST /departments`
* `PUT /departments/{id}`
* `DELETE /departments/{id}`

![Departments](Screenshots/Departments.png)

---

### 4️⃣ Attendance

Digunakan karyawan untuk **clock in / clock out**.
API:

* `POST /attendances/clock-in`
* `PUT /attendances/clock-out`

![Attendance](Screenshots/Attendance.png)

---

### 5️⃣ Logs

Menampilkan **riwayat absensi** sebagai audit trail.
API:

* `GET /attendances/logs?date=YYYY-MM-DD`
* `GET /attendances/logs?date_from=...&date_to=...&departement_id=...`

![Logs](Screenshots/Logs.png)

---

## ⚙️ Tech Stack

* **Frontend**: CodeIgniter 3 (Views + jQuery / AJAX)
* **Backend**: CI3 REST API (`backend.tld:5000`)
* **Database**: MySQL (hanya di backend)
* **UI**: Bootstrap

---

## 🚀 Cara Menjalankan

1. Pastikan **backend API** (`backend.tld:5000`) sudah jalan.
2. Setup **frontend** di vhost (`http://localhost:5173`).
3. Pastikan config API URL di JS/frontend mengarah ke backend.
4. Buka di browser → semua data realtime ditarik dari backend.

---

## 📂 Struktur Project

```bash
attendance-frontend/
├── application/
│   ├── controllers/   # CI3 Controllers untuk halaman
│   ├── views/         # Blade-like Views (Dashboard, Employees, dll)
│   └── config/        # Config base_url & API base
├── public/            # assets (css, js, images)
├── Screenshots/       # dokumentasi screenshot
└── README.md
```

---

## ✅ Kesimpulan

Frontend CI3 ini **hanya konsumsi API** dari `backend.tld:5000`, jadi gak ada query langsung ke DB.
Struktur modular → gampang di-swap kalau nanti frontend diganti ke Vue/React.

---

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](./LICENSE)  
Copyright (c) 2025 **Rico Zuriansyah**
