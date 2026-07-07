# Seminar Kampus — Backend Laravel 11 API

## Persyaratan Sistem

| Kebutuhan | Versi Minimum |
|-----------|--------------|
| PHP       | 8.2+         |
| MySQL     | 8.0+         |
| Composer  | 2.x          |
| Laravel   | 11.x         |

---

## Langkah Instalasi

### 1. Clone / Salin Project
```bash
# Masuk ke folder project
cd seminar-backend
```

### 2. Install Dependency
```bash
composer install
```

### 3. Setup Environment
```bash
# Salin file env
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`, sesuaikan:
```env
DB_DATABASE=db-uas-ppb-c050424023
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di MySQL:
```sql
CREATE DATABASE seminar_kampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan Migration & Seeder
```bash
# Jalankan migration
php artisan migrate

# Jalankan seeder (data awal)
php artisan db:seed

# Atau sekaligus (fresh + seed)
php artisan migrate:fresh --seed
```

### 6. Buat Storage Link (untuk upload file)
```bash
php artisan storage:link
```

### 7. Jalankan Server
```bash
php artisan serve
```

Server berjalan di: `http://localhost:8000`

---

## Akun Default Setelah Seeder

| Role      | Email                            | Password |
|-----------|----------------------------------|----------|
| Admin     | admin@seminar.ac.id              | password |
| Panitia 1 | panitia.tekno@seminar.ac.id      | password |
| Panitia 2 | panitia.bisnis@seminar.ac.id     | password |
| Panitia 3 | panitia.kesehatan@seminar.ac.id  | password |
| Mahasiswa | budi@student.ac.id               | password |

---

## Struktur Folder

```
seminar-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── ProfileController.php
│   │   │       ├── SeminarController.php
│   │   │       ├── RegistrationController.php
│   │   │       ├── NotificationController.php
│   │   │       ├── Admin/
│   │   │       │   ├── AdminUserController.php
│   │   │       │   ├── AdminSeminarController.php
│   │   │       │   ├── AdminRegistrationController.php
│   │   │       │   ├── AdminStatisticController.php
│   │   │       │   └── AdminReportController.php
│   │   │       └── Panitia/
│   │   │           ├── PanitiaSeminarController.php
│   │   │           └── PanitiaRegistrationController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/
│   │       ├── Auth/
│   │       │   ├── LoginRequest.php
│   │       │   ├── RegisterRequest.php
│   │       │   ├── UpdateProfileRequest.php
│   │       │   └── UpdatePasswordRequest.php
│   │       ├── Seminar/
│   │       │   ├── StoreSeminarRequest.php
│   │       │   └── UpdateSeminarRequest.php
│   │       ├── Registration/
│   │       │   └── StoreRegistrationRequest.php
│   │       └── Admin/
│   │           ├── StoreUserRequest.php
│   │           └── UpdateUserRequest.php
│   └── Models/
│       ├── User.php
│       ├── Seminar.php
│       ├── Registration.php
│       └── Notification.php
├── bootstrap/
│   └── app.php
├── config/
│   ├── cors.php
│   └── sanctum.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_personal_access_tokens_table.php
│   │   ├── 2024_01_01_000003_create_seminars_table.php
│   │   ├── 2024_01_01_000004_create_registrations_table.php
│   │   └── 2024_01_01_000005_create_notifications_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── SeminarSeeder.php
│       └── RegistrationSeeder.php
├── routes/
│   └── api.php
├── .env.example
├── composer.json
└── README.md
```

---

## Endpoint API Ringkasan

### Public (Tanpa Auth)
| Method | Endpoint          | Deskripsi         |
|--------|-------------------|-------------------|
| POST   | /api/register     | Daftar mahasiswa  |
| POST   | /api/login        | Login semua role  |
| GET    | /api/seminars     | Daftar seminar    |
| GET    | /api/seminars/{id}| Detail seminar    |

### Auth (Bearer Token)
| Method | Endpoint                          | Role         |
|--------|-----------------------------------|--------------|
| POST   | /api/logout                       | Semua        |
| GET    | /api/profile                      | Semua        |
| PUT    | /api/profile                      | Semua        |
| PUT    | /api/profile/password             | Semua        |
| GET    | /api/notifications                | Semua        |
| POST   | /api/registrations                | Mahasiswa    |
| GET    | /api/registrations                | Mahasiswa    |
| DELETE | /api/registrations/{id}           | Mahasiswa    |
| GET    | /api/panitia/seminars             | Panitia      |
| POST   | /api/panitia/seminars             | Panitia      |
| PUT    | /api/panitia/registrations/{id}/approve | Panitia |
| PUT    | /api/panitia/registrations/{id}/reject  | Panitia |
| GET    | /api/admin/users                  | Admin        |
| GET    | /api/admin/statistics             | Admin        |
| GET    | /api/admin/reports/seminars       | Admin        |

---

## Testing dengan Postman / Insomnia

1. **Login** → Dapatkan token
2. Set header: `Authorization: Bearer {token}`
3. Set header: `Accept: application/json`
4. Untuk upload file: gunakan `Content-Type: multipart/form-data`

---

## Troubleshooting

**Error: SQLSTATE[42S02] Table not found**
```bash
php artisan migrate
```

**Error: No such file or directory (storage)**
```bash
php artisan storage:link
```

**Error 401 Unauthenticated**
- Pastikan token dikirim di header: `Authorization: Bearer <token>`
- Pastikan header `Accept: application/json` ada

**Error 403 Forbidden**
- Role user tidak sesuai dengan endpoint yang diakses

**Error: Class not found setelah tambah file**
```bash
composer dump-autoload
```
