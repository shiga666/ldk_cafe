# LDK Cafe API Documentation

## Base URL: `http://localhost/api`

### Security & Authentication
- **Sanctum Token**: Most protected routes require an `Authorization: Bearer <token>` header.
- **CSRF Protection**: For SPA usage, use the standard Laravel Sanctum cookie-based CSRF protection.
- **Role-Based Access**: Some routes are restricted to specific roles (`member`, `cashier`, `chef`, `superadmin`).

---

### 1. Authentication

#### Register
- **POST** `/auth/register`
- **Body**: `name`, `email`, `password`, `password_confirmation`

#### Login
- **POST** `/auth/login`
- **Body**: `email`, `password`
- **Response**: Returns `user` and `token`.

#### Profile
- **GET** `/auth/me` (Auth Required)

#### Logout
- **POST** `/auth/logout` (Auth Required)

---

### 2. Products

#### Get All Products
- **GET** `/products` (Public)

#### Get Product Detail
- **GET** `/products/{id}` (Public)

#### Get Product Reviews
- **GET** `/products/{id}/reviews` (Public)

#### Create Product
- **POST** `/products` (Superadmin Only)
- **Body**: `name`, `description`, `price`, `category`, `stock`, `image`

---

### 3. Cart

#### Get Cart
- **GET** `/cart` (Auth Required)

#### Add Item to Cart
- **POST** `/cart/add` (Auth Required)
- **Body**: `product_id`, `quantity`

#### Update Cart Quantity
- **PUT** `/cart/update` (Auth Required)
- **Body**: `product_id`, `quantity`

#### Remove Item
- **DELETE** `/cart/remove` (Auth Required)
- **Body**: `product_id`

---

### 4. Orders & Checkout

#### Checkout (Create Order)
- **POST** `/orders` (Auth Required)
- **Body**: `payment_method` (optional, default: `midtrans`)

#### Get Orders
- **GET** `/orders` (Auth Required)
- *Members get their own orders, Cashier/Admin get all.*

#### Update Order Status
- **PUT** `/orders/{id}/status` (Cashier/Chef/Admin Only)
- **Body**: `status` (`pending`, `paid`, `processing`, `ready`, `completed`, `cancelled`)

---

### 5. Payment

#### Create Midtrans Transaction
- **POST** `/payment/midtrans` (Auth Required)
- **Body**: `order_id`
- **Response**: Returns `snap_token`.

#### Midtrans Callback
- **POST** `/payment/callback` (Public/Midtrans)
- *Used by Midtrans to notify payment status.*

---

### 6. Reviews

#### Submit Review
- **POST** `/reviews` (Auth Required)
- **Body**: `product_id`, `rating` (1-5), `comment`

---

### Default Login for Testing:
- **Admin**: `admin@ldkcafe.com` / `password`
- **Cashier**: `cashier@ldkcafe.com` / `password`
- **Member**: `john@example.com` / `password`
