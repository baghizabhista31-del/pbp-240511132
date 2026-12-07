const express = require('express');
const router = express.Router();
const Mahasiswa = require('../models/Mahasiswa');

router.get('/', async (req, res) => {
  try {
    const data = await Mahasiswa.find().sort({ createdAt: -1 });
    res.json({ success: true, total: data.length, data });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.get('/:id', async (req, res) => {
  try {
    const data = await Mahasiswa.findById(req.params.id);
    if (!data) {
      return res.status(404).json({
        success: false,
        message: 'Data mahasiswa tidak ditemukan'
      });
    }
    res.json({ success: true, data });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.post('/', async (req, res) => {
  try {
    const data = await Mahasiswa.create(req.body);
    res.status(201).json({
      success: true,
      message: 'Data berhasil ditambahkan',
      data
    });
  } catch (error) {
    res.status(400).json({ success: false, message: error.message });
  }
});

router.put('/:id', async (req, res) => {
  try {
    const data = await Mahasiswa.findByIdAndUpdate(
      req.params.id,
      req.body,
      { new: true, runValidators: true }
    );
    if (!data) {
      return res.status(404).json({
        success: false,
        message: 'Data mahasiswa tidak ditemukan'
      });
    }
    res.json({
      success: true,
      message: 'Data berhasil diperbarui',
      data
    });
  } catch (error) {
    res.status(400).json({ success: false, message: error.message });
  }
});

router.delete('/:id', async (req, res) => {
  try {
    const data = await Mahasiswa.findByIdAndDelete(req.params.id);
    if (!data) {
      return res.status(404).json({
        success: false,
        message: 'Data mahasiswa tidak ditemukan'
      });
    }
    res.json({
      success: true,
      message: 'Data berhasil dihapus',
      data
    });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

module.exports = router;