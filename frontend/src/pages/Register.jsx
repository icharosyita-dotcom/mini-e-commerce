import { useState } from 'react'
import { useNavigate, Link } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

export default function Register() {
  const [form, setForm]       = useState({name:'',email:'',password:''})
  const [loading, setLoading] = useState(false)
  const [error, setError]     = useState('')
  const [success, setSuccess] = useState('')
  const { register } = useAuth()
  const navigate = useNavigate()
  const set = k => e => setForm(p => ({...p,[k]:e.target.value}))

  const handleSubmit = async e => {
    e.preventDefault(); setError(''); setLoading(true)
    try {
      await register(form.name, form.email, form.password)
      setSuccess('Registrasi berhasil! Silakan login.')
      setTimeout(() => navigate('/login'), 1500)
    } catch (err) {
      const errors = err.response?.data?.errors
      if (errors) setError(Object.values(errors).flat().join(' '))
      else setError(err.response?.data?.message || err.message || 'Registrasi gagal')
    } finally { setLoading(false) }
  }

  return (
    <div className="auth-container">
      <div className="auth-card">
        <div style={{textAlign:'center',marginBottom:'1.5rem'}}>
          <h2 style={{fontFamily:'Georgia,serif'}}>Buat Akun Baru</h2>
        </div>
        {error   && <div className="alert alert-error">{error}</div>}
        {success && <div className="alert alert-success">{success}</div>}
        <form onSubmit={handleSubmit}>
          <div className="form-group">
            <label className="form-label">Nama Lengkap</label>
            <input className="form-control" value={form.name} onChange={set('name')} placeholder="Nama kamu" required />
          </div>
          <div className="form-group">
            <label className="form-label">Email</label>
            <input className="form-control" type="email" value={form.email} onChange={set('email')} placeholder="email@contoh.com" required />
          </div>
          <div className="form-group">
            <label className="form-label">Password (min. 8 karakter)</label>
            <input className="form-control" type="password" value={form.password} onChange={set('password')} placeholder="Minimal 8 karakter" minLength={8} required />
          </div>
          <button type="submit" className="btn btn-primary" style={{width:'100%'}} disabled={loading}>
            {loading ? 'Memproses...' : 'Daftar Sekarang'}
          </button>
        </form>
        <p style={{textAlign:'center',marginTop:'1.25rem',fontSize:'0.875rem',color:'var(--gray-500)'}}>
          Sudah punya akun? <Link to="/login" style={{color:'var(--brand)'}}>Masuk</Link>
        </p>
      </div>
    </div>
  )
}
