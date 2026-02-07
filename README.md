# Online Shop

Full-stack e-commerce application with role-based access control.

## Tech Stack
- **Backend:** PHP 8.2 (RESTful API)
- **Database:** PostgreSQL 15
- **Frontend:** Vue.js 3 + Tailwind CSS (SPA)
- **Server:** Nginx
- **Orchestration:** Docker Compose

## Quick Start

```bash
docker-compose up --build
```

Open http://localhost in your browser.

## Default Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@shop.com | password |
| Picker | picker@shop.com | password |

Register a new account to use as a customer.

## Features

### Customer
- Browse catalog with categories and filters
- Product detail page
- Shopping cart (localStorage for guests, syncs with server on login)
- Checkout with promo code support
- Profile with order history and promo code validation

### Admin
- Dashboard with sales stats
- Manage products, categories, orders, users
- Generate and manage promo codes

### Picker
- View all orders
- Order details with items
- Update order status

