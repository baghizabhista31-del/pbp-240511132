import { useState } from 'react';
import { MENU } from './data/menu';
import MenuCard from './components/MenuCard';
import CartList from './components/CartList';
import TotalBar from './components/TotalBar';
import './App.css';

export default function App() {
  const [cart, setCart]     = useState([]);          // state keranjang
  const [filter, setFilter] = useState('Semua');     // state filter kategori

  // ===== Tambah ke keranjang =====
  const handleAdd = (item) => {
    setCart((prev) => {
      const exist = prev.find((i) => i.id === item.id);
      if (exist) {
        return prev.map((i) =>
          i.id === item.id ? { ...i, qty: i.qty + 1 } : i
        );
      }
      return [...prev, { ...item, qty: 1 }];
    });
  };

  // ===== Tambah qty =====
  const handleInc = (id) => {
    setCart((prev) =>
      prev.map((i) => (i.id === id ? { ...i, qty: i.qty + 1 } : i))
    );
  };

  // ===== Kurangi qty (hapus jika 0) =====
  const handleDec = (id) => {
    setCart((prev) =>
      prev
        .map((i) => (i.id === id ? { ...i, qty: i.qty - 1 } : i))
        .filter((i) => i.qty > 0)
    );
  };

  // ===== Hapus item =====
  const handleRemove = (id) => {
    setCart((prev) => prev.filter((i) => i.id !== id));
  };

  // ===== Checkout =====
  const handleCheckout = () => {
    const total = cart.reduce((s, i) => s + i.harga * i.qty, 0);
    alert(`Pesanan berhasil!\nTotal: Rp ${total.toLocaleString('id-ID')}`);
    setCart([]);
  };

  // ===== Filter menu =====
  const kategoriList = ['Semua', 'Makanan', 'Minuman'];
  const menuTampil =
    filter === 'Semua' ? MENU : MENU.filter((m) => m.kategori === filter);

  return (
    <div className="app">
      <header className="app-header">
        <h1>🍱 KantinKu</h1>
        <p className="subtitle">Pesan makanan kantin kampus - [Nama Kamu]</p>
      </header>

      {/* ==== Filter ==== */}
      <div className="filter-bar">
        {kategoriList.map((k) => (
          <button
            key={k}
            className={`filter-btn ${filter === k ? 'active' : ''}`}
            onClick={() => setFilter(k)}
          >
            {k}
          </button>
        ))}
      </div>

      {/* ==== Daftar Menu ==== */}
      <section className="section">
        <h2>Menu</h2>
        <div className="menu-grid">
          {menuTampil.map((item) => (
            <MenuCard key={item.id} item={item} onAdd={handleAdd} />
          ))}
        </div>
      </section>

      {/* ==== Keranjang ==== */}
      <section className="section">
        <h2>Keranjang</h2>
        <CartList
          cart={cart}
          onInc={handleInc}
          onDec={handleDec}
          onRemove={handleRemove}
        />
      </section>

      {/* ==== Total ==== */}
      <TotalBar cart={cart} onCheckout={handleCheckout} />
    </div>
  );
}