import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000'

const api = axios.create({
  baseURL: `${API_URL}/api`,
  headers: { Accept: 'application/json' },
})

api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  response => response,
  error => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

// Kirim produk dengan foto (multipart/form-data)
// Laravel tidak bisa baca file dari PUT request, jadi pakai POST + _method=PUT
export const saveProduk = (formData, id = null) => {
  if (id) formData.append('_method', 'PUT')
  return api.post(id ? `/produk/${id}` : '/produk', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export default api
