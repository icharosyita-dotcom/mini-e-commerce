import { useState, useEffect } from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'
import { fmt } from '../data/mockData'
import api from '../services/api'

export default function ProdukDetail() {
  const { id } = useParams()
  const navigate = useNavigate()
  const { token } = useAuth()
  const [produk, setProduk]   = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError]     = useState('')

  useEffect(() => {
    api.get(`/produk/${id}`)
      .then(r => setProduk(r.data.data))
      .catch(e => setError(e.response?.data?.message || 'Produk tidak ditemukan'))
      .finally(() => setLoading(false))
  }, [id])

  if (loading) return <div className="main-content"><p style={{textAlign:'center',padding:'3rem'}}>Memuat...</p></div>
  if (error || !produk) return (
    <div className="main-content" style={{textAlign:'center',paddingTop:'4rem'}}>
      <h2>{error || 'Produk tidak ditemukan'}</h2>
      <button className="btn btn-primary" style={{marginTop:'1rem'}} onClick={() => navigate('/produk')}>Kembali</button>
    </div>
  )

  return (
    <div className="main-content">
      <button className="btn btn-outline btn-sm" style={{marginBottom:'1.5rem'}} onClick={() => navigate(-1)}>Kembali</button>
      <div style={{display:'grid',gridTemplateColumns:'1fr 1fr',gap:'2rem',alignItems:'start'}}>
        <img src={produk.foto_url || 'https://placehold.co/600x400/f9e8ee/9B6B7A?text=HijabRN'}
          alt={produk.nama} style={{width:'100%',borderRadius:'var(--radius)',border:'1px solid #fce7e7'}}
          onError={e => { e.target.src = 'https://placehold.co/600x400/f9e8ee/9B6B7A?text=HijabRN' }} />
        <div className="card">
          <span className="badge-label">Detail Produk</span>
          <h1 style={{fontFamily:'Georgia,serif',fontSize:'1.75rem',marginBottom:'0.5rem'}}>{produk.nama}</h1>
          <div style={{fontSize:'1.75rem',fontWeight:700,color:'var(--brand)',marginBottom:'1rem'}}>{fmt(produk.harga)}</div>
          <p style={{color:'var(--gray-500)',lineHeight:1.75,marginBottom:'1rem'}}>{produk.deskripsi}</p>
          <div style={{background:'#FFF5F5',borderRadius:'0.75rem',padding:'0.75rem 1rem',marginBottom:'1.25rem'}}>
            Stok: <strong style={{color:produk.stok>10?'#059669':'#D97706'}}>{produk.stok} pcs</strong>
          </div>
          {token
            ? <button className="btn btn-primary" style={{width:'100%'}} onClick={() => navigate('/order')}>Pesan Sekarang</button>
            : <button className="btn btn-primary" style={{width:'100%'}} onClick={() => navigate('/login')}>Login untuk Pesan</button>
          }
        </div>
      </div>
    </div>
  )
}
