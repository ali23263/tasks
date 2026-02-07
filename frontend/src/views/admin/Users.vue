<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Users Management</h1>
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Name</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Email</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Role</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Joined</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in users" :key="u.id" class="border-t">
            <td class="px-4 py-3">{{ u.id }}</td>
            <td class="px-4 py-3">{{ u.name }}</td>
            <td class="px-4 py-3">{{ u.email }}</td>
            <td class="px-4 py-3">
              <select :value="u.role" @change="updateRole(u.id, $event.target.value)" class="border rounded px-2 py-1 text-sm">
                <option value="customer">Customer</option>
                <option value="admin">Admin</option>
                <option value="picker">Picker</option>
              </select>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ new Date(u.created_at).toLocaleDateString() }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api'

const users = ref([])

async function load() {
  const res = await api.get('/admin/users')
  users.value = res.data
}

async function updateRole(id, role) {
  await api.put(`/admin/users/${id}`, { role })
  await load()
}

onMounted(load)
</script>
