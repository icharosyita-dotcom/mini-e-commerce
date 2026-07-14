import { useState } from 'react'
import { useNavigate, Link } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

export default function Login() {
  const [email, setEmail]       = useState('')
  const [password, setPassword] = useState('')
  const [loading, setLoading]   = useState(false)
  const [error, setError]       = useState('')
  const { login } = useAuth()
  const navigate  = useNavigate()

  const handleSubmit = async e => {
    e.preventDefault(); setError(''); setLoading(true)
    try { await login(email, password); navigate('/') }
    catch (err) { setError(err.response?.data?.message || err.message || 'Login gagal') }
    finally { setLoading(false) }
  }

  return (
    <div className="auth-container">
      <div className="auth-card">
        <div style={{textAlign:'center',marginBottom:'1.5rem'}}>
          <h2 style={{fontFamily:'Georgia,serif'}}>Masuk ke HijabRN</h2>
        </div>
        {error && <div className="alert alert-error">{error}</div>}
        <form onSubmit={handleSubmit}>
          <div className="form-group">
            <label className="form-label">Email</label>
            <input className="form-control" type="email" value={email} onChange={e=>setEmail(e.target.value)} placeholder="email@contoh.com" required />
          </div>
          <div className="form-group">
            <label className="form-label">Password</label>
            <input className="form-control" type="password" value={password} onChange={e=>setPassword(e.target.value)} placeholder="password" required />
          </div>
          <button type="submit" className="btn btn-primary" style={{width:'100%'}} disabled={loading}>
            {loading ? 'Memproses...' : 'Masuk'}
          </button>
        </form>
        <div style={{background:'#FFF5F5',borderRadius:'0.75rem',padding:'1rem',marginTop:'1.25rem'}}>
          <p style={{fontSize:'0.75rem',fontWeight:600,color:'var(--brand)',marginBottom:'0.5rem'}}>Akun Login:</p>
          {[['Admin','icharosyita@gmail.com','password123'],['User','ifana@gmail.com','password123']].map(([role,em,pw]) => (
            <div key={em} style={{display:'flex',justifyContent:'space-between',alignItems:'center',marginBottom:'0.3rem'}}>
              <span style={{fontSize:'0.78rem',color:'var(--gray-500)'}}><strong>{role}:</strong> {em}</span>
              <button type="button" className="btn btn-outline btn-sm" style={{fontSize:'0.7rem',padding:'0.2rem 0.6rem'}}
                onClick={()=>{setEmail(em);setPassword(pw)}}>Isi</button>
            </div>
          ))}
        </div>
        <p style={{textAlign:'center',marginTop:'1.25rem',fontSize:'0.875rem',color:'var(--gray-500)'}}>
          Belum punya akun? <Link to="/register" style={{color:'var(--brand)'}}>Daftar</Link>
        </p>
      </div>
    </div>
  )
}
