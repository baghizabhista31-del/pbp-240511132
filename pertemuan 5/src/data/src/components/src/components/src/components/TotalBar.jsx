export default function TotalBar({ cart, onCheckout }) {
  const totalQty   = cart.reduce((s, i) => s + i.qty, 0);
  const totalHarga = cart.reduce((s, i) => s + i.harga * i.qty, 0);

  return (
    <div className="total-bar">
      <div>
        <span className="total-label">Total ({totalQty} item):</span>
        <strong className="total-harga">
          Rp {totalHarga.toLocaleString('id-ID')}
        </strong>
      </div>
      <button
        className="btn-checkout"
        disabled={cart.length === 0}
        onClick={onCheckout}
      >
        Pesan Sekarang
      </button>
    </div>
  );
}