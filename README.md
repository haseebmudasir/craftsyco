<<<<<<< HEAD
# CraftsyCo - E-Commerce Platform

A modern, feature-rich e-commerce platform built with Laravel 12, featuring complete CRUD operations, AJAX integration, and comprehensive RESTful APIs.

## 📋 Table of Contents

- [Project Overview](#project-overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Prerequisites](#prerequisites)
- [Setup Instructions](#setup-instructions)
- [Usage Guide](#usage-guide)
- [API Documentation](#api-documentation)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)

---

## 🎯 Project Overview

CraftsyCo is a full-stack e-commerce platform designed for managing and selling customized products, gifts, and general merchandise. The platform includes:

- **Complete CRUD Operations** for Products, Categories, Reviews, and Contacts
- **AJAX-powered Search** with real-time filtering
- **Dynamic Product Filtering** with sorting and pagination
- **RESTful APIs** for all modules with relationship support
- **Admin Panel** for managing products, categories, and reviews
- **User Authentication** with role-based access control
- **Responsive Design** with modern UI/UX

### Key Modules

1. **Products Module** - Manage product inventory with categories and reviews
2. **Categories Module** - Organize products into categories
3. **Reviews Module** - Customer reviews with approval system
4. **Contacts Module** - Contact form submissions management

---

## ✨ Features

### CRUD Implementation
- ✅ Complete Create, Read, Update, Delete operations for all modules
- ✅ Relationship support (Product ↔ Category, Product ↔ Reviews)
- ✅ Image upload and management
- ✅ Validation and error handling

### AJAX Integration
- ✅ Real-time search bar with debounced input
- ✅ Dynamic product filtering (sort, price range)
- ✅ AJAX pagination with "Load More"
- ✅ Category-based filtering
- ✅ Mobile-responsive search

### API Implementation
- ✅ RESTful APIs for Products, Categories, and Reviews
- ✅ Public and protected endpoints
- ✅ Relationship data included in responses
- ✅ Pagination support
- ✅ Authentication via Laravel Sanctum

---

## 🛠 Technology Stack

### Backend
- **PHP 8.2+**
- **Laravel 12**
- **Laravel Jetstream** - Authentication scaffolding
- **Laravel Sanctum** - API authentication
- **Laravel Livewire** - Dynamic components

### Frontend
- **Tailwind CSS** - Utility-first CSS framework
- **Vite** - Build tool and dev server
- **Axios** - HTTP client for AJAX requests
- **Alpine.js** - Lightweight JavaScript framework (via Livewire)

### Database
- **SQLite** (default) or **MySQL/PostgreSQL**
- **Eloquent ORM** - Database abstraction

---

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.2 or higher** with extensions:
  - BCMath
  - Ctype
  - cURL
  - DOM
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PCRE
  - PDO
  - Tokenizer
  - XML
- **Composer** - PHP dependency manager
- **Node.js 18+** and **npm** - For frontend assets
- **Git** - Version control

### Optional
- **MySQL/PostgreSQL** - If not using SQLite
- **PHPUnit** - For running tests

---

## 🚀 Setup Instructions

### 1. Clone the Repository

```bash
git clone <repository-url>
cd craftsyco
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the environment file and configure it:

```bash
cp .env.example .env
```

Edit `.env` file and set your configuration:

```env
APP_NAME=CraftsyCo
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration (SQLite - default)
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite

# OR use MySQL/PostgreSQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=craftsyco_db
# DB_USERNAME=root
# DB_PASSWORD=

# Mail Configuration (optional)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Setup

**For SQLite (default):**
```bash
# Ensure database file exists
touch database/database.sqlite
```

**For MySQL/PostgreSQL:**
```bash
# Create database manually, then run migrations
```

Run migrations:
```bash
php artisan migrate
```

### 6. Create Storage Link

Link the storage directory for file uploads:

```bash
php artisan storage:link
```

### 7. Install Frontend Dependencies

```bash
npm install
```

### 8. Build Frontend Assets

**For development:**
```bash
npm run dev
```

**For production:**
```bash
npm run build
```

### 9. Create Admin User

You can create an admin user using Laravel Tinker:

```bash
php artisan tinker
```

Then run:
```php
$user = \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@craftsyco.com',
    'password' => bcrypt('password'),
    'usertype' => '1'
]);
```

### 10. Start Development Server

**Option 1: Using Laravel's built-in server**
```bash
php artisan serve
```

**Option 2: Using the dev script (includes queue, logs, and vite)**
```bash
composer run dev
```

The application will be available at `http://localhost:8000`

### Quick Setup Script

Alternatively, use the provided setup script:

```bash
composer run setup
```

This will:
- Install Composer dependencies
- Copy `.env.example` to `.env` (if not exists)
- Generate application key
- Run migrations
- Install npm dependencies
- Build frontend assets

---

## 📖 Usage Guide

### Admin Panel

#### Accessing Admin Panel

1. Log in with an admin account (`usertype = '1'`)
2. Navigate to `/admin`
3. You'll see the admin dashboard with:
   - Product management
   - Category management
   - Review management
   - Contact message management

#### Managing Products

**Create Product:**
1. Go to `/admin`
2. Fill in the "Add Product" form:
   - Name
   - Category (General, Gifts, Customized, or custom category)
   - Description
   - Price
   - Image (optional)
3. Click "Add Product"

**Update Product:**
1. Find the product in the products table
2. Edit fields inline
3. Click "Update" button

**Delete Product:**
1. Find the product in the products table
2. Click "Delete" button
3. Confirm deletion

#### Managing Categories

**Create Category:**
1. Go to `/admin`
2. Fill in the "Add Category" form:
   - Name
   - Description (optional)
   - Active status
3. Click "Add Category"

**Update/Delete Category:**
- Similar to product management

#### Managing Reviews

1. Navigate to `/admin/reviews`
2. View all reviews with product and user information
3. Approve reviews by clicking "Approve"
4. Delete reviews by clicking "Delete"

### Frontend Features

#### Product Search

1. Use the search bar in the navigation menu
2. Type product name to search
3. Filter by category using the dropdown
4. Results appear in real-time as you type

#### Product Filtering (Customized Page)

1. Navigate to `/customized`
2. Use filter controls:
   - **Sort by:** Latest, Price (Low-High), Price (High-Low), Name (A-Z)
   - **Price Range:** Set minimum and maximum price
3. Click "Apply Filters" or filters apply automatically on sort change
4. Click "Load More" to load additional products

#### Viewing Products

- **Home Page (`/`):** Latest products from gifts and customized categories
- **Gifts Page (`/gifts`):** All gift products
- **Customized Page (`/customized`):** All customized products with filtering
- **Products Page (`/products`):** General category products
- **Category Pages (`/category/{slug}`):** Products in specific category
- **Product Detail (`/product/{id}`):** Individual product with reviews

#### Submitting Reviews

1. Navigate to a product detail page
2. Scroll to the reviews section
3. Fill in the review form:
   - Name
   - Email (optional if logged in)
   - Rating (1-5 stars)
   - Comment
   - Image (optional)
4. Submit review
   - Authenticated users: Review is auto-approved
   - Guests: Review requires admin approval

#### Contact Form

1. Navigate to `/contact`
2. Fill in the contact form:
   - Name
   - Email
   - Message
3. Submit the form

---

## 🔌 API Documentation

### Base URL

```
http://localhost:8000/api/v1
```

### Authentication

Protected endpoints require authentication via Laravel Sanctum. Include the token in the Authorization header:

```
Authorization: Bearer {your-token}
```

### Products API

#### List Products
```http
GET /api/v1/products
```

**Query Parameters:**
- `category` - Filter by category name
- `category_id` - Filter by category ID
- `search` - Search by product name
- `min_price` - Minimum price filter
- `max_price` - Maximum price filter
- `per_page` - Items per page (default: 15)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Product Name",
      "category": "gifts",
      "category_id": 1,
      "description": "Product description",
      "price": "99.99",
      "image": "products/image.jpg",
      "category": { ... },
      "reviews": [ ... ]
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 75
  }
}
```

#### Get Single Product
```http
GET /api/v1/products/{id}
```

#### Create Product (Authenticated)
```http
POST /api/v1/products
Content-Type: multipart/form-data

{
  "name": "Product Name",
  "category": "gifts",
  "category_id": 1,
  "description": "Description",
  "price": 99.99,
  "image": [file]
}
```

#### Update Product (Authenticated)
```http
PUT /api/v1/products/{id}
```

#### Delete Product (Authenticated)
```http
DELETE /api/v1/products/{id}
```

### Categories API

#### List Categories
```http
GET /api/v1/categories
```

**Query Parameters:**
- `active` - Filter active categories (true/false)
- `search` - Search by name
- `per_page` - Items per page

#### Get Category Products
```http
GET /api/v1/categories/{id}/products
```

### Reviews API

#### List Reviews
```http
GET /api/v1/reviews
```

**Query Parameters:**
- `product_id` - Filter by product
- `approved` - Filter approved reviews (true/false)
- `rating` - Filter by rating (1-5)
- `user_id` - Filter by user
- `per_page` - Items per page

#### Create Review
```http
POST /api/v1/reviews
Content-Type: multipart/form-data

{
  "product_id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "rating": 5,
  "comment": "Great product!",
  "image": [file]
}
```

#### Approve Review (Admin)
```http
POST /api/v1/reviews/{id}/approve
```

### User API

#### Get Authenticated User
```http
GET /api/v1/user
Authorization: Bearer {token}
```

### Example API Usage

**Using cURL:**
```bash
# Get products
curl http://localhost:8000/api/v1/products

# Create product (authenticated)
curl -X POST http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: multipart/form-data" \
  -F "name=New Product" \
  -F "category=gifts" \
  -F "description=Description" \
  -F "price=99.99" \
  -F "image=@/path/to/image.jpg"
```

**Using JavaScript (Axios):**
```javascript
// Get products
axios.get('/api/v1/products', {
  params: {
    category: 'gifts',
    min_price: 10,
    max_price: 100
  }
}).then(response => {
  console.log(response.data);
});

// Create product (authenticated)
axios.post('/api/v1/products', formData, {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'multipart/form-data'
  }
});
```

---

## 📁 Project Structure

```
craftsyco/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── ProductApiController.php
│   │   │   │   ├── CategoryApiController.php
│   │   │   │   └── ReviewApiController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── ReviewController.php
│   │   │   └── ContactController.php
│   │   └── Middleware/
│   │       └── ApiAdminMiddleware.php
│   └── Models/
│       ├── Product.php
│       ├── Category.php
│       ├── Review.php
│       ├── Contact.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── public/
│   └── storage/ (symlinked)
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── pages/
│   │   └── layouts/
│   ├── css/
│   └── js/
├── routes/
│   ├── api.php
│   └── web.php
├── storage/
│   └── app/
│       └── public/
├── .env
├── composer.json
├── package.json
└── README.md
```

### Key Files

- `routes/web.php` - Web routes (frontend and admin)
- `routes/api.php` - API routes
- `app/Models/` - Eloquent models with relationships
- `app/Http/Controllers/` - Application controllers
- `resources/views/` - Blade templates
- `database/migrations/` - Database schema migrations

---

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

Or using Composer:

```bash
composer run test
```

---

## 🔧 Troubleshooting

### Common Issues

**1. Storage link not working:**
```bash
php artisan storage:link
```

**2. Permission issues (Linux/Mac):**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**3. Database connection errors:**
- Check `.env` file configuration
- Ensure database exists (for MySQL/PostgreSQL)
- For SQLite, ensure `database/database.sqlite` exists

**4. Frontend assets not loading:**
```bash
npm install
npm run build
# or for development
npm run dev
```

**5. API authentication issues:**
- Ensure you're sending the Bearer token in the Authorization header
- Check if the token is valid and not expired
- Verify user has proper permissions

---

## 📝 Additional Documentation

- [CRUD Module Documentation](CRUD_MODULE_DOCUMENTATION.md) - Detailed CRUD operations
- [Project Features Implementation](PROJECT_FEATURES_IMPLEMENTATION.md) - Complete feature documentation

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👥 Support

For support, email support@craftsyco.com or open an issue in the repository.

---

**Built with ❤️ using Laravel**
=======
# craftsyco
Craftsyco website
>>>>>>> 483f0bd21e6368967486f8bfe64a7192aafd98cf
