# 🛒 E-Commerce Mini System (Backend API)
A simple **Laravel 12** e-commerce backend built using **JWT Authentication**, featuring:
- User authentication  
- Product management  
- Order creation with stock validation  

This repository contains **Part 1 (Backend)** of the full-stack task.

---

# 🚀 Features
### 🔐 Authentication (JWT)
- Register
- Login
- Logout
- Get logged user info

### 📦 Products Module
- List all products  
- Create a product  
- Update product  
- Delete product  
- Business Rule:  
  - If `stock = 0` → `status = out_of_stock`  
  - Else → `available`

### 🧾 Orders Module
- Create an order  
- Validate stock  
- Deduct the stock after order  
- Create order items  
- Return summary (order id, total, items)

---

# 📁 Tech Stack
- **Laravel 12**
- **PHP 8.2+**
- **MySQL**
- **tymon/jwt-auth** (JWT)

---

# 📦 Installation & Setup

### 1️⃣ Clone the project
git clone https://github.com/yourusername/ecommerce-backend.git
cd ecommerce-backend

2️⃣ Install dependencies
composer install

3️⃣ Environment setup
  Make a copy of .env.example:
    cp .env.example .env

Generate app key:
php artisan key:generate


4️⃣ Configure database
  In .env, update:
  DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=

5️⃣ Install JWT package
composer require tymon/jwt-auth

Publish JWT config:
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"

Generate secret key:
php artisan jwt:secret

6️⃣ Run migrations
php artisan migrate


# 🔐 Authentication Endpoints

| Method | Endpoint              | Description            |
|--------|------------------------|------------------------|
| POST   | /api/auth/register    | Create a new user      |
| POST   | /api/auth/login       | Login & get token      |
| POST   | /api/auth/logout      | Logout (requires token)|
| Get   | /api/auth/me      | Me (requires token)|

Example — Register
{
  "name": "Mohamed",
  "email": "mohamed@example.com",
  "password": "123456"
}

Example — Login response
{
  "status": "success",
  "message": "User Logged In Successfully",
  "token": "your.jwt.token"
}

# 📦 Product Endpoints

| Method | Endpoint               | Description        |
|--------|-------------------------|--------------------|
| GET    | /api/products           | List all products  |
| POST   | /api/products           | Create product     |
| PUT    | /api/products/{id}      | Update product     |
| DELETE | /api/products/{id}      | Delete product     |


Example — Create Product
{
  "name": "Laptop",
  "description": "High speed laptop",
  "price": 5000,
  "stock": 10
}

# 🧾 Order Endpoint

| Method | Endpoint      | Description     |
|--------|---------------|-----------------|
| POST   | /api/orders   | Create an order |

### Requirements
- Validate product stock  
- Deduct stock after order  
- Save order items  
- Return order summary  

### Example — Create Order (raw JSON in Postman)

{
  "address": "Cairo",
  "phone": "01012345678",
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 3, "quantity": 1 }
  ]
}


    
## Example response:
      {
      "message": "Order created successfully",
      "order_id": 12,
      "total": 5600,
  "items": [
    {
      "product_id": 1,
      "quantity": 2,
      "subtotal": 4000
    }
  ]
}

🗄 Database Diagram

Users
---------
id
name
email
password

Products
---------
id
name
description
price
stock
status

Orders
---------
id
user_id (FK)
address
phone
total

OrderItems
---------
id
order_id (FK)
product_id (FK)
quantity
price
subtotal



## ERD Diagram
  ![ERD Diagram](diagrams/ERD.png)

## Relational Schema (RS)
  ![Relational Schema](diagrams/RS.png)


## 📝 Notes

- All protected routes use auth:api via JWT.

- Token must be sent in header:

      Authorization: Bearer <token>
  
If product stock reaches 0, its status automatically becomes out_of_stock.

## ✔ Completed Backend Deliverables

Laravel API

JWT Authentication

CRUD for products

Order creation with stock validation

README (this file)

DB schema

