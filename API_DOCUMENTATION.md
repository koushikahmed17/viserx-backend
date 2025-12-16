# API Documentation

## Authentication APIs

### Register
**POST** `/api/v1/register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "role": "User"
}
```

**Response:**
```json
{
    "success": true,
    "message": "User registered successfully",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "User"
    }
}
```

---

### Login
**POST** `/api/v1/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "User"
    }
}
```

---

### Logout
**POST** `/api/v1/logout`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "message": "User logged out successfully"
}
```

---

### Me
**GET** `/api/v1/me`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "User"
    }
}
```

---

## Category APIs

### Get All Categories
**GET** `/api/v1/categories`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Electronics",
            "description": "Electronic products",
            "created_at": "2025-12-15T08:37:03.000000Z",
            "updated_at": "2025-12-15T08:37:03.000000Z"
        }
    ]
}
```

---

### Create Category
**POST** `/api/v1/categories`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Request Body:**
```json
{
    "name": "Electronics",
    "description": "Electronic products and gadgets"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Category created successfully",
    "data": {
        "id": 1,
        "name": "Electronics",
        "description": "Electronic products and gadgets",
        "created_at": "2025-12-15T08:37:03.000000Z",
        "updated_at": "2025-12-15T08:37:03.000000Z"
    }
}
```

---

### Get Category by ID
**GET** `/api/v1/categories/{id}`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Electronics",
        "description": "Electronic products",
        "created_at": "2025-12-15T08:37:03.000000Z",
        "updated_at": "2025-12-15T08:37:03.000000Z"
    }
}
```

---

### Update Category
**PUT** `/api/v1/categories/{id}`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Request Body:**
```json
{
    "name": "Updated Electronics",
    "description": "Updated description"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Category updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Electronics",
        "description": "Updated description",
        "created_at": "2025-12-15T08:37:03.000000Z",
        "updated_at": "2025-12-15T08:40:00.000000Z"
    }
}
```

---

### Delete Category
**DELETE** `/api/v1/categories/{id}`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "message": "Category deleted successfully"
}
```

---

## Product APIs

### Get All Products
**GET** `/api/v1/products`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Laptop",
            "description": "High-performance laptop",
            "price": "999.99",
            "category_id": 1,
            "stock": 50,
            "image": "/storage/products/image.jpg",
            "created_at": "2025-12-15T08:49:09.000000Z",
            "updated_at": "2025-12-15T08:49:09.000000Z",
            "category": {
                "id": 1,
                "name": "Electronics",
                "description": "Electronic products",
                "created_at": "2025-12-15T08:37:03.000000Z",
                "updated_at": "2025-12-15T08:37:03.000000Z"
            }
        }
    ]
}
```

---

### Create Product
**POST** `/api/v1/products`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Request Body:** (form-data)
```
name: Laptop
description: High-performance laptop
price: 999.99
category_id: 1
stock: 50
image: [file] (optional, jpeg/png/jpg/gif/webp, max 10MB)
```

**Response:**
```json
{
    "success": true,
    "message": "Product created successfully",
    "data": {
        "id": 1,
        "name": "Laptop",
        "description": "High-performance laptop",
        "price": "999.99",
        "category_id": 1,
        "stock": 50,
        "image": "/storage/products/image.jpg",
        "created_at": "2025-12-15T08:49:09.000000Z",
        "updated_at": "2025-12-15T08:49:09.000000Z",
        "category": {
            "id": 1,
            "name": "Electronics",
            "description": "Electronic products",
            "created_at": "2025-12-15T08:37:03.000000Z",
            "updated_at": "2025-12-15T08:37:03.000000Z"
        }
    }
}
```

---

### Get Product by ID
**GET** `/api/v1/products/{id}`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Laptop",
        "description": "High-performance laptop",
        "price": "999.99",
        "category_id": 1,
        "stock": 50,
        "image": "/storage/products/image.jpg",
        "created_at": "2025-12-15T08:49:09.000000Z",
        "updated_at": "2025-12-15T08:49:09.000000Z",
        "category": {
            "id": 1,
            "name": "Electronics",
            "description": "Electronic products",
            "created_at": "2025-12-15T08:37:03.000000Z",
            "updated_at": "2025-12-15T08:37:03.000000Z"
        }
    }
}
```

---

### Update Product
**PUT** `/api/v1/products/{id}`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Request Body:** (form-data)
```
_method: PUT
name: Updated Laptop
description: Updated high-performance laptop
price: 1099.99
category_id: 1
stock: 45
image: [file] (optional, jpeg/png/jpg/gif/webp, max 10MB)
```

**Response:**
```json
{
    "success": true,
    "message": "Product updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Laptop",
        "description": "Updated high-performance laptop",
        "price": "1099.99",
        "category_id": 1,
        "stock": 45,
        "image": "/storage/products/updated-image.jpg",
        "created_at": "2025-12-15T08:49:09.000000Z",
        "updated_at": "2025-12-15T08:50:00.000000Z",
        "category": {
            "id": 1,
            "name": "Electronics",
            "description": "Electronic products",
            "created_at": "2025-12-15T08:37:03.000000Z",
            "updated_at": "2025-12-15T08:37:03.000000Z"
        }
    }
}
```

---

### Delete Product
**DELETE** `/api/v1/products/{id}`

**Headers:** Authorization required (JWT token in cookie or Bearer token)

**Response:**
```json
{
    "success": true,
    "message": "Product deleted successfully"
}
```

---

## Error Responses

### Validation Error (422)
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "field_name": ["The field name is required."]
    }
}
```

### Unauthorized (401)
```json
{
    "success": false,
    "message": "User not authenticated"
}
```

### Not Found (404)
```json
{
    "success": false,
    "message": "Resource not found"
}
```

