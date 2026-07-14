import { Link } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

export default function Home() {
  const { user } = useAuth()
  return (
    <div className="main-content">
      <div className="hero">
        <span className="badge-label">HijabRN Store</span>
        <h1>Tampil Cantik &<br /><span>Anggun Setiap Hari</span></h1>
        <p>Koleksi hijab premium dengan bahan terbaik. Tersedia dalam berbagai pilihan warna untuk semua kesempatan.</p>
        <div style={{display:'flex',gap:'0.75rem',marginTop:'1.5rem',flexWrap:'wrap'}}>
          <Link to="/produk" className="btn btn-primary">Lihat Koleksi</Link>
          {!user && <Link to="/register" className="btn btn-outline">Daftar Sekarang</Link>}
          {user  && <Link to="/order"   className="btn btn-outline">Pesan Sekarang</Link>}
        </div>
      </div>
      <div className="feature-grid">
        {[
          {icon:'Bahan',title:'Bahan Premium',     desc:'Dipilih dari kain terbaik, nyaman dipakai seharian penuh.'},
          {icon:'Kirim',title:'Pengiriman Cepat',   desc:'Proses pengiriman 1-3 hari kerja ke seluruh Indonesia.'},
          {icon:'Harga',title:'Harga Terjangkau',   desc:'Kualitas premium dengan harga yang tetap bersahabat.'},
          {icon:'Garansi',title:'Garansi 7 Hari', desc:'Garansi 7 hari pengembalian jika tidak sesuai.'},
        ].map(f => (
          <div className="feature-card" key={f.title}>
            <div style={{fontSize:'1.5rem',fontWeight:700,color:'var(--brand)',marginBottom:'0.5rem'}}>{f.icon}</div>
            <h3>{f.title}</h3><p>{f.desc}</p>
          </div>
        ))}
      </div>
    </div>
  )
}
