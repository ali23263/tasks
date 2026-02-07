import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  { path: '/', component: () => import('../views/customer/Home.vue') },
  { path: '/catalog', component: () => import('../views/customer/Catalog.vue') },
  { path: '/product/:id', component: () => import('../views/customer/Product.vue') },
  { path: '/cart', component: () => import('../views/customer/Cart.vue') },
  { path: '/checkout', component: () => import('../views/customer/Checkout.vue'), meta: { auth: true } },
  { path: '/profile', component: () => import('../views/customer/Profile.vue'), meta: { auth: true } },
  { path: '/login', component: () => import('../views/customer/Login.vue') },
  { path: '/register', component: () => import('../views/customer/Register.vue') },
  // Admin
  { path: '/admin', component: () => import('../views/admin/Dashboard.vue'), meta: { role: 'admin' } },
  { path: '/admin/products', component: () => import('../views/admin/Products.vue'), meta: { role: 'admin' } },
  { path: '/admin/categories', component: () => import('../views/admin/Categories.vue'), meta: { role: 'admin' } },
  { path: '/admin/orders', component: () => import('../views/admin/Orders.vue'), meta: { role: 'admin' } },
  { path: '/admin/users', component: () => import('../views/admin/Users.vue'), meta: { role: 'admin' } },
  { path: '/admin/promo-codes', component: () => import('../views/admin/PromoCodes.vue'), meta: { role: 'admin' } },
  // Picker
  { path: '/picker', component: () => import('../views/picker/OrderList.vue'), meta: { role: 'picker' } },
  { path: '/picker/order/:id', component: () => import('../views/picker/OrderDetail.vue'), meta: { role: 'picker' } },
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to) => {
  const user = JSON.parse(localStorage.getItem('user') || 'null')

  if (to.meta.auth && !user) {
    return '/login'
  }

  if (to.meta.role && (!user || user.role !== to.meta.role)) {
    return '/'
  }
})

export default router
