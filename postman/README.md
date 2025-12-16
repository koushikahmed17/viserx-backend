# Postman Collection for API

This folder contains the Postman collection for testing the Authentication, Category CRUD, and Product CRUD API endpoints.

## Import Instructions

1. Open Postman
2. Click on **Import** button (top left)
3. Select the `Auth_API_Collection.json` file
4. The collection will be imported with all endpoints

## Environment Setup

### Option 1: Use Collection Variables
The collection includes default variables:
- `base_url`: `http://localhost:8000` (default Laravel development server)
- `category_id`: (auto-set when creating or listing categories)
- `product_id`: (auto-set when creating or listing products)

You can modify these in Postman by:
1. Clicking on the collection name
2. Going to the **Variables** tab
3. Updating the variable values

### Option 2: Create a Postman Environment (Recommended)
1. Click on **Environments** in the left sidebar
2. Click **+** to create a new environment
3. Add the following variables:
   - `base_url`: `http://localhost:8000` (or your server URL)
   - `category_id`: (will be auto-set by test scripts)
   - `product_id`: (will be auto-set by test scripts)
4. Save the environment
5. Select the environment from the dropdown (top right)

## API Endpoints

### 1. Register
- **Method**: `POST`
- **URL**: `{{base_url}}/api/v1/register`
- **Auth**: None (Public)
- **Body**:
```json
{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "password": "password123",
    "role": "User"
}
```
- **Note**: `role` is optional. If not provided, defaults to "User". Valid values: "User", "Admin"
- **Response**: Returns user data and sets JWT token in cookie

### 2. Login
- **Method**: `POST`
- **URL**: `{{base_url}}/api/v1/login`
- **Auth**: None (Public)
- **Body**:
```json
{
    "email": "john.doe@example.com",
    "password": "password123"
}
```
- **Response**: Returns user data and sets JWT token in cookie

### 3. Logout
- **Method**: `POST`
- **URL**: `{{base_url}}/api/v1/logout`
- **Auth**: Required (JWT token in cookie or Authorization header)
- **Response**: Success message and clears token cookie

### 4. Me
- **Method**: `GET`
- **URL**: `{{base_url}}/api/v1/me`
- **Auth**: Required (JWT token in cookie or Authorization header)
- **Response**: Returns authenticated user's information

## Category API Endpoints

All category endpoints require authentication (JWT token in cookie or Authorization header).

### 1. Get All Categories
- **Method**: `GET`
- **URL**: `{{base_url}}/api/v1/categories`
- **Auth**: Required
- **Response**: Returns list of all categories ordered by creation date (newest first)
- **Note**: Automatically sets `category_id` variable from first category if available

### 2. Create Category
- **Method**: `POST`
- **URL**: `{{base_url}}/api/v1/categories`
- **Auth**: Required
- **Body**:
```json
{
    "name": "Electronics",
    "description": "Electronic products and gadgets"
}
```
- **Note**: `name` is required, `description` is optional
- **Response**: Returns created category data and automatically sets `category_id` variable

### 3. Get Category by ID
- **Method**: `GET`
- **URL**: `{{base_url}}/api/v1/categories/{{category_id}}`
- **Auth**: Required
- **Response**: Returns single category data
- **Note**: Uses `{{category_id}}` variable or replace with actual ID

### 4. Update Category
- **Method**: `PUT`
- **URL**: `{{base_url}}/api/v1/categories/{{category_id}}`
- **Auth**: Required
- **Body**:
```json
{
    "name": "Updated Electronics",
    "description": "Updated description for electronic products"
}
```
- **Note**: `name` is required, `description` is optional. Uses `{{category_id}}` variable or replace with actual ID

### 5. Delete Category
- **Method**: `DELETE`
- **URL**: `{{base_url}}/api/v1/categories/{{category_id}}`
- **Auth**: Required
- **Response**: Success message
- **Note**: Uses `{{category_id}}` variable or replace with actual ID

## Product API Endpoints

All product endpoints require authentication (JWT token in cookie or Authorization header).

### 1. Get All Products
- **Method**: `GET`
- **URL**: `{{base_url}}/api/v1/products`
- **Auth**: Required
- **Response**: Returns list of all products with their category information, ordered by creation date (newest first)
- **Note**: Automatically sets `product_id` variable from first product if available

### 2. Create Product
- **Method**: `POST`
- **URL**: `{{base_url}}/api/v1/products`
- **Auth**: Required
- **Body Type**: `form-data` (multipart/form-data)
- **Body Fields**:
  - `name` (required, text): Product name, max 255 characters
  - `description` (optional, text): Product description
  - `price` (required, text): Product price, numeric, minimum 0
  - `category_id` (required, text): Must exist in categories table
  - `stock` (optional, text): Stock quantity, integer, minimum 0, defaults to 0
  - `image` (optional, file): Image file upload
    - Allowed types: jpeg, png, jpg, gif, webp
    - Maximum size: 10MB
- **Note**: 
  - Use form-data in Postman (not raw JSON)
  - Image will be stored in `storage/app/public/products/`
  - Image URL will be returned in the response (e.g., `/storage/products/filename.jpg`)
- **Response**: Returns created product data with category information and automatically sets `product_id` variable

### 3. Get Product by ID
- **Method**: `GET`
- **URL**: `{{base_url}}/api/v1/products/{{product_id}}`
- **Auth**: Required
- **Response**: Returns single product data with category information
- **Note**: Uses `{{product_id}}` variable or replace with actual ID

### 4. Update Product
- **Method**: `POST` (with `_method: PUT` in form-data)
- **URL**: `{{base_url}}/api/v1/products/{{product_id}}`
- **Auth**: Required
- **Body Type**: `form-data` (multipart/form-data)
- **Body Fields**:
  - `_method` (required, text): Set to "PUT" for Laravel method spoofing
  - `name` (required, text): Product name, max 255 characters
  - `description` (optional, text): Product description
  - `price` (required, text): Product price, numeric, minimum 0
  - `category_id` (required, text): Must exist in categories table
  - `stock` (optional, text): Stock quantity, integer, minimum 0
  - `image` (optional, file): Image file upload
    - Allowed types: jpeg, png, jpg, gif, webp
    - Maximum size: 10MB
    - If provided, old image will be deleted and new one uploaded
- **Note**: 
  - Use form-data in Postman (not raw JSON)
  - Include `_method: PUT` field for Laravel method spoofing
  - If image is not provided, existing image will be kept
  - Uses `{{product_id}}` variable or replace with actual ID

### 5. Delete Product
- **Method**: `DELETE`
- **URL**: `{{base_url}}/api/v1/products/{{product_id}}`
- **Auth**: Required
- **Response**: Success message
- **Note**: Uses `{{product_id}}` variable or replace with actual ID

## Important Notes

### Cookie Handling in Postman
Since the API uses cookies for JWT token storage, you need to:

1. **Enable Cookie Management**:
   - Go to Postman Settings (gear icon)
   - Under **General**, make sure "Automatically follow redirects" is enabled
   - Cookies are automatically managed by Postman

2. **View Cookies**:
   - After login/register, you can view cookies by clicking on **Cookies** link below the address bar
   - Or go to **Cookies** tab in the request

3. **Manual Token Usage** (Alternative):
   - If cookies don't work, you can manually add the token to the Authorization header:
     - Type: Bearer Token
     - Token: (paste your JWT token)

### Testing Flow

#### Authentication Flow:
1. **First, Register a new user** (or use an existing one)
2. **Login** to get the JWT token (stored in cookie)
3. **Test Me endpoint** to verify authentication
4. **Test Logout** to invalidate the token

#### Category CRUD Flow:
1. **Login** first to get authenticated
2. **Get All Categories** to see existing categories (or create one first)
3. **Create Category** to add a new category (automatically sets `category_id`)
4. **Get Category by ID** to view a specific category
5. **Update Category** to modify category details
6. **Delete Category** to remove a category

#### Product CRUD Flow:
1. **Login** first to get authenticated
2. **Create a Category** first (needed for products)
3. **Get All Products** to see existing products (or create one first)
4. **Create Product** to add a new product using form-data (automatically sets `product_id`, requires `category_id`)
   - Use form-data body type in Postman
   - Select an image file for the `image` field
5. **Get Product by ID** to view a specific product with category info
6. **Update Product** to modify product details using form-data
7. **Delete Product** to remove a product

**Important**: Before uploading images, make sure to create the storage link:
```bash
php artisan storage:link
```
This creates a symbolic link from `public/storage` to `storage/app/public`, allowing uploaded images to be accessible via the web.

### Expected Responses

#### Success Response Format (Auth):
```json
{
    "success": true,
    "message": "Success message",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@example.com",
        "role": "User"
    }
}
```

#### Success Response Format (Category):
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

#### List Response Format (Categories):
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Electronics",
            "description": "Electronic products and gadgets",
            "created_at": "2025-12-15T08:37:03.000000Z",
            "updated_at": "2025-12-15T08:37:03.000000Z"
        }
    ]
}
```

#### Success Response Format (Product):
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
        "image": "https://example.com/laptop.jpg",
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

#### List Response Format (Products):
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
            "image": "https://example.com/laptop.jpg",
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

#### Error Response Format:
```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": ["Error details"]
    }
}
```

## Troubleshooting

### Cookies Not Working
- Make sure you're using the same domain/URL
- Check Postman's cookie settings
- Try using Authorization header instead (Bearer token)

### 401 Unauthorized
- Make sure you've logged in first
- Check if the token cookie is present
- Verify the token hasn't expired

### 422 Validation Error
- Check the request body format
- Ensure all required fields are present
- For Auth: Verify email format and password length (min 6 characters)
- For Category: Ensure `name` field is provided and is a string (max 255 characters)
- For Product: 
  - Ensure `name` (required), `price` (required, numeric, min 0), and `category_id` (required, must exist) are provided
  - Verify `category_id` exists in the categories table
  - Check that `price` is a valid number and not negative
  - Verify `stock` is a non-negative integer if provided
  - For image uploads: Ensure file is one of the allowed types (jpeg, png, jpg, gif, webp) and size is under 10MB
  - Make sure you're using form-data (not raw JSON) for Create/Update Product endpoints

### 404 Not Found (Category)
- Verify the category ID exists
- Check if you're using the correct `{{category_id}}` variable
- Make sure you've created a category first before trying to get/update/delete

### 404 Not Found (Product)
- Verify the product ID exists
- Check if you're using the correct `{{product_id}}` variable
- Make sure you've created a product first before trying to get/update/delete

### Foreign Key Constraint (Product)
- When creating/updating a product, ensure the `category_id` exists
- Create a category first before creating products
- If you delete a category, all associated products will be deleted (cascade delete)

