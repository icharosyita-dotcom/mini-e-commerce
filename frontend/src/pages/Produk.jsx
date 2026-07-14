import { useState, useEffect } from 'react'
import CardProduk from '../components/CardProduk'
import api from '../services/api'

export default function Produk() {
  const [produk, setProduk]   = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError]     = useState('')

  useEffect(() => {
    api.get('/produk')
      .then(r => setProduk(r.data.data))
      .catch(e => setError('Gagal memuat produk: ' + (e.response?.data?.message || e.message)))
      .finally(() => setLoading(false))
  }, [])

  return (
    <div className="main-content">
      <div className="page-header">
        <span className="badge-label">Koleksi</span>
        <h1>Produk Kami</h1>
        <p>Pilihan hijab berkualitas untuk setiap muslimah</p>
      </div>
      {error && <div className="alert alert-error">{error}</div>}
      {loading
        ? <div style={{textAlign:'center',padding:'3rem',color:'var(--gray-500)'}}>Memuat produk...</div>
        : <div className="grid-3">{produk.map(p => <CardProduk key={p.id} produk={p} />)}</div>
      }
    </div>
  )
}
