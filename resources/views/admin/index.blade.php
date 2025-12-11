@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f5f5;
    }
    
    .admin-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px 20px;
        min-height: 100vh;
    }
    
    .admin-header {
        background: #fff;
        padding: 25px 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .admin-header h1 {
        margin: 0;
        color: #333;
        font-size: 1.8rem;
        font-weight: 700;
    }
    
    .form-section {
        background: #fff;
        padding: 25px 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .form-section h2 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #333;
        font-size: 1.4rem;
        font-weight: 600;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-group label {
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
        font-size: 0.95rem;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #6B3F69;
        box-shadow: 0 0 0 3px rgba(107, 63, 105, 0.1);
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .btn-primary {
        background: #6B3F69;
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: background 0.3s;
        font-family: 'Poppins', sans-serif;
    }
    
    .btn-primary:hover {
        background: #8D5F8C;
    }
    
    .btn-success {
        background: #28a745;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.3s;
        font-family: 'Poppins', sans-serif;
    }
    
    .btn-success:hover {
        background: #218838;
    }
    
    .btn-danger {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.3s;
        font-family: 'Poppins', sans-serif;
    }
    
    .btn-danger:hover {
        background: #c82333;
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .products-table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: #f8f9fa;
    }
    
    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #dee2e6;
        font-size: 0.95rem;
    }
    
    td {
        padding: 15px;
        border-bottom: 1px solid #dee2e6;
        vertical-align: middle;
    }
    
    tr:hover {
        background: #f8f9fa;
    }
    
    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 8px;
    }
    
    .edit-form input,
    .edit-form select,
    .edit-form textarea {
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 13px;
        font-family: 'Poppins', sans-serif;
        width: 100%;
    }
    
    .edit-form textarea {
        resize: vertical;
        min-height: 60px;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }
    
    .empty-state p {
        font-size: 18px;
        margin: 0;
    }
    
    .file-input {
        margin-top: 8px;
        font-size: 12px;
    }

    .image-preview {
        margin-top: 8px;
        width: 70px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #eee;
        display: none;
    }

    .file-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }
</style>

<div class="admin-container">
    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <div style="margin-top: 15px; display: flex; gap: 15px;">
            <a href="{{ route('admin.index') }}" style="padding: 8px 20px; background: #6B3F69; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Products</a>
            <a href="{{ route('admin.index') }}#categories" style="padding: 8px 20px; background: #6B3F69; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Categories</a>
            <a href="{{ route('admin.contacts') }}" style="padding: 8px 20px; background: #6B3F69; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Contacts</a>
            <a href="{{ route('admin.reviews') }}" style="padding: 8px 20px; background: #6B3F69; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Reviews</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add Product Form -->
    <div class="form-section">
        <h2>Add New Product</h2>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="general" {{ old('category') == 'general' ? 'selected' : '' }}>General</option>
                        <option value="gifts" {{ old('category') == 'gifts' ? 'selected' : '' }}>Gifts</option>
                        <option value="customized" {{ old('category') == 'customized' ? 'selected' : '' }}>Customized</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price *</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <input type="file" id="image" name="image" class="image-input" accept="image/*" data-preview-target="new-image-preview" data-error-target="new-image-error">
                    <img id="new-image-preview" class="image-preview" alt="Preview">
                    <small id="new-image-error" class="file-error"></small>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required>{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn-primary">Add Product</button>
        </form>
    </div>

    <!-- Products List -->
    <div class="form-section">
        <h2>All Products ({{ $products->count() }})</h2>
        @if($products->count() > 0)
            <div class="products-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image" onerror="this.src='{{ asset('images/default-product.jpg') }}'">
                                        @else
                                            <img src="{{ asset('images/default-product.jpg') }}" alt="No image" class="product-image">
                                        @endif
                                        <input type="file" name="image" class="file-input image-input" accept="image/*" data-preview-target="preview-{{ $product->id }}" data-error-target="error-{{ $product->id }}">
                                        <img id="preview-{{ $product->id }}" class="image-preview" alt="Preview for {{ $product->name }}">
                                        <small id="error-{{ $product->id }}" class="file-error"></small>
                                    </td>
                                    <td>
                                        <input type="text" name="name" value="{{ $product->name }}" required style="width: 100%;">
                                    </td>
                                    <td>
                                        <select name="category" required style="width: 100%;">
                                            <option value="general" {{ $product->category == 'general' ? 'selected' : '' }}>General</option>
                                            <option value="gifts" {{ $product->category == 'gifts' ? 'selected' : '' }}>Gifts</option>
                                            <option value="customized" {{ $product->category == 'customized' ? 'selected' : '' }}>Customized</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->name }}" {{ $product->category == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="price" value="{{ $product->price }}" step="0.01" min="0" required style="width: 100%;">
                                    </td>
                                    <td>
                                        <textarea name="description" required style="width: 100%; min-height: 60px;">{{ $product->description }}</textarea>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button type="submit" class="btn-success">Update</button>
                                </form>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <p>No products found. Add your first product above!</p>
            </div>
        @endif
    </div>

    <!-- Categories Section -->
    <div class="form-section" id="categories">
        <h2>Manage Categories</h2>
        
        <!-- Add Category Form -->
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
            <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 1.2rem;">Add New Category</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="category_name">Category Name *</label>
                        <input type="text" id="category_name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="category_description">Description</label>
                        <textarea id="category_description" name="description" style="min-height: 80px;">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; flex-direction: row; gap: 10px;">
                        <input type="checkbox" id="category_active" name="is_active" value="1" checked style="width: auto;">
                        <label for="category_active" style="margin: 0;">Active</label>
                    </div>
                </div>
                <button type="submit" class="btn-primary">Add Category</button>
            </form>
        </div>

        <!-- Categories List -->
        <h3 style="margin-bottom: 15px; font-size: 1.2rem;">All Categories ({{ $categories->count() }})</h3>
        @if($categories->count() > 0)
            <div class="products-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td>{{ $category->id }}</td>
                                    <td>
                                        <input type="text" name="name" value="{{ $category->name }}" required style="width: 100%;">
                                    </td>
                                    <td>{{ $category->slug }}</td>
                                    <td>
                                        <textarea name="description" style="width: 100%; min-height: 60px;">{{ $category->description }}</textarea>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} style="width: auto;">
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button type="submit" class="btn-success">Update</button>
                                </form>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <p>No categories found. Add your first category above!</p>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const maxSize = 2 * 1024 * 1024; // 2MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];

        const inputs = document.querySelectorAll('.image-input');
        inputs.forEach((input) => {
            const previewId = input.dataset.previewTarget;
            const errorId = input.dataset.errorTarget;
            const preview = previewId ? document.getElementById(previewId) : null;
            const errorEl = errorId ? document.getElementById(errorId) : null;

            const clearPreview = () => {
                if (preview) {
                    preview.src = '';
                    preview.style.display = 'none';
                }
            };

            input.addEventListener('change', () => {
                if (!input.files || !input.files[0]) {
                    clearPreview();
                    if (errorEl) errorEl.textContent = '';
                    return;
                }

                const file = input.files[0];

                if (!allowedTypes.includes(file.type)) {
                    if (errorEl) errorEl.textContent = 'Please upload a valid image (JPG, PNG, GIF).';
                    input.value = '';
                    clearPreview();
                    return;
                }

                if (file.size > maxSize) {
                    if (errorEl) errorEl.textContent = 'Please choose an image under 2MB.';
                    input.value = '';
                    clearPreview();
                    return;
                }

                if (errorEl) errorEl.textContent = '';

                const reader = new FileReader();
                reader.onload = (event) => {
                    if (preview) {
                        preview.src = event.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            });
        });
    });
</script>
@endsection
