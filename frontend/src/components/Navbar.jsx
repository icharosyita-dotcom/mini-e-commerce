import { NavLink, useNavigate } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

export default function Navbar() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()
  const handleLogout = async () => { await logout(); navigate('/login') }
  const cls = ({ isActive }) => 'nav-link' + (isActive ? ' active' : '')
  return (
    <nav className="navbar">
      <NavLink to="/" className="navbar-brand">HijabRN</NavLink>
      <div className="navbar-nav">
        <NavLink to="/" className={cls} end>Home</NavLink>
        <NavLink to="/about" className={cls}>About</NavLink>
        <NavLink to="/produk" className={cls}>Produk</NavLink>
        {user ? (
          <>
            <NavLink to="/order"   className={cls}>Pesan</NavLink>
            <NavLink to="/riwayat" className={cls}>Riwayat</NavLink>
            {user.role === 'admin' && <NavLink to="/admin/produk" className={cls}>Admin</NavLink>}
            <span className="nav-user">Halo, {user.name}</span>
            <button onClick={handleLogout} className="btn btn-outline btn-sm">Logout</button>
          </>
        ) : (
          <>
            <NavLink to="/login"    className={cls}>Login</NavLink>
            <NavLink to="/register" className="btn btn-primary btn-sm">Register</NavLink>
          </>
        )}
      </div>
    </nav>
  )
}
