# Product Inventory App Setup Guide

## Prerequisites
- XAMPP running with Apache and MySQL
- PHPMyAdmin accessible at `http://localhost/phpmyadmin`

## Setup Steps

### 1. Database Setup
1. Open PHPMyAdmin at `http://localhost/phpmyadmin`
2. Run the SQL from `database_schema.sql` to create the database and table
3. Verify the `product_inventory` database and `products` table are created

### 2. PHP API Setup
1. Copy `add_product.php` to your XAMPP htdocs folder (usually `C:\xampp\htdocs\`)
2. The API will be accessible at `http://localhost/add_product.php`

### 3. Vue App Setup
1. Install dependencies: `npm install`
2. Start the development server: `npm run dev`
3. Navigate to `http://localhost:5173/add-product` to access the form

### 4. Testing the Integration
1. Fill out the product form
2. Submit the form
3. Check PHPMyAdmin to verify the product was added to the database
4. You should see a success message in the Vue app

## API Endpoints

### POST /add_product.php
Adds a new product to the database.

**Request Body (JSON):**
```json
{
  "name": "Product Name",
  "description": "Product description",
  "price": 29.99,
  "quantity": 50,
  "category": "Electronics",
  "sku": "SKU001",
  "is_active": true
}
```

**Response:**
```json
{
  "success": true,
  "message": "Product added successfully",
  "product_id": 1,
  "data": { ... }
}
```

## Troubleshooting

### CORS Issues
- Make sure the PHP file is in the correct location
- Check that XAMPP Apache is running
- Verify the API URL in the Vue component matches your setup

### Database Connection Issues
- Verify MySQL is running in XAMPP
- Check database credentials in `add_product.php`
- Ensure the `product_inventory` database exists

### Vue App Issues
- Check browser console for errors
- Verify Axios is properly configured
- Make sure the development server is running
