// 1. Ambil data dari localStorage (kalau belum ada, pakai array kosong)
let todos = JSON.parse(localStorage.getItem('todos')) || [];

// 2. Ambil elemen HTML yang akan dimanipulasi
const form     = document.getElementById('todo-form');
const input    = document.getElementById('todo-input');
const list     = document.getElementById('todo-list');
const counter  = document.getElementById('counter');

// 3. Fungsi untuk menampilkan ulang semua tugas ke layar
function render() {
  list.innerHTML = ''; // bersihkan dulu

  todos.forEach((todo, index) => {
    const li = document.createElement('li');
    if (todo.done) li.classList.add('done'); // beri class "done" kalau selesai

    // teks tugas — klik untuk coret/lepas coret
    const span = document.createElement('span');
    span.textContent = todo.text;
    span.addEventListener('click', () => {
      todos[index].done = !todos[index].done;
      render();
    });

    // tombol hapus
    const delBtn = document.createElement('button');
    delBtn.textContent = 'Hapus';
    delBtn.addEventListener('click', () => {
      todos.splice(index, 1);
      render();
    });

    li.append(span, delBtn);
    list.appendChild(li);
  });

  // update counter & simpan ke localStorage
  counter.textContent = `Total: ${todos.length} tugas`;
  localStorage.setItem('todos', JSON.stringify(todos));
}

// 4. Saat form disubmit (tombol Tambah diklik)
form.addEventListener('submit', (e) => {
  e.preventDefault(); // cegah halaman reload
  const text = input.value.trim();
  if (text) {
    todos.push({ text, done: false }); // tambah ke array
    input.value = '';                  // kosongkan input
    render();                          // tampilkan ulang
  }
});

// 5. Tampilkan saat pertama kali dibuka
render();