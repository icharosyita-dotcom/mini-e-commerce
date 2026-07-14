import { useState, useEffect } from 'react'
import { fmt } from '../data/mockData'
import { useAuth } from '../contexts/AuthContext'
import api from '../services/api'

export default function Order() {
  const { user } = useAuth()
  const [listProduk, setListProduk] = useState([])
  const [loading, setLoading]       = useState(true)
  const [keranjang, setKeranjang]   = useState([])
  const [submitting, setSubmitting] = useState(false)
  const [success, setSuccess]       = useState(false)
  const [error, setError]           = useState('')

  useEffect(() => {
    api.get('/produk')
      .then(r => setListProduk(r.data.data))
      .catch(() => setError('Gagal memuat produk'))
      .finally(() => setLoading(false))
  }, [])

  const tambah = p => setKeranjang(prev => {
    const ada = prev.find(i => i.id === p.id)
    if (ada) return ada.qty >= p.stok ? prev : prev.map(i => i.id===p.id ? {...i,qty:i.qty+1} : i)
    return [...prev, {...p,qty:1}]
  })
  const kurang = id => setKeranjang(prev => {
    const item = prev.find(i => i.id===id)
    if (!item||item.qty<=1) return prev.filter(i=>i.id!==id)
    return prev.map(i => i.id===id ? {...i,qty:i.qty-1} : i)
  })
  const total = keranjang.reduce((s,i) => s+Number(i.harga)*i.qty, 0)

  const handleOrder = async () => {
    if (!keranjang.length) { setError('Keranjang masih kosong!'); return }
    setSubmitting(true); setError('')
    try {
      await api.post('/orders', { items: keranjang.map(i => ({produk_id:i.id, qty:i.qty})) })
      setSuccess(true); setKeranjang([])
      setTimeout(() => setSuccess(false), 4000)
    } catch (e) { setError(e.response?.data?.message || 'Gagal membuat order') }
    finally { setSubmitting(false) }
  }

  return (
    <div className="main-content">
      <div className="page-header"><span className="badge-label">Order</span><h1>Buat Pesanan</h1></div>
      {success && <div className="alert alert-success">Pesanan berhasil dibuat! Terima kasih, {user?.name}.</div>}
      {error   && <div className="alert alert-error">{error}</div>}
      <div style={{display:'grid',gridTemplateColumns:'2fr 1fr',gap:'1.5rem',alignItems:'start'}}>
        <div>
          <h3 style={{marginBottom:'1rem'}}>Pilih Produk</h3>
          {loading ? <p>Memuat produk...</p> :
          <div className="grid-2">
            {listProduk.map(p => (
              <div className="card card-produk" key={p.id}>
                <img className="card-img" style={{height:130}}
                  src={p.foto_url||'https://placehold.co/400x200/f9e8ee/9B6B7A?text=HijabRN'} alt={p.nama}
                  onError={e=>{e.target.src='https://placehold.co/400x200/f9e8ee/9B6B7A?text=HijabRN'}} />
                <div className="card-body">
                  <div className="card-title" style={{fontSize:'0.9rem'}}>{p.nama}</div>
                  <div className="card-harga" style={{fontSize:'0.9rem'}}>{fmt(p.harga)}</div>
                  <div className="card-stok">Stok: {p.stok}</div>
                  <button className="btn btn-primary btn-sm" style={{marginTop:'0.5rem',width:'100%'}}
                    onClick={()=>tambah(p)} disabled={p.stok===0}>{p.stok===0?'Habis':'+ Tambah'}</button>
                </div>
              </div>
            ))}
          </div>}
        </div>
        <div className="card" style={{position:'sticky',top:'80px'}}>
          <h3 style={{marginBottom:'1rem',color:'var(--brand)'}}>Keranjang</h3>
          {keranjang.length===0
            ? <p style={{color:'var(--gray-400)',textAlign:'center',padding:'2rem 0',fontSize:'0.875rem'}}>Kosong</p>
            : <>
                {keranjang.map(item => (
                  <div key={item.id} style={{display:'flex',justifyContent:'space-between',alignItems:'center',padding:'0.6rem 0',borderBottom:'1px solid #fef0f0'}}>
                    <div style={{flex:1,minWidth:0}}>
                      <div style={{fontSize:'0.8rem',fontWeight:600,overflow:'hidden',textOverflow:'ellipsis',whiteSpace:'nowrap'}}>{item.nama}</div>
                      <div style={{fontSize:'0.75rem',color:'var(--gray-500)'}}>{fmt(item.harga)} x {item.qty}</div>
                    </div>
                    <div style={{display:'flex',alignItems:'center',gap:'0.25rem',marginLeft:'0.5rem'}}>
                      <button className="btn btn-outline btn-sm" style={{padding:'0.2rem 0.5rem'}} onClick={()=>kurang(item.id)}>-</button>
                      <span style={{fontSize:'0.85rem',minWidth:'1.5rem',textAlign:'center'}}>{item.qty}</span>
                      <button className="btn btn-outline btn-sm" style={{padding:'0.2rem 0.5rem'}} onClick={()=>tambah(item)}>+</button>
                    </div>
                  </div>
                ))}
                <div style={{paddingTop:'0.75rem',fontWeight:700,color:'var(--brand)'}}>Total: {fmt(total)}</div>
              </>
          }
          <button className="btn btn-primary" style={{width:'100%',marginTop:'1rem'}}
            disabled={submitting||!keranjang.length} onClick={handleOrder}>
            {submitting?'Memproses...':'Buat Pesanan'}
          </button>
        </div>
      </div>
    </div>
  )
}
