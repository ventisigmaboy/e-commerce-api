# Flutter-Laravel API Endpoints Mapping

Base URL: `http://127.0.0.1:8001/api`

## ✅ Authentication Endpoints

### 1. Register
**Flutter:** `ApiConstants.register` → `/auth/register`  
**Laravel:** `POST /api/auth/register`

```json
// Request
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}

// Response
{
  "message": "User registered successfully",
  "token": "1|abc123...",
  "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```

### 2. Login
**Flutter:** `ApiConstants.login` → `/auth/login`  
**Laravel:** `POST /api/auth/login`

```json
// Request
{
  "email": "john@example.com",
  "password": "password123"
}

// Response
{
  "message": "Login successful",
  "token": "2|xyz789...",
  "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```

### 3. Logout
**Flutter:** `ApiConstants.logout` → `/auth/logout`  
**Laravel:** `POST /api/auth/logout`  
**Headers:** `Authorization: Bearer {token}`

```json
// Response
{
  "message": "Logged out successfully"
}
```

### 4. User Profile
**Flutter:** `ApiConstants.userProfile` → `/auth/user`  
**Laravel:** `GET /api/auth/user`  
**Headers:** `Authorization: Bearer {token}`

```json
// Response
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2025-10-20T03:30:00.000000Z"
  }
}
```

---

## ✅ Product Endpoints

### 1. Get All Products
**Flutter:** `ApiConstants.products` → `/products`  
**Laravel:** `GET /api/products?per_page=15&category_id=1`

```json
// Response (Paginated)
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "T-Shirt",
      "slug": "t-shirt",
      "description": "Cotton t-shirt",
      "price": "29.99",
      "stock": 100,
      "image": "products/tshirt.jpg",
      "is_visible": true,
      "category": {
        "id": 1,
        "name": "Clothing"
      }
    }
  ],
  "per_page": 15,
  "total": 50
}
```

### 2. Get Single Product
**Laravel:** `GET /api/products/{id}`

```json
// Response
{
  "product": {
    "id": 1,
    "name": "T-Shirt",
    "price": "29.99",
    "stock": 100,
    "category": { "id": 1, "name": "Clothing" }
  }
}
```

### 3. Popular Products
**Flutter:** `ApiConstants.popularProducts` → `/products/popular`  
**Laravel:** `GET /api/products/popular`

```json
// Response
{
  "products": [
    { "id": 1, "name": "T-Shirt", "price": "29.99" }
  ]
}
```

### 4. Special Offers
**Flutter:** `ApiConstants.specialOffers` → `/products/special-offers`  
**Laravel:** `GET /api/products/special-offers`

```json
// Response
{
  "products": [
    { "id": 2, "name": "Discounted Item", "price": "19.99" }
  ]
}
```

---

## ✅ Category Endpoints

### 1. Get All Categories
**Flutter:** `ApiConstants.categories` → `/categories`  
**Laravel:** `GET /api/categories`

```json
// Response
{
  "categories": [
    {
      "id": 1,
      "name": "Clothing",
      "slug": "clothing",
      "description": "All clothing items",
      "products_count": 25
    }
  ]
}
```

### 2. Get Single Category
**Laravel:** `GET /api/categories/{id}`

```json
// Response
{
  "category": {
    "id": 1,
    "name": "Clothing",
    "products": [
      { "id": 1, "name": "T-Shirt", "price": "29.99" }
    ]
  }
}
```

---

## ✅ Banner Endpoints

### Get Banners
**Flutter:** `ApiConstants.banners` → `/banners`  
**Laravel:** `GET /api/banners`

```json
// Response
{
  "banners": [
    {
      "id": 1,
      "title": "T-Shirt",
      "image": "products/tshirt.jpg",
      "description": "Cotton t-shirt",
      "link": "/products/1"
    }
  ]
}
```

---

## ✅ Cart Endpoints (Protected)

**All cart endpoints require:** `Authorization: Bearer {token}`

### 1. View Cart
**Flutter:** `ApiConstants.cart` → `/cart`  
**Laravel:** `GET /api/cart`

```json
// Response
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
      }
    ],
    "total_quantity": 2,
    "total": "59.98"
  }
}
```

### 2. Add Item to Cart
**Flutter:** `ApiConstants.cartAddItem` → `/cart/items`  
**Laravel:** `POST /api/cart/items`

```json
// Request
{
  "product_id": 5,
  "quantity": 2
}

// Response
{
  "message": "Item added to cart successfully",
  "cart_item": { "id": 1, "product_id": 5, "quantity": 2, "price": "29.99" },
  "cart": { "total_quantity": 2, "total": "59.98" }
}
```

### 3. Update Cart Item
**Flutter:** `ApiConstants.cartUpdateItem` → `/cart/items/{itemId}`  
**Laravel:** `PUT /api/cart/items/{itemId}`

```json
// Request
{
  "quantity": 3
}

// Response
{
  "message": "Cart item updated successfully",
  "cart_item": { "id": 1, "quantity": 3 },
  "cart": { "total_quantity": 3, "total": "89.97" }
}
```

### 4. Remove Cart Item
**Flutter:** `ApiConstants.cartRemoveItem` → `/cart/items/{itemId}`  
**Laravel:** `DELETE /api/cart/items/{itemId}`

```json
// Response
{
  "message": "Item removed from cart successfully",
  "cart": { "total_quantity": 0, "total": "0.00" }
}
```

### 5. Clear Cart
**Laravel:** `DELETE /api/cart`

```json
// Response
{
  "message": "Cart cleared successfully"
}
```

---

## ✅ Order Endpoints (Protected)

**All order endpoints require:** `Authorization: Bearer {token}`

### 1. Get All Orders
**Flutter:** `ApiConstants.orders` → `/orders`  
**Laravel:** `GET /api/orders`

```json
// Response
{
  "orders": [
    {
      "id": 1,
      "status": "pending",
      "total_price": "59.98",
      "customer_name": "John Doe",
      "customer_email": "john@example.com",
      "shipping_address": {
        "street": "123 Main St",
        "city": "New York",
        "state": "NY",
        "zip": "10001",
        "country": "USA"
      },
      "items": [
        {
          "id": 1,
          "product_name": "T-Shirt",
          "quantity": 2,
          "unit_price": "29.99"
        }
      ],
      "created_at": "2025-10-20T03:30:00.000000Z"
    }
  ]
}
```

### 2. Get Single Order
**Laravel:** `GET /api/orders/{id}`

```json
// Response
{
  "order": {
    "id": 1,
    "status": "pending",
    "total_price": "59.98",
    "items": [...]
  }
}
```

### 3. Checkout
**Flutter:** `ApiConstants.checkout` → `/checkout`  
**Laravel:** `POST /api/checkout`

```json
// Request
{
  "shipping_address": {
    "street": "123 Main St",
    "city": "New York",
    "state": "NY",
    "zip": "10001",
    "country": "USA"
  },
  "customer_name": "John Doe",
  "customer_email": "john@example.com"
}

// Response
{
  "message": "Order placed successfully",
  "order": {
    "id": 1,
    "status": "pending",
    "total_price": "59.98",
    "items": [...]
  }
}
```

---

## 🔧 Flutter Integration Example

```dart
import 'package:dio/dio.dart';

class ApiService {
  final Dio _dio = Dio(BaseOptions(
    baseUrl: ApiConstants.baseUrl,
    connectTimeout: Duration(milliseconds: ApiConstants.connectTimeout),
    receiveTimeout: Duration(milliseconds: ApiConstants.receiveTimeout),
  ));

  // Add token to headers
  void setAuthToken(String token) {
    _dio.options.headers[ApiConstants.authorization] = 
      '${ApiConstants.bearer} $token';
  }

  // Login
  Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await _dio.post(
      ApiConstants.login,
      data: {'email': email, 'password': password},
    );
    return response.data;
  }

  // Get Products
  Future<Map<String, dynamic>> getProducts({int page = 1}) async {
    final response = await _dio.get(
      ApiConstants.products,
      queryParameters: {'page': page, 'per_page': 15},
    );
    return response.data;
  }

  // Add to Cart
  Future<Map<String, dynamic>> addToCart(int productId, int quantity) async {
    final response = await _dio.post(
      ApiConstants.cartAddItem,
      data: {'product_id': productId, 'quantity': quantity},
    );
    return response.data;
  }

  // Checkout
  Future<Map<String, dynamic>> checkout(Map<String, dynamic> data) async {
    final response = await _dio.post(ApiConstants.checkout, data: data);
    return response.data;
  }
}
```

---

## 📝 Error Responses

### Validation Error (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### Unauthorized (401)
```json
{
  "message": "Unauthenticated."
}
```

### Not Found (404)
```json
{
  "message": "No query results for model [App\\Models\\Product] 999"
}
```

### Insufficient Stock (400)
```json
{
  "message": "Insufficient stock available",
  "available_stock": 5
}
```

---

## ✅ Endpoint Checklist

- ✅ `/auth/register` - Register user
- ✅ `/auth/login` - Login user
- ✅ `/auth/logout` - Logout user
- ✅ `/auth/user` - Get user profile
- ✅ `/products` - Get all products
- ✅ `/products/{id}` - Get single product
- ✅ `/products/popular` - Get popular products
- ✅ `/products/special-offers` - Get special offers
- ✅ `/categories` - Get all categories
- ✅ `/categories/{id}` - Get single category
- ✅ `/banners` - Get banners
- ✅ `/cart` - View cart
- ✅ `/cart/items` - Add to cart
- ✅ `/cart/items/{itemId}` - Update cart item
- ✅ `/cart/items/{itemId}` - Remove cart item
- ✅ `/orders` - Get all orders
- ✅ `/orders/{id}` - Get single order
- ✅ `/checkout` - Place order

**All endpoints are now aligned with your Flutter ApiConstants!** 🎉
