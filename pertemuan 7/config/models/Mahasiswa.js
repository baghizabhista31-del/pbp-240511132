const mongoose = require('mongoose');

const mahasiswaSchema = new mongoose.Schema(
  {
    nama: {
      type: String,
      required: [true, 'Nama wajib diisi'],
      trim: true
    },
    nim: {
      type: String,
      required: [true, 'NIM wajib diisi'],
      unique: true,
      trim: true
    },
    jurusan: {
      type: String,
      default: 'Teknik Informatika'
    },
    angkatan: {
      type: Number,
      required: [true, 'Angkatan wajib diisi']
    }
  },
  { timestamps: true }
);

module.exports = mongoose.model('Mahasiswa', mahasiswaSchema);