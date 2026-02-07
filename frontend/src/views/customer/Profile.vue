<template>
  <div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">My Profile</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-lg mb-4">Account Info</h2>
        <p><strong>Name:</strong> {{ auth.user?.name }}</p>
        <p><strong>Email:</strong> {{ auth.user?.email }}</p>
        <p><strong>Role:</strong> {{ auth.user?.role }}</p>
      </div>
      <div class="md:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-lg mb-4">Apply Promo Code</h2>
        <div class="flex gap-2">
          <input v-model="promoCode" type="text" placeholder="Enter promo code" class="border rounded px-3 py-2 flex-1">
          <button @click="validatePromo" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Check</button>
        </div>
        <p v-if="promoMsg" class="text-sm mt-2" :class="promoValid ? 'text-green-600' : 'text-red-600'">{{ promoMsg }}</p>
      </div>
    </div>

    <h2 class="text-xl font-bold mt-8 mb-4">Order History</h2>
    <div v-if="orders.length === 0" class="bg-white rounded-lg shadow p-6 text-center text-gray-500">No orders yet</div>
    <div v-for="order in orders" :key="order.id" class="bg-white rounded-lg shadow p-4 mb-4">
      <div class="flex items-center justify-between">
        <div>
          <span class="font-semibold">Order #{{ order.id }}</span>
          <span class="ml-3 text-sm px-2 py-1 rounded" :class="statusClass(order.status)">{{ order.status }}</span>
        </div>
        <div class="text-right">
          <p class="font-bold">${{ order.total }}</p>
          <p v-if="parseFloat(order.discount) > 0" class="text-green-600 text-sm">Discount: -${{ order.discount }}</p>
          <p class="text-sm text-gray-500">{{ new Date(order.created_at).toLocaleDateString() }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const orders = ref([])
const promoCode = ref('')
const promoMsg = ref('')
const promoValid = ref(false)

function statusClass(status) {
  return {
    'pending': 'bg-yellow-100 text-yellow-800',
    'processing': 'bg-blue-100 text-blue-800',
    'completed': 'bg-green-100 text-green-800',
    'cancelled': 'bg-red-100 text-red-800'
  }[status] || 'bg-gray-100'
}

async function validatePromo() {
  try {
    const res = await api.post('/promo-codes/validate', { code: promoCode.value })
    promoValid.value = true
    promoMsg.value = `Valid! ${res.data.type === 'percent' ? res.data.value + '%' : '$' + res.data.value} discount`
  } catch (e) {
    promoValid.value = false
    promoMsg.value = e.response?.data?.error || 'Invalid code'
  }
}

onMounted(async () => {
  try {
    const res = await api.get('/orders')
    orders.value = res.data
  } catch (e) { console.error(e) }
})
</script>
