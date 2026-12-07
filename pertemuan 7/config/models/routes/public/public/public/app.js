const API_URL = '/api/mahasiswa';

const form = document.getElementById('form-mahasiswa');
const tbody = document.getElementById('tbody-mahasiswa');
const message = document.getElementById('message');
const formTitle = document.getElementById('form-title');
const btnSubmit = document.getElementById('btn-submit');
const btnCancel = document.getElementById('btn-cancel');
const inputId = document.getElementById('mahasiswa-id');
const inputNama = document.getElementById('nama');
const inputNim = document.getElementById('nim');
const inputJurusan = document.getElementById('jurusan');
const inputAngkatan = document.getElementById('angkatan');

function showMessage(text, type) {
  message.textContent = text;
  message.className = 'message ' + type;
  setTimeout(() => {
    message.textContent = '';
    message.className = 'message';
  }, 3000);
}

async function loadData() {
  try {
    const res = await fetch(API_URL);
    const result = await res.json();
    renderTable(result.data);
  } catch (error) {
    tbody.innerHTML = `<tr><td colspan="6" class="empty">Gagal memuat data</td></tr>`;
  }
}

function renderTable(data) {
  if (!data || data.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="empty">Belum ada data mahasiswa</td></tr>`;
    return;
  }

  tbody.innerHTML = data
    .map(
      (m, i) => `
    <tr>
      <td>${i + 1}</td>
      <td>${m.nama}</td>
      <td>${m.nim}</td>
      <td>${m.jurusan || '-'}</td>
      <td>${m.angkatan}</td>
      <td>
        <button class="btn-edit" onclick="editData('${m._id}')">Edit</button>
        <button class="btn-delete" onclick="hapusData('${m._id}')">Hapus</button>
      </td>
    </tr>
  `
    )
    .join('');
}

async function editData(id) {
  try {
    const res = await fetch(`${API_URL}/${id}`);
    const result = await res.json();
    const m = result.data;

    inputId.value = m._id;
    inputNama.value = m.nama;
    inputNim.value = m.nim;
    inputJurusan.value = m.jurusan || '';
    inputAngkatan.value = m.angkatan;

    formTitle.textContent = 'Edit Mahasiswa';
    btnSubmit.textContent = 'Update';
    btnCancel.style.display = 'inline-block';

    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error) {
    showMessage('Gagal mengambil data', 'error');
  }
}

async function hapusData(id) {
  if (!confirm('Yakin ingin menghapus data ini?')) return;

  try {
    const res = await fetch(`${API_URL}/${id}`, { method: 'DELETE' });
    const result = await res.json();

    if (result.success) {
      showMessage('Data berhasil dihapus', 'success');
      loadData();
    } else {
      showMessage(result.message, 'error');
    }
  } catch (error) {
    showMessage('Gagal menghapus data', 'error');
  }
}

function resetForm() {
  form.reset();
  inputId.value = '';
  formTitle.textContent = 'Tambah Mahasiswa';
  btnSubmit.textContent = 'Simpan';
  btnCancel.style.display = 'none';
}

btnCancel.addEventListener('click', resetForm);

form.addEventListener('submit', async (e) => {
  e.preventDefault();

  const payload = {
    nama: inputNama.value.trim(),
    nim: inputNim.value.trim(),
    jurusan: inputJurusan.value.trim() || 'Teknik Informatika',
    angkatan: Number(inputAngkatan.value)
  };

  const id = inputId.value;
  const method = id ? 'PUT' : 'POST';
  const url = id ? `${API_URL}/${id}` : API_URL;

  try {
    const res = await fetch(url, {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const result = await res.json();

    if (result.success) {
      showMessage(result.message, 'success');
      resetForm();
      loadData();
    } else {
      showMessage(result.message, 'error');
    }
  } catch (error) {
    showMessage('Terjadi kesalahan pada server', 'error');
  }
});

loadData();