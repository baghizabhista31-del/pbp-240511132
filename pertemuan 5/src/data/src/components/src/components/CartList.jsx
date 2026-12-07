export default function CartList({ cart, onInc, onDec, onRemove }) {
  if (cart.length === 0) {
    return <p className="empty">🛒 Keranjang masih kosong.</p>;
  }

  return (
    <ul className="cart-list">
      {cart.map((item) => (
        <li key={item.id} className="cart-item">
          <span className="cart-emoji">{item.emoji}</span>
          <div className="cart-info">
            <span className="cart-nama">{item.nama}</span>
            <span className="cart-harga">
              Rp {(item.harga * item.qty).toLocaleString('id-ID')}
            </span>
          </div>
          <div className="qty-control">
            <button onClick={() => onDec(item.id)}>−</button>
            <span>{item.qty}</span>
            <button onClick={() => onInc(item.id)}>+</button>
          </div>
          <button className="btn-remove" onClick={() => onRemove(item.id)}>✕</button>
        </li>
      ))}
    </ul>
  );
}