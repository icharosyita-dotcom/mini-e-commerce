import { useState, useEffect } from 'react'
import { fmt } from '../data/mockData'
import { useAuth } from '../contexts/AuthContext'
import api from '../services/api'

const STATUS_STYLE = {
  selesai:{background:'#ECFDF5',color:'#065F46'},diproses:{background:'#FFFBEB',color:'#92400E'},
  dikirim:{background:'#EFF6FF',color:'#1E40AF'},menunggu_pembayaran:{background:'#FFF7ED',color:'#C2410C'},dibatalkan:{background:'#FEF2F2',color:'#991B1B'},
}

export default function RiwayatOrder() {
  const { user } = useAuth()
  const [orders, setOrders]   = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError]     = useState('')
  const [open, setOpen]       = useState(null)

  useEffect(() => {
    api.get('/orders')
      .then(r => setOrders(r.data.data))
      .catch(() => setError('Gagal memuat riwayat order'))
      .finally(() => setLoading(false))
  }, [])

  if (loading) return <div className="main-content"><p style={{textAlign:'center',padding:'3rem'}}>Memuat...</p></div>

  return (
    <div className="main-content">
      <div className="page-header"><span className="badge-label">Riwayat</span><h1>Riwayat Order</h1><p>Semua pesanan {user?.name}</p></div>
      {error && <div className="alert alert-error">{error}</div>}
      {orders.length===0 ? (
        <div className="card" style={{textAlign:'center',padding:'4rem 2rem'}}>
          <h3>Belum ada pesanan</h3>
          <a href="/order" className="btn btn-primary" style={{marginTop:'1rem',display:'inline-flex'}}>Pesan Sekarang</a>
        </div>
      ) : orders.map(order => (
        <div className="card" key={order.id} style={{marginBottom:'1rem'}}>
          <div style={{display:'flex',justifyContent:'space-between',alignItems:'flex-start',flexWrap:'wrap',gap:'0.5rem'}}>
            <div>
              <div style={{fontWeight:700}}>Order #{order.id}</div>
              <div style={{color:'var(--gray-500)',fontSize:'0.8rem'}}>{new Date(order.created_at).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</div>
            </div>
            <div style={{display:'flex',alignItems:'center',gap:'0.75rem'}}>
              <span style={{...(STATUS_STYLE[order.status]||{}),padding:'0.25rem 0.75rem',borderRadius:'999px',fontSize:'0.75rem',fontWeight:600}}>{order.status}</span>
              <span style={{fontWeight:700,color:'var(--brand)'}}>{fmt(order.total)}</span>
            </div>
          </div>
          <button className="btn btn-outline btn-sm" style={{marginTop:'0.75rem',fontSize:'0.8rem'}}
            onClick={()=>setOpen(open===order.id?null:order.id)}>
            {open===order.id?'Sembunyikan Detail':'Lihat Detail'}
          </button>
          {open===order.id && (
            <div style={{marginTop:'1rem',padding:'1rem',background:'#FFF5F5',borderRadius:'0.75rem'}}>
              <div className="table-wrap">
                <table>
                  <thead><tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr></thead>
                  <tbody>
                    {order.order_items?.map(item => (
                      <tr key={item.id}>
                        <td>{item.produk?.nama||'-'}</td><td>{item.qty}</td>
                        <td style={{fontWeight:600,color:'var(--brand)'}}>{fmt(item.subtotal)}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
              <div style={{textAlign:'right',marginTop:'0.75rem',fontWeight:700,color:'var(--brand)'}}>Total: {fmt(order.total)}</div>
            </div>
          )}
        </div>
      ))}
    </div>
  )
}
