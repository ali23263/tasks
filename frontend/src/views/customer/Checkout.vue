<template>
  <div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Checkout</h1>
    <div v-if="cart.items.length === 0" class="text-center py-12 bg-white rounded-lg shadow">
      <p class="text-gray-500">Your cart is empty</p>
    </div>
    <form v-else @submit.prevent="placeOrder" class="bg-white rounded-lg shadow p-6">
      <h2 class="font-semibold text-lg mb-4">Order Summary</h2>
      <div v-for="item in cart.items" :key="item.product_id" class="flex justify-between py-2 border-b">
        <span>{{ item.name }} × {{ item.quantity }}</span>
        <span>${{ (item.price * item.quantity).toFixed(2) }}</span>
      </div>

      <div class="mt-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Promo Code</label>
        <div class="flex gap-2">
          <input v-model="promoCode" type="text" class="border rounded px-3 py-2 flex-1" placeholder="Enter promo code">
          <button type="button" @click="applyPromo" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Apply</button>
        </div>
        <p v-if="promoMsg" class="text-sm mt-1" :class="promoValid ? 'text-green-600' : 'text-red-600'">{{ promoMsg }}</p>
      </div>

      <div class="mt-4 border-t pt-4">
        <div class="flex justify-between"><span>Subtotal:</span><span>${{ cart.total().toFixed(2) }}</span></div>
        <div v-if="discount > 0" class="flex justify-between text-green-600"><span>Discount:</span><span>-${{ discount.toFixed(2) }}</span></div>
        <div class="flex justify-between font-bold text-lg mt-2"><span>Total:</span><span>${{ (cart.total() - discount).toFixed(2) }}</span></div>
      </div>

      <h2 class="font-semibold text-lg mt-6 mb-4">Delivery Details</h2>
      <div class="space-y-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">Address</label>
          <input v-model="address" type="text" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Phone</label>
          <input v-model="phone" type="text" class="w-full border rounded px-3 py-2" required>
        </div>
      </div>
      <button type="submit" :disabled="loading" class="w-full mt-6 bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 disabled:opacity-50">
        {{ loading ? 'Placing Order...' : 'Place Order' }}
      </button>
      <p v-if="error" class="text-red-600 text-sm mt-2">{{ error }}</p>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../../api'
import { useCartStore } from '../../stores/cart'

const router = useRouter()
const cart = useCartStore()
const address = ref('')
const phone = ref('')
const promoCode = ref('')
const promoMsg = ref('')
const promoValid = ref(false)
const discount = ref(0)
const loading = ref(false)
const error = ref('')

async function applyPromo() {
  try {
    const res = await api.post('/promo-codes/validate', { code: promoCode.value })
    promoValid.value = true
    if (res.data.type === 'percent') {
      discount.value = cart.total() * (parseFloat(res.data.value) / 100)
      promoMsg.value = `${res.data.value}% discount applied!`
    } else {
      discount.value = Math.min(parseFloat(res.data.value), cart.total())
      promoMsg.value = `$${res.data.value} discount applied!`
    }
  } catch (e) {
    promoValid.value = false
    discount.value = 0
    promoMsg.value = e.response?.data?.error || 'Invalid promo code'
  }
}

async function placeOrder() {
  loading.value = true
  error.value = ''
  try {
    await cart.syncWithServer()
    await api.post('/orders', {
      address: address.value,
      phone: phone.value,
      promo_code: promoCode.value || undefined
    })
    cart.clear()
    alert('Order placed successfully!')
    router.push('/profile')
  } catch (e) {
    error.value = e.response?.data?.error || 'Failed to place order'
  } finally {
    loading.value = false
  }
}
</script>
