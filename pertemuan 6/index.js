// ============================================
// PERTEMUAN 6 - Back-End dengan Express.js
// LKP 4A - CRUD Sederhana (In-Memory)
// ============================================

const express = require('express');
const app = express();
const PORT = 3000;

// Middleware untuk parsing body JSON
app.use(express.json());

// --------------------------------------------
// Data sementara (in-memory) sebagai simulasi database
// --------------------------------------------
let mahasiswa = [
  { id: 1, nama: 'Budi Santoso', nim: '2021001' },
  { id: 2, nama: 'Siti Aminah', nim: '2021002' }
];

// --------------------------------------------
// Route Dasar
// --------------------------------------------
app.get('/', (req, res) => {
  res.send('Hello, Express.js! Server berjalan dengan baik.');
});

// --------------------------------------------
// READ — Ambil semua data mahasiswa
// GET /api/mahasiswa
// --------------------------------------------
app.get('/api/mahasiswa', (req, res) => {
  res.json({
    success: true,
    total: mahasiswa.length,
    data: mahasiswa
  });
});

// --------------------------------------------
// READ — Ambil data mahasiswa berdasarkan ID
// GET /api/mahasiswa/:id
// --------------------------------------------
app.get('/api/mahasiswa/:id', (req, res) => {
  const id = parseInt(req.params.id);
  const data = mahasiswa.find((m) => m.id === id);

  if (!data) {
    return res.status(404).json({
      success: false,
      message: 'Data mahasiswa tidak ditemukan'
    });
  }

  res.json({ success: true, data });
});

// --------------------------------------------
// CREATE — Tambah data mahasiswa baru
// POST /api/mahasiswa
// Body: { "nama": "...", "nim": "..." }
// --------------------------------------------
app.post('/api/mahasiswa', (req, res) => {
  const { nama, nim } = req.body;

  // Validasi input
  if (!nama || !nim) {
    return res.status(400).json({
      success: false,
      message: 'Field "nama" dan "nim" wajib diisi'
    });
  }

  const idBaru = mahasiswa.length > 0
    ? Math.max(...mahasiswa.map((m) => m.id)) + 1
    : 1;

  const dataBaru = { id: idBaru, nama, nim };
  mahasiswa.push(dataBaru);

  res.status(201).json({
    success: true,
    message: 'Data berhasil ditambahkan',
    data: dataBaru
  });
});

// --------------------------------------------
// UPDATE — Ubah data mahasiswa berdasarkan ID
// PUT /api/mahasiswa/:id
// --------------------------------------------
app.put('/api/mahasiswa/:id', (req, res) => {
  const id = parseInt(req.params.id);
  const data = mahasiswa.find((m) => m.id === id);

  if (!data) {
    return res.status(404).json({
      success: false,
      message: 'Data mahasiswa tidak ditemukan'
    });
  }

  data.nama = req.body.nama || data.nama;
  data.nim = req.body.nim || data.nim;

  res.json({
    success: true,
    message: 'Data berhasil diperbarui',
    data
  });
});

// --------------------------------------------
// DELETE — Hapus data mahasiswa berdasarkan ID
// DELETE /api/mahasiswa/:id
// --------------------------------------------
app.delete('/api/mahasiswa/:id', (req, res) => {
  const id = parseInt(req.params.id);
  const index = mahasiswa.findIndex((m) => m.id === id);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: 'Data mahasiswa tidak ditemukan'
    });
  }

  const dihapus = mahasiswa.splice(index, 1);

  res.json({
    success: true,
    message: 'Data berhasil dihapus',
    data: dihapus[0]
  });
});

// --------------------------------------------
// Middleware 404 (route tidak ditemukan)
// --------------------------------------------
app.use((req, res) => {
  res.status(404).json({
    success: false,
    message: 'Endpoint tidak ditemukan'
  });
});

// --------------------------------------------
// Jalankan server
// --------------------------------------------
app.listen(PORT, () => {
  console.log(`✅ Server berjalan di http://localhost:${PORT}`);
  console.log(`📋 Endpoint tersedia:`);
  console.log(`   GET    http://localhost:${PORT}/api/mahasiswa`);
  console.log(`   GET    http://localhost:${PORT}/api/mahasiswa/:id`);
  console.log(`   POST   http://localhost:${PORT}/api/mahasiswa`);
  console.log(`   PUT    http://localhost:${PORT}/api/mahasiswa/:id`);
  console.log(`   DELETE http://localhost:${PORT}/api/mahasiswa/:id`);
});