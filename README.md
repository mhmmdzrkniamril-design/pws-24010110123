# Tugas Pemrograman Web Service

Nama : Muhammad Zarkani Amril
NIM  : 24010110123

## Penentuan Provinsi
Dua digit terakhir NIM = 23
23 mod 38 = 23
23 + 1 = 24 → Kalimantan Utara

## Endpoint City
- GET /api/cities
- GET /api/provinces/{id}/cities
- GET /api/cities/{id}
- POST /api/cities
- PUT/PATCH /api/cities/{id}
- DELETE /api/cities/{id} (409 jika masih punya kecamatan)

## Endpoint District
- GET /api/districts
- GET /api/cities/{id}/districts
- GET /api/districts/{id}
- POST /api/districts
- PUT/PATCH /api/districts/{id}
- DELETE /api/districts/{id}