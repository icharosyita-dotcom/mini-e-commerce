import { useState, useEffect, useRef } from 'react'
import { fmt } from '../data/mockData'
import api, { saveProduk } from '../services/api'

export default function AdminProduk() {
  const [produk, setProduk]         = useState([])
  const [loading, setLoading]       = useState(true)
  const [modal, setModal]           = useState(false)
  const [editing, setEditing]       = useState(null)
  const [form, setForm]             = useState({nama:'',deskripsi:'',harga:'',stok:''})
  const [fotoFile, setFotoFile]     = useState(null)
  const [previewUrl, setPreviewUrl] = useState('')
  const [submitting, setSubmitting] = useState(false)
  const [success, setSuccess]       = useState('')
  const [error, setError]           = useState('')
  const fileRef = useRef()

  const fetchProduk = () => {
    setLoading(true)
    api.get('/produk').then(r=>setProduk(r.data.data)).catch(()=>setError('Gagal memuat produk')).finally(()=>setLoading(false))
  }
  useEffect(()=>{fetchProduk()},[])

  const showMsg = msg => { setSuccess(msg); setTimeout(()=>setSuccess(''),3000) }
  const set = k => e => setForm(p=>({...p,[k]:e.target.value}))
  const handleFoto = e => {
    const file = e.target.files[0]; if(!file) return
    setFotoFile(file); setPreviewUrl(URL.createObjectURL(file))
  }
  const openAdd = () => { setEditing(null);setForm({nama:'',deskripsi:'',harga:'',stok:''});setFotoFile(null);setPreviewUrl('');setModal(true) }
  const openEdit = p => { setEditing(p);setForm({nama:p.nama,deskripsi:p.deskripsi||'',harga:p.harga,stok:p.stok});setFotoFile(null);setPreviewUrl(p.foto_url||'');setModal(true) }
  const closeModal = () => { setModal(false);setFotoFile(null);setPreviewUrl('');setError('') }

  const handleSubmit = async e => {
    e.preventDefault(); setSubmitting(true); setError('')
    try {
      const fd = new FormData()
      fd.append('nama',form.nama); fd.append('deskripsi',form.deskripsi)
      fd.append('harga',form.harga); fd.append('stok',form.stok)
      if(fotoFile) fd.append('foto',fotoFile)
      await saveProduk(fd, editing?.id??null)
      showMsg(editing?'Produk berhasil diperbarui!':'Produk berhasil ditambahkan!')
      closeModal(); fetchProduk()
    } catch(e) {
      const errors = e.response?.data?.errors
      setError(errors ? Object.values(errors).flat().join(' ') : e.response?.data?.message||'Terjadi kesalahan')
    } finally { setSubmitting(false) }
  }

  const handleDelete = async id => {
    if(!confirm('Hapus produk ini?')) return
    try { await api.delete(`/produk/${id}`); showMsg('Produk berhasil dihapus!'); fetchProduk() }
    catch { setError('Gagal menghapus produk') }
  }

  return (
    <div className="main-content">
      <div style={{display:'flex',justifyContent:'space-between',alignItems:'center',marginBottom:'1.5rem',flexWrap:'wrap',gap:'1rem'}}>
        <div className="page-header" style={{marginBottom:0}}>
          <span className="badge-label">Admin</span><h1>Manajemen Produk</h1>
        </div>
        <button className="btn btn-primary" onClick={openAdd}>+ Tambah Produk</button>
      </div>
      {success && <div className="alert alert-success">{success}</div>}
      {error   && <div className="alert alert-error">{error}</div>}
      {loading ? <p style={{textAlign:'center',padding:'2rem'}}>Memuat...</p> :
      <div className="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Foto</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
          <tbody>
            {produk.map((p,i) => (
              <tr key={p.id}>
                <td style={{color:'var(--gray-400)'}}>{i+1}</td>
                <td><img src={p.foto_url||'https://placehold.co/52x52/f9e8ee/9B6B7A?text=foto'} alt={p.nama}
                  style={{width:52,height:52,objectFit:'cover',borderRadius:'0.5rem',border:'1px solid #fce7e7'}}
                  onError={e=>{e.target.src='https://placehold.co/52x52/f9e8ee/9B6B7A?text=foto'}} /></td>
                <td style={{fontWeight:500}}>{p.nama}</td>
                <td style={{color:'var(--brand)',fontWeight:600}}>{fmt(p.harga)}</td>
                <td><span style={{background:p.stok>10?'#ECFDF5':'#FFFBEB',color:p.stok>10?'#065F46':'#92400E',
                  padding:'0.2rem 0.6rem',borderRadius:'999px',fontSize:'0.78rem',fontWeight:600}}>{p.stok}</span></td>
                <td><div style={{display:'flex',gap:'0.4rem'}}>
                  <button className="btn btn-outline btn-sm" onClick={()=>openEdit(p)}>Edit</button>
                  <button className="btn btn-danger btn-sm" onClick={()=>handleDelete(p.id)}>Hapus</button>
                </div></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>}
      {modal && (
        <div style={{position:'fixed',inset:0,background:'rgba(0,0,0,.45)',zIndex:100,display:'flex',alignItems:'center',justifyContent:'center',padding:'1rem'}}>
          <div style={{background:'white',borderRadius:'var(--radius)',padding:'2rem',width:'100%',maxWidth:520,boxShadow:'0 20px 60px rgba(0,0,0,.2)',maxHeight:'90vh',overflowY:'auto'}}>
            <h3 style={{marginBottom:'1.5rem',fontFamily:'Georgia,serif'}}>{editing?'Edit Produk':'Tambah Produk Baru'}</h3>
            {error && <div className="alert alert-error" style={{marginBottom:'1rem'}}>{error}</div>}
            <form onSubmit={handleSubmit}>
              <div className="form-group">
                <label className="form-label">Foto Produk</label>
                <div style={{display:'flex',gap:'1rem',alignItems:'flex-start'}}>
                  <div style={{width:100,height:100,borderRadius:'0.75rem',border:'2px dashed #e5c5c5',background:'#FFF5F5',
                    overflow:'hidden',flexShrink:0,display:'flex',alignItems:'center',justifyContent:'center',cursor:'pointer'}}
                    onClick={()=>fileRef.current?.click()}>
                    {previewUrl
                      ? <img src={previewUrl} alt="preview" style={{width:'100%',height:'100%',objectFit:'cover'}} onError={e=>{e.target.style.display='none'}} />
                      : <span style={{color:'var(--brand)',fontSize:'0.8rem',textAlign:'center'}}>Klik<br/>upload</span>
                    }
                  </div>
                  <div style={{flex:1}}>
                    <input ref={fileRef} type="file" accept="image/*" onChange={handleFoto} style={{display:'none'}} />
                    <button type="button" className="btn btn-outline btn-sm" onClick={()=>fileRef.current?.click()}>Pilih Foto</button>
                    {fotoFile && <p style={{fontSize:'0.78rem',color:'#059669',marginTop:'0.5rem'}}>{fotoFile.name}</p>}
                    <p style={{fontSize:'0.75rem',color:'var(--gray-400)',marginTop:'0.4rem'}}>JPG, PNG, WebP. Maks 2 MB.</p>
                    {previewUrl && <button type="button" style={{fontSize:'0.75rem',color:'#EF4444',background:'none',border:'none',cursor:'pointer',padding:0,marginTop:'0.4rem'}}
                      onClick={()=>{setFotoFile(null);setPreviewUrl('');if(fileRef.current)fileRef.current.value=''}}>Hapus foto</button>}
                  </div>
                </div>
              </div>
              <div className="form-group"><label className="form-label">Nama Produk</label>
                <input className="form-control" value={form.nama} onChange={set('nama')} required placeholder="Nama produk" /></div>
              <div className="form-group"><label className="form-label">Deskripsi</label>
                <textarea className="form-control" value={form.deskripsi} onChange={set('deskripsi')} rows={3} placeholder="Deskripsi produk" /></div>
              <div style={{display:'grid',gridTemplateColumns:'1fr 1fr',gap:'1rem'}}>
                <div className="form-group"><label className="form-label">Harga (Rp)</label>
                  <input className="form-control" type="number" value={form.harga} onChange={set('harga')} required min={0} placeholder="85000" /></div>
                <div className="form-group"><label className="form-label">Stok</label>
                  <input className="form-control" type="number" value={form.stok} onChange={set('stok')} required min={0} placeholder="20" /></div>
              </div>
              <div style={{display:'flex',gap:'0.75rem',marginTop:'0.5rem'}}>
                <button type="submit" className="btn btn-primary" style={{flex:1}} disabled={submitting}>{submitting?'Menyimpan...':'Simpan'}</button>
                <button type="button" className="btn btn-outline" onClick={closeModal}>Batal</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
