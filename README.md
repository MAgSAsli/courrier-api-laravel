# Courier API

REST API sederhana untuk master data kurir menggunakan Laravel 12.

## Requirements

- PHP 8.2+
- Composer
- SQLite, MySQL, atau database lain yang didukung Laravel

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Secara default project ini siap memakai SQLite di `database/database.sqlite`.

## Courier Fields

Tabel `couriers` menyimpan:

- `name`
- `email`
- `phone_number`
- `vehicle_type`: `motorcycle`, `car`, `bicycle`, atau `van`
- `vehicle_plate_number`
- `level`: integer 1 sampai 5
- `service_area`
- `joined_at`
- `is_active`
- `created_at` dan `updated_at`

## Endpoints

Base path: `/api/couriers`

| Method | Path | Description |
| --- | --- | --- |
| GET | `/api/couriers` | List kurir dengan pagination, search, filter, dan sorting |
| POST | `/api/couriers` | Membuat kurir baru |
| GET | `/api/couriers/{id}` | Detail kurir |
| PUT/PATCH | `/api/couriers/{id}` | Update kurir |
| DELETE | `/api/couriers/{id}` | Hapus kurir |

## List Query

Contoh:

```http
GET /api/couriers?search=budi+agung&level=2,3&sort=registered_at&per_page=10
```

Parameter:

- `search`: mencari setiap kata pada nama kurir. `budi agung` dapat match `Budiono Hadi Agung`.
- `level`: filter level dengan comma-separated value, misalnya `2,3`.
- `sort`: default `name`. Gunakan `registered_at` atau `created_at` untuk urut berdasarkan tanggal didaftarkan.
- `direction`: `asc` atau `desc`. Default `asc` untuk nama dan `desc` untuk tanggal didaftarkan.
- `per_page`: jumlah data per halaman, 1 sampai 100. Default 15.
- `page`: halaman pagination.

## Example Payload

```json
{
  "name": "Budi Agung",
  "email": "budi.agung@example.test",
  "phone_number": "+6281234567890",
  "vehicle_type": "motorcycle",
  "vehicle_plate_number": "B 1234 AG",
  "level": 3,
  "service_area": "Jakarta Selatan",
  "joined_at": "2026-05-23",
  "is_active": true
}
```

## Tests

```bash
php artisan test
```

Feature tests mencakup pagination, default sort by name, sort by registration date, search multi-kata, filter level 2/3, validasi store/update, persistensi database, show, dan destroy.
