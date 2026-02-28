# RESTO API Documentation

Base URL:
`http://localhost:8000/api`

## Authentication

### Register
- **POST** `/auth/register`
- Body (JSON):
```json
{
  "name": "Admin",
  "email": "admin@mail.com",
  "password": "123456"
}
```

### Login
- **POST** `/auth/login`
- Body (JSON):
```json
{
  "email": "admin@mail.com",
  "password": "123456"
}
```

### Logout *(butuh auth:sanctum)*
- **POST** `/auth/logout`

---

## Public Endpoints

### Menu List
- **GET** `/menu`

### Meja List
- **GET** `/meja`

### Buat Order
- **POST** `/order`
- Body (JSON):
```json
{
  "meja_id": 1,
  "metode_pesanan": "DI",
  "total_bayar": 50000,
  "tanggal_transaksi": "2026-01-01",
  "metode_pembayaran": "cash",
  "catatan": "tanpa sambal",
  "cart": [
    { "menu_id": 1, "jumlah": 2 },
    { "menu_id": 2, "jumlah": 1 }
  ]
}
```

---

## Protected Endpoints *(auth:sanctum)*

Resource endpoint berikut menggunakan standar Laravel `apiResource`:

### Menu
- GET `/menu`
- POST `/menu`
- GET `/menu/{id}`
- PUT/PATCH `/menu/{id}`
- DELETE `/menu/{id}`

### Users
- GET `/users`
- POST `/users`
- GET `/users/{id}`
- PUT/PATCH `/users/{id}`
- DELETE `/users/{id}`

### Kategori
- GET `/kategori`
- POST `/kategori`
- GET `/kategori/{id}`
- PUT/PATCH `/kategori/{id}`
- DELETE `/kategori/{id}`

### Transaksi
- GET `/transaksi`
- POST `/transaksi`
- GET `/transaksi/{id}`
- PUT/PATCH `/transaksi/{id}`
- DELETE `/transaksi/{id}`

### Detail Transaksi
- GET `/detail-transaksi`
- POST `/detail-transaksi`
- GET `/detail-transaksi/{id}`
- PUT/PATCH `/detail-transaksi/{id}`
- DELETE `/detail-transaksi/{id}`

### Stok Harian
- GET `/stokharian`
- POST `/stokharian`
- GET `/stokharian/{id}`
- PUT/PATCH `/stokharian/{id}`
- DELETE `/stokharian/{id}`

### Pegawai
- GET `/pegawai`
- POST `/pegawai`
- GET `/pegawai/{id}`
- PUT/PATCH `/pegawai/{id}`
- DELETE `/pegawai/{id}`

### Meja
- GET `/meja`
- POST `/meja`
- GET `/meja/{id}`
- PUT/PATCH `/meja/{id}`
- DELETE `/meja/{id}`

---

## Catatan
- Format request/response: JSON.
- Validasi field mengikuti masing-masing controller.
- Jika Sanctum belum aktif, endpoint group `auth:sanctum` tidak bisa diakses.
