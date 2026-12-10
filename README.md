# Tugas 1 & 2 Pemrograman Web Service — REST API Wilayah (City & District)

- **Nama:** Dira Desi Riani
- **NIM:** 24010110118

## Perhitungan Nomor Provinsi
- Rumus: `(dua digit terakhir NIM mod 38) + 1`
- Perhitungan: `(18 mod 38) + 1 = 18 + 1 = 19`
- **Provinsi:** Nusa Tenggara Timur (Kode Kemendagri: `53`, Kode Singkatan: `NTT`)

## Daftar Endpoint

### City (`/api/cities`)
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/api/cities` | Menampilkan daftar kota/kabupaten (paginasi 10, urut `code`) |
| `GET` | `/api/provinces/{province}/cities` | Menampilkan daftar kota/kabupaten dalam satu provinsi |
| `GET` | `/api/cities/{city}` | Menampilkan detail kota/kabupaten beserta data provinsi induk |
| `POST` | `/api/cities` | Menambahkan data kota/kabupaten baru |
| `PUT` / `PATCH` | `/api/cities/{city}` | Mengubah data kota/kabupaten (`PUT` wajib lengkap, `PATCH` sebagian) |
| `DELETE` | `/api/cities/{city}` | Menghapus kota/kabupaten (soft delete, status 409 jika masih memiliki kecamatan) |

### District (`/api/districts`)
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/api/districts` | Menampilkan daftar kecamatan (paginasi 10, urut `code`) |
| `GET` | `/api/cities/{city}/districts` | Menampilkan daftar kecamatan dalam satu kota/kabupaten |
| `GET` | `/api/districts/{district}` | Menampilkan detail kecamatan beserta data kota/kabupaten induk |
| `POST` | `/api/districts` | Menambahkan data kecamatan baru |
| `PUT` / `PATCH` | `/api/districts/{district}` | Mengubah data kecamatan (`PUT` wajib lengkap, `PATCH` sebagian) |
| `DELETE` | `/api/districts/{district}` | Menghapus kecamatan (soft delete) |