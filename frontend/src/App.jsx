import { BrowserRouter, Routes, Route } from 'react-router-dom'
import { AuthProvider } from './contexts/AuthContext'
import Navbar         from './components/Navbar'
import ProtectedRoute from './components/ProtectedRoute'
import Home           from './pages/Home'
import About          from './pages/About'
import Login          from './pages/Login'
import Register       from './pages/Register'
import Produk         from './pages/Produk'
import ProdukDetail   from './pages/ProdukDetail'
import Order          from './pages/Order'
import RiwayatOrder   from './pages/RiwayatOrder'
import AdminProduk    from './pages/AdminProduk'

export default function App() {
  return (
    <BrowserRouter>
      <AuthProvider>
        <Navbar />
        <Routes>
          <Route path="/"             element={<Home />} />
          <Route path="/about"        element={<About />} />
          <Route path="/login"        element={<Login />} />
          <Route path="/register"     element={<Register />} />
          <Route path="/produk"       element={<Produk />} />
          <Route path="/produk/:id"   element={<ProdukDetail />} />
          <Route path="/order"        element={<ProtectedRoute><Order /></ProtectedRoute>} />
          <Route path="/riwayat"      element={<ProtectedRoute><RiwayatOrder /></ProtectedRoute>} />
          <Route path="/admin/produk" element={<ProtectedRoute requiredRole="admin"><AdminProduk /></ProtectedRoute>} />
          <Route path="*"             element={<div className="main-content" style={{textAlign:"center",paddingTop:"4rem"}}><h2>404 - Halaman tidak ditemukan</h2><a href="/" className="btn btn-primary" style={{marginTop:"1rem",display:"inline-flex"}}>Kembali ke Home</a></div>} />
        </Routes>
      </AuthProvider>
    </BrowserRouter>
  )
}
