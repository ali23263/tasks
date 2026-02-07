import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(null)

  function init() {
    const t = localStorage.getItem('token')
    const u = localStorage.getItem('user')
    if (t && u) {
      token.value = t
      user.value = JSON.parse(u)
    }
  }

  async function login(email, password) {
    const res = await api.post('/auth/login', { email, password })
    setAuth(res.data)
    return res.data
  }

  async function register(name, email, password) {
    const res = await api.post('/auth/register', { name, email, password })
    setAuth(res.data)
    return res.data
  }

  function setAuth(data) {
    user.value = data.user
    token.value = data.token
    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
  }

  function logout() {
    user.value = null
    token.value = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  return { user, token, init, login, register, logout }
})
