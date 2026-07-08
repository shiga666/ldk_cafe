# CLAUDE.md — LDK Cafe REST API System

---

## 1. PROJECT OVERVIEW

- Name : LDK Cafe Ordering System  
- Description :  
  A modern web-based cafe system using REST API architecture that allows users to browse menu, place orders, make payments using Midtrans, and give reviews.

- Goal :  
  Build a scalable, clean, and maintainable system using API-first architecture with clear separation of concerns.

- Target Users:
  - Guest (no login)
  - Member (customer)
  - Cashier
  - Chef
  - Super Admin (Owner)

- Version : v1.0.0  
- Status : Active Development  

---

## 2. CORE ARCHITECTURE

System MUST follow:

- REST API (API-first)
- Clean Architecture
- Layered Structure

### Architecture Flow:

Client → Controller → Service → Repository → Database

### Rules:

- Controller = handle request & response ONLY  
- Service = business logic  
- Repository = database query  
- Resource = response formatting  
- Request = validation  

---

## 3. TECH STACK

- Backend : Laravel 11 (API Mode)
- Language : PHP 8.3
- Database : MySQL
- ORM : Eloquent
- Auth : Laravel Sanctum + Google OAuth (Socialite)
- Payment : Midtrans
- Frontend : Blade / Inertia (optional React)
- Styling : Tailwind CSS
- UI : shadcn/ui style
- API Format : JSON

---

## 4. PROJECT STRUCTURE

```

app/
├── Models/
├── Http/
│   ├── Controllers/
│   │   └── API/
│   ├── Requests/
│   ├── Resources/
│   └── Middleware/
├── Services/
├── Repositories/
├── Interfaces/

routes/
├── api.php
└── web.php

database/
├── migrations/
└── seeders/

````

---

## 5. API DESIGN RULES

### Standard Response

SUCCESS:
```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
````

ERROR:

```json
{
  "success": false,
  "message": "Error message",
  "errors": {}
}
```

---

## 6. AUTHENTICATION SYSTEM

### Methods:

* Email & Password
* Google OAuth

### Features:

* Register (manual + Google)
* Login (manual + Google)
* Logout
* Token-based auth (Sanctum)

---

## 7. ROLE SYSTEM

Roles:

* member
* cashier
* chef
* superadmin

### Permissions:

#### MEMBER

* View menu
* Add to cart
* Checkout
* Payment
* Review product
* View order history

#### CASHIER

* Verify payment
* Manage orders

#### CHEF

* Update order status

#### SUPERADMIN

* Full access
* Manage users
* Manage products
* Analytics

---

## 8. MAIN FEATURES

### PUBLIC (NO LOGIN)

* Landing page
* View menu
* View product detail

### AUTH USER

* Cart system
* Checkout
* Payment Midtrans
* Invoice
* Review system

---

## 9. REST API ENDPOINTS

### AUTH

POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/google
POST   /api/auth/logout

---

### PRODUCTS

GET    /api/products
GET    /api/products/{id}
POST   /api/products        (admin)
PUT    /api/products/{id}   (admin)
DELETE /api/products/{id}   (admin)

---

### CART

GET    /api/cart
POST   /api/cart/add
PUT    /api/cart/update
DELETE /api/cart/remove

---

### ORDERS

POST   /api/orders
GET    /api/orders
GET    /api/orders/{id}
PUT    /api/orders/{id}/status

---

### PAYMENT

POST   /api/payment/midtrans
POST   /api/payment/callback

---

### REVIEWS

POST   /api/reviews
GET    /api/products/{id}/reviews

---

## 10. DATABASE DESIGN

### USERS

* id
* name
* email
* password
* role
* google_id
* created_at

---

### PRODUCTS

* id
* name
* description
* price
* category
* image
* stock

---

### CARTS

* id
* user_id

---

### CART_ITEMS

* id
* cart_id
* product_id
* quantity

---

### ORDERS

* id
* user_id
* total_price
* status
* payment_method
* created_at

---

### ORDER_ITEMS

* id
* order_id
* product_id
* quantity
* price

---

### PAYMENTS

* id
* order_id
* midtrans_transaction_id
* status
* payment_type
* gross_amount

---

### REVIEWS

* id
* user_id
* product_id
* rating
* comment

---

## 11. MIDTRANS PAYMENT FLOW

1. User checkout
2. Backend create order
3. Backend generate Midtrans Snap Token
4. Frontend display payment popup
5. User completes payment
6. Midtrans send callback to backend
7. Backend update order status

---

## 12. SERVICE LAYER RULE

Example:

```php
class OrderService {
    public function createOrder($user, $data) {
        // handle checkout logic
    }
}
```

Rules:

* ALL business logic must be in Service
* Controller must stay thin
* No DB query inside Controller

---

## 13. UI DESIGN RULES

### Style:

* Minimal modern
* Coffee theme (brown, cream)
* Clean layout

### Components:

* Card
* Button
* Modal
* Toast
* Navbar

### Pages:

* Home
* Menu
* Product Detail
* Cart
* Checkout
* Invoice
* Login/Register
* Dashboard

---

## 14. VALIDATION RULES

* Use Form Request
* Validate ALL input
* No raw request usage

---

## 15. SECURITY RULES

* Use Sanctum token auth
* Protect API routes with middleware
* Never expose:

  * API keys
  * Midtrans keys
  * Database credentials

---

## 16. DO NOT

* ❌ Do NOT put logic in controller
* ❌ Do NOT query database in controller
* ❌ Do NOT skip validation
* ❌ Do NOT hardcode keys
* ❌ Do NOT return raw data (use Resource)
* ❌ Do NOT break REST structure

---

## 17. ENVIRONMENT VARIABLES

```
APP_NAME=LDK_CAFE
APP_ENV=local

DB_CONNECTION=mysql
DB_DATABASE=ldk_cafe
DB_USERNAME=root
DB_PASSWORD=

MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

SANCTUM_STATEFUL_DOMAINS=localhost
```

---

## 18. IMPORTANT INSTRUCTION FOR AI

You MUST:

* Use REST API architecture
* Use Service Layer pattern
* Use Repository pattern
* Use Form Request validation
* Use API Resource response
* Keep controller clean and minimal
* Follow scalable production structure

---

## 19. FINAL GOAL

Build a **production-ready cafe ordering system** similar to modern coffee shop apps with:

* Clean architecture
* Scalable backend
* Secure payment
* Modern UI
* Role-based system

---

END OF FILE

```

---

Kalau mau makin gila lagi (biar kayak project skripsi + startup level), gue bisa bantu:

- 🚀 Generate **migration Laravel langsung (siap paste)**
- 🚀 Generate **Controller + Service + Repository full**
- 🚀 Generate **Postman collection**
- 🚀 Generate **ERD diagram visual**
- 🚀 Generate **UI Blade + Tailwind + shadcn**

Tinggal bilang:
👉 **"lanjut generate backend full production"**
```
