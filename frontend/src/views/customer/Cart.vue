<template>
  <div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Shopping Cart</h1>
    <div v-if="cart.items.length === 0" class="text-center py-12 bg-white rounded-lg shadow">
      <p class="text-gray-500 text-lg">Your cart is empty</p>
      <router-link to="/catalog" class="text-indigo-600 hover:underline mt-2 inline-block">Browse products →</router-link>
    </div>
    <div v-else>
      <div v-for="item in cart.items" :key="item.product_id" class="bg-white rounded-lg shadow p-4 mb-4 flex items-center gap-4">
        <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-2xl">📦</div>
        <div class="flex-1">
          <h3 class="font-semibold">{{ item.name }}</h3>
          <p class="text-indigo-600 font-bold">${{ item.price }}</p>
        </div>
        <div class="flex items-center border rounded">
          <button @click="cart.updateQuantity(item.product_id, item.quantity - 1)" class="px-3 py-1 hover:bg-gray-100">-</button>
          <span class="px-3">{{ item.quantity }}</span>
          <button @click="cart.updateQuantity(item.product_id, item.quantity + 1)" class="px-3 py-1 hover:bg-gray-100">+</button>
        </div>
        <p class="font-bold w-24 text-right">${{ (item.price * item.quantity).toFixed(2) }}</p>
        <button @click="cart.removeItem(item.product_id)" class="text-red-500 hover:text-red-700">✕</button>
      </div>
      <div class="bg-white rounded-lg shadow p-4 mt-4 flex items-center justify-between">
        <span class="text-lg font-semibold">Total: ${{ cart.total().toFixed(2) }}</span>
        <router-link to="/checkout" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Proceed to Checkout</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCartStore } from '../../stores/cart'
const cart = useCartStore()
</script>
