import { useNavigate } from 'react-router-dom'
import { fmt } from '../data/mockData'

export default function CardProduk({ produk }) {
  const navigate = useNavigate()
  const imgSrc = produk.foto_url || 'https://placehold.co/400x300/f9e8ee/9B6B7A?text=HijabRN'
  return (
    <div className="card card-produk" style={{cursor:'pointer'}} onClick={() => navigate('/produk/' + produk.id)}>
      <img className="card-img" src={imgSrc} alt={produk.nama}
        onError={e => { e.target.src = 'https://placehold.co/400x300/f9e8ee/9B6B7A?text=HijabRN' }} />
      <div className="card-body">
        <div className="card-title">{produk.nama}</div>
        <div className="card-desc">{produk.deskripsi?.slice(0,60)}...</div>
        <div className="card-harga">{fmt(produk.harga)}</div>
        <div className="card-stok">Stok: {produk.stok}</div>
      </div>
    </div>
  )
}
