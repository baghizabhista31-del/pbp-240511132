export default function MenuCard({ item, onAdd }) {
  return (
    <div className="menu-card">
      <div className="menu-emoji">{item.emoji}</div>
      <div className="menu-info">
        <h3>{item.nama}</h3>
        <p className="menu-kategori">{item.kategori}</p>
        <p className="menu-harga">Rp {item.harga.toLocaleString('id-ID')}</p>
      </div>
      <button className="btn-add" onClick={() => onAdd(item)}>
        + Tambah
      </button>
    </div>
  );
}