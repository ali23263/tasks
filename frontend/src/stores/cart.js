import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api'

export const useCartStore = defineStore('cart', () => {
  const items = ref([])

  function loadFromStorage() {
    const saved = localStorage.getItem('cart')
    if (saved) {
      items.value = JSON.parse(saved)
    }
  }

  function saveToStorage() {
    localStorage.setItem('cart', JSON.stringify(items.value))
  }

  function addItem(product, qty = 1) {
    const existing = items.value.find(i => i.product_id === product.id)
    if (existing) {
      existing.quantity += qty
    } else {
      items.value.push({
        product_id: product.id,
        name: product.name,
        price: parseFloat(product.price),
        image: product.image,
        quantity: qty
      })
    }
    saveToStorage()
  }

  function updateQuantity(productId, quantity) {
    const item = items.value.find(i => i.product_id === productId)
    if (item) {
      if (quantity <= 0) {
        removeItem(productId)
      } else {
        item.quantity = quantity
        saveToStorage()
      }
    }
  }

  function removeItem(productId) {
    items.value = items.value.filter(i => i.product_id !== productId)
    saveToStorage()
  }

  function clear() {
    items.value = []
    localStorage.removeItem('cart')
  }

  async function syncWithServer() {
    const token = localStorage.getItem('token')
    if (!token) return

    try {
      if (items.value.length > 0) {
        const res = await api.post('/cart/sync', { items: items.value })
        items.value = res.data.map(i => ({
          product_id: i.product_id,
          name: i.name,
          price: parseFloat(i.price),
          image: i.image,
          quantity: i.quantity
        }))
      } else {
        const res = await api.get('/cart')
        items.value = res.data.map(i => ({
          product_id: i.product_id,
          name: i.name,
          price: parseFloat(i.price),
          image: i.image,
          quantity: i.quantity
        }))
      }
      saveToStorage()
    } catch (e) {
      console.error('Cart sync failed:', e)
    }
  }

  function total() {
    return items.value.reduce((sum, i) => sum + i.price * i.quantity, 0)
  }

  return { items, loadFromStorage, addItem, updateQuantity, removeItem, clear, syncWithServer, total }
})
