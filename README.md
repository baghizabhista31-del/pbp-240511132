# LKP 4A — Back-End dengan Express.js

## Identitas
- **Nama:** Baghiz abhista aisal
- **NIM:** 240511132
- **Mata Kuliah:** Pemrograman Berbasis Platform

## Cara Menjalankan
1. `npm install`
2. `npm start`
3. Buka `http://localhost:3000`

## Endpoint API

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/` | Cek server |
| GET | `/api/mahasiswa` | Ambil semua data |
| GET | `/api/mahasiswa/:id` | Ambil data by ID |
| POST | `/api/mahasiswa` | Tambah data |
| PUT | `/api/mahasiswa/:id` | Ubah data |
| DELETE | `/api/mahasiswa/:id` | Hapus data |

## Contoh Body POST/PUT
```json
{
  "nama": "baghiz abhista aisal",
  "nim": "240511132"
}
