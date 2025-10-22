# E-Commerce API Documentation

Base URL: `http://127.0.0.1:8001/api`

## Authentication Endpoints

### 1. Register User
**POST** `/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
  "message": "User registered successfully",
  "token": "1|abcdef123456...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2025-10-20T03:30:00.000000Z",
    "updated_at": "2025-10-20T03:30:00.000000Z"
  }
}
```

---

### 2. Login User
**POST** `/login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "message": "Login successful",
  "token": "2|xyz789...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

---

### 3. Logout User
**POST** `/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Logged out successfully"
}
```

---

### 4. Get User Profile
**GET** `/profile`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2025-10-20T03:30:00.000000Z",
    "updated_at": "2025-10-20T03:30:00.000000Z"
  }
}
```

---

### 5. Update User Profile
**PUT** `/profile`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body (all fields optional):**
```json
{
  "name": "John Updated",
  "email": "john.new@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Response (200):**
```json
{
  "message": "Profile updated successfully",
  "user": {
    "id": 1,
    "name": "John Updated",
    "email": "john.new@example.com"
  }
}
```

---

## Shopping Cart Endpoints

All cart endpoints require authentication (Bearer token).

### 1. View Cart
**GET** `/cart`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "cart": {
    "id": 1,
    "items": [
      {
        "id": 1,
        "product_id": 5,
        "product_name": "T-Shirt",
        "product_image": "products/tshirt.jpg",
        "quantity": 2,
        "price": "29.99",
        "subtotal": "59.98"
      },
      {
        "id": 2,
        "product_id": 8,
        "product_name": "Jeans",
        "product_image": "products/jeans.jpg",
        "quantity": 1,
        "price": "79.99",
        "subtotal": "79.99"
      }
    ],
    "total_quantity": 3,
    "total": "139.97"
  }
}
```

---

### 2. Add Item to Cart
**POST** `/cart`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "product_id": 5,
  "quantity": 2
}
```

**Response (201):**
```json
{
  "message": "Item added to cart successfully",
  "cart_item": {
    "id": 1,
    "cart_id": 1,
    "product_id": 5,
    "quantity": 2,
    "price": "29.99",
    "created_at": "2025-10-20T03:35:00.000000Z",
    "updated_at": "2025-10-20T03:35:00.000000Z"
  },
  "cart": {
    "total_quantity": 2,
    "total": "59.98"
  }
}
```

**Error Response (400) - Insufficient Stock:**
```json
{
  "message": "Insufficient stock available",
  "available_stock": 5
}
```

---

### 3. Update Cart Item Quantity
**PUT** `/cart/{itemId}`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "quantity": 3
}
```

**Response (200):**
```json
{
  "message": "Cart item updated successfully",
  "cart_item": {
    "id": 1,
    "cart_id": 1,
    "product_id": 5,
    "quantity": 3,
    "price": "29.99"
  },
  "cart": {
    "total_quantity": 3,
    "total": "89.97"
  }
}
```

---

### 4. Remove Item from Cart
**DELETE** `/cart/{itemId}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Item removed from cart successfully",
  "cart": {
    "total_quantity": 0,
    "total": "0.00"
  }
}
```

---

### 5. Clear Cart
**DELETE** `/cart`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Cart cleared successfully"
}
```

---

## Testing with cURL

### Register a new user:
```bash
curl -X POST http://127.0.0.1:8001/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Login:
```bash
curl -X POST http://127.0.0.1:8001/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

### Add item to cart (replace TOKEN with your actual token):
```bash
curl -X POST http://127.0.0.1:8001/api/cart \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -d '{
    "product_id": 1,
    "quantity": 2
  }'
```

### View cart:
```bash
curl -X GET http://127.0.0.1:8001/api/cart \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN"
```

---

## Error Responses

### Validation Error (422):
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

### Unauthorized (401):
```json
{
  "message": "Unauthenticated."
}
```

### Not Found (404):
```json
{
  "message": "No query results for model [App\\Models\\Product] 999"
}
```

---

## Database Schema

### Users Table
- id
- name
- email (unique)
- password (hashed)
- email_verified_at
- created_at, updated_at

### Carts Table
- id
- user_id (foreign key to users)
- created_at, updated_at

### Cart Items Table
- id
- cart_id (foreign key to carts, cascade on delete)
- product_id (foreign key to products, cascade on delete)
- quantity
- price (stored at time of adding to cart)
- created_at, updated_at

### Products Table
- id
- category_id (foreign key to categories)
- name
- slug
- description
- price
- stock
- image
- is_visible
- created_at, updated_at

### Categories Table
- id
- name
- slug
- description
- created_at, updated_at

### Orders Table
- id
- user_id (foreign key to users)
- status (pending, processing, shipped, delivered, cancelled)
- total_price
- shipping_address (JSON)
- customer_email
- customer_name
- created_at, updated_at

### Order Items Table
- id
- order_id (foreign key to orders, cascade on delete)
- product_id (foreign key to products, set null on delete)
- product_name
- quantity
- unit_price
- created_at, updated_at
