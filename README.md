# 🛍️ E_Shop

A full-stack e-commerce project built with **Laravel (Backend)** and **Next.js (Frontend)**.

---

## ⚙️ Backend (Laravel)

<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
  </a>
</p>

### 🧠 About Laravel

Laravel is a PHP web application framework with expressive, elegant syntax. It simplifies many common web development tasks like:

- [Fast routing engine](https://laravel.com/docs/routing)
- [Dependency injection container](https://laravel.com/docs/container)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Schema migrations](https://laravel.com/docs/migrations)
- [Job queues](https://laravel.com/docs/queues)
- [Event broadcasting](https://laravel.com/docs/broadcasting)

Laravel is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).

### 📡 Dashboard API Routes (`routes/api.php`)

Dashboard/admin UI routes are wired at the API layer.  
Controller methods are intentionally left for manual implementation.

#### Dashboard

- `GET /api/dashboard/overview`
- `GET /api/dashboard/sales-target`
- `GET /api/dashboard/sales-this-year`
- `GET /api/dashboard/customer-growth`
- `GET /api/dashboard/popular-products`

#### Customers

- `GET /api/customers`
- `POST /api/customers/search`
- `POST /api/customers`
- `GET /api/customers/{customer}`
- `PUT /api/customers/{customer}`
- `DELETE /api/customers/{customer}`

#### Orders / Transactions

- `GET /api/orders`
- `POST /api/orders/search`
- `GET /api/orders/stats`
- `POST /api/orders`
- `GET /api/orders/{order}`
- `PUT /api/orders/{order}`
- `DELETE /api/orders/{order}`

#### Products

- `GET /api/dashboard/products`
- `POST /api/dashboard/products/search`
- `POST /api/dashboard/products`
- `GET /api/dashboard/products/{product}`
- `PUT /api/dashboard/products/{product}`
- `DELETE /api/dashboard/products/{product}`

#### Product form helpers

- `GET /api/categories`
- `POST /api/categories`
- `GET /api/brands`
- `POST /api/brands`

---

## 💻 Frontend (Next.js)

This is a [Next.js](https://nextjs.org) project bootstrapped with [`create-next-app`](https://nextjs.org/docs/app/api-reference/cli/create-next-app).

### 🚀 Getting Started

To start the frontend dev server:

```bash
npm r
