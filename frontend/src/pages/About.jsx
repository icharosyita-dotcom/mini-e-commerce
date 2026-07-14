export default function About() {
  return (
    <div className="main-content">
      <div className="page-header">
        <span className="badge-label">Tentang Kami</span>
        <h1>HijabRN Store</h1>
        <p>Platform belanja hijab online terpercaya untuk muslimah Indonesia</p>
      </div>
      <div className="grid-2" style={{marginBottom:'2rem'}}>
        <div className="card"><h3 style={{marginBottom:'0.75rem',color:'var(--brand)'}}>Visi Kami</h3><p style={{color:'var(--gray-500)',lineHeight:1.7}}>Menjadi platform e-commerce hijab terdepan yang menghubungkan muslimah Indonesia dengan produk berkualitas tinggi.</p></div>
        <div className="card"><h3 style={{marginBottom:'0.75rem',color:'var(--brand)'}}>Misi Kami</h3><p style={{color:'var(--gray-500)',lineHeight:1.7}}>Menyediakan pilihan hijab premium dengan harga terjangkau dan pengalaman belanja yang menyenangkan.</p></div>
      </div>
      <div className="card">
        <h3 style={{marginBottom:'1rem',color:'var(--brand)'}}>Tentang Proyek</h3>
        <p style={{color:'var(--gray-500)',lineHeight:1.8}}>HijabRN Store adalah proyek praktikum <strong>Pemrograman Web Lanjut</strong> menggunakan <strong>Laravel 10</strong> sebagai backend REST API dan <strong>React + Vite</strong> sebagai frontend SPA, dengan autentikasi Laravel Sanctum.</p>
        <div className="grid-2" style={{gap:'0.75rem',marginTop:'1rem'}}>
          {[['Backend','Laravel 10 + PHP'],['Frontend','React 18 + Vite'],['Auth','Laravel Sanctum'],['Database','MySQL (XAMPP)'],['Styling','Custom CSS'],['HTTP','Axios REST API']].map(([k,v]) => (
            <div key={k} style={{background:'#FFF5F5',borderRadius:'0.75rem',padding:'0.75rem 1rem'}}>
              <span style={{fontWeight:600}}>{k}:</span>
              <span style={{color:'var(--gray-500)',marginLeft:'0.5rem',fontSize:'0.875rem'}}>{v}</span>
            </div>
          ))}
        </div>
      </div>
    </div>
  )
}
