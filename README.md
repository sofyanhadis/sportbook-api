# SportBooking REST API

REST API berbasis Laravel untuk manajemen data lapangan olahraga (`courts`) dan pemesanan jadwal (`bookings`) dengan relasi *One-to-Many*.

## Fitur yang Diimplementasikan
- **CRUD Lengkap** menggunakan `Route::apiResource()` untuk entitas `courts` dan `bookings`.
- **API Resource & Relasi Kondisional** menggunakan `CourtResource` dan `BookingResource` dengan `whenLoaded()`.
- **Eager Loading & Pagination** menggunakan `with()` dan `paginate(10)` untuk mencegah *N+1 Query Problem*.
- **Validasi Input & HTTP Status Code** (`200 OK`, `201 Created`, `404 Not Found`, `422 Unprocessable Entity`).

## Cara Menjalankan Project
1. Clone repository ini:
   ```bash
   git clone <URL-REPOSITORY-KAMU>
   cd sportbooking-api
   ```
2. Install dependencies & salin file environment:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Konfigurasi database pada file `.env`, lalu jalankan migrasi beserta seeder:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

---

## Dokumentasi Endpoint & Pengujian

> **Catatan Pengujian:** Sertakan header `Accept: application/json` pada setiap request (Postman / Insomnia / Thunder Client).

### 1. Courts (Lapangan)

#### A. Ambil Semua Lapangan (Pagination + Eager Loading)
- **Method & URL:** `GET /api/courts?page=1`
- **Status Code:** `200 OK`
- **Contoh Response:**
  ```json
  {
      "data": [
          {
              "id": 1,
              "name": "Lapangan Futsal 1",
              "sport_type": "Futsal",
              "hourly_rate": 150000,
              "is_active": true,
              "bookings": [],
              "created_at": "2026-12-08 15:00:00"
          }
      ],
      "links": {
          "first": "[http://127.0.0.1:8000/api/courts?page=1](http://127.0.0.1:8000/api/courts?page=1)",
          "last": "[http://127.0.0.1:8000/api/courts?page=2](http://127.0.0.1:8000/api/courts?page=2)",
          "prev": null,
          "next": "[http://127.0.0.1:8000/api/courts?page=2](http://127.0.0.1:8000/api/courts?page=2)"
      },
      "meta": {
          "current_page": 1,
          "per_page": 10,
          "total": 15
      }
  }
  ```

#### B. Tambah Lapangan Baru
- **Method & URL:** `POST /api/courts`
- **Request Body:**
  ```json
  {
      "name": "Lapangan Badminton VIP",
      "sport_type": "Badminton",
      "hourly_rate": 100000,
      "is_active": true
  }
  ```
- **Status Code:** `201 Created`

#### C. Detail, Update & Hapus Lapangan
- `GET /api/courts/{id}` -> Menampilkan detail lapangan beserta relasi `bookings` (`200 OK` / `404 Not Found`).
- `PUT /api/courts/{id}` -> Memperbarui data lapangan (`200 OK`).
- `DELETE /api/courts/{id}` -> Menghapus data lapangan (`200 OK`).

---

### 2. Bookings (Pemesanan)

#### A. Ambil Semua Pemesanan (Pagination + Eager Loading)
- **Method & URL:** `GET /api/bookings?page=1`
- **Status Code:** `200 OK`
- **Contoh Response:**
  ```json
  {
      "data": [
          {
              "id": 1,
              "customer_name": "Andi Pratama",
              "customer_phone": "081234567890",
              "booking_date": "2026-12-15",
              "start_time": "19:00",
              "duration_hours": 2,
              "total_price": 300000,
              "status": "confirmed",
              "court": {
                  "id": 1,
                  "name": "Lapangan Futsal 1",
                  "sport_type": "Futsal",
                  "hourly_rate": 150000,
                  "is_active": true,
                  "created_at": "2026-12-08 15:00:00"
              },
              "created_at": "2026-12-08 15:05:00"
          }
      ],
      "links": { "..." },
      "meta": { "..." }
  }
  ```

#### B. Buat Pemesanan Baru
- **Method & URL:** `POST /api/bookings`
- **Request Body:**
  ```json
  {
      "court_id": 1,
      "customer_name": "Siti Aminah",
      "customer_phone": "089876543210",
      "booking_date": "2026-12-20",
      "start_time": "16:00",
      "duration_hours": 2,
      "status": "pending"
  }
  ```
- **Status Code:** `201 Created` (Nilai `total_price` dihitung otomatis dari `hourly_rate * duration_hours`).

#### C. Pengujian Validasi Gagal
- **Method & URL:** `POST /api/bookings`
- **Request Body (Contoh salah):**
  ```json
  {
      "court_id": 9999,
      "customer_name": "",
      "duration_hours": 0
  }
  ```
- **Status Code:** `422 Unprocessable Entity`
- **Contoh Response Error:**
  ```json
  {
      "message": "The selected court id is invalid. (and 5 more errors)",
      "errors": {
          "court_id": ["The selected court id is invalid."],
          "customer_name": ["The customer name field is required."],
          "duration_hours": ["The duration hours field must be at least 1."]
      }
  }
  ```

#### D. Detail, Update & Hapus Pemesanan
- `GET /api/bookings/{id}` -> Menampilkan detail booking beserta data `court` (`200 OK` / `404 Not Found`).
- `PUT /api/bookings/{id}` -> Memperbarui jadwal/status booking (`200 OK`).
- `DELETE /api/bookings/{id}` -> Menghapus data booking (`200 OK`).