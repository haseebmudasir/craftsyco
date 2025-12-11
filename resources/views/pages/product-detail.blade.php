@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #DDC3C3;
    }

    .product-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        background: #fff;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .product-image {
        width: 100%;
        border-radius: 12px;
        object-fit: cover;
        height: 350px;
        max-width: 100%;
    }

    .product-info h1 {
        font-size: 2rem;
        color: #333;
        margin-bottom: 20px;
    }

    .product-price {
        font-size: 1.8rem;
        color: #222;
        font-weight: 700;
        margin-bottom: 30px;
    }

    .product-description {
        font-size: 1rem;
        color: #666;
        line-height: 1.8;
        margin-bottom: 40px;
    }

    .product-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn {
        background: #222;
        color: #fff;
        border: none;
        padding: 15px 30px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.1rem;
        font-weight: 600;
        transition: background 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn:hover {
        background: #444;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #333;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .back-link:hover {
        color: #666;
    }

    .reviews-section {
        background: #fff;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .reviews-section h2 {
        font-size: 1.8rem;
        color: #333;
        margin-bottom: 30px;
    }

    .review-form {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .review-form h3 {
        font-size: 1.3rem;
        color: #333;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .rating-input {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .rating-input select {
        width: auto;
        padding: 8px;
    }

    .btn-submit-review {
        background: #6B3F69;
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-submit-review:hover {
        background: #8D5F8C;
    }

    .reviews-list {
        margin-top: 30px;
    }

    .review-item {
        border-bottom: 1px solid #eee;
        padding: 20px 0;
    }

    .review-item:last-child {
        border-bottom: none;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .review-author {
        font-weight: 600;
        color: #333;
    }

    .review-date {
        color: #999;
        font-size: 0.9rem;
    }

    .review-rating {
        color: #ffc107;
        font-size: 1.2rem;
        margin-bottom: 10px;
    }

    .review-comment {
        color: #666;
        line-height: 1.6;
    }

    .image-preview {
        width: 100px;
        height: 100px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #eee;
        margin-top: 8px;
        display: none;
    }

    .file-error {
        color: #dc3545;
        font-size: 0.9rem;
        margin-top: 4px;
        display: block;
    }

    .no-reviews {
        text-align: center;
        padding: 40px;
        color: #999;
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

    @media (max-width: 768px) {
        .product-detail {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .product-image {
            height: 250px;
        }

        .product-info h1 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="product-detail-container">
    <a href="javascript:history.back()" class="back-link">← Back</a>

    <div class="product-detail">
        <div class="product-image-section">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-product.jpg') }}" 
                 alt="{{ $product->name }}" 
                 class="product-image"
                 onerror="this.src='{{ asset('images/default-product.jpg') }}'">
        </div>

        <div class="product-info">
            <h1>{{ $product->name }}</h1>
            <p class="product-price">{{ $product->display_price }}</p>
            <p class="product-description">{{ $product->description }}</p>

            <div class="product-actions">
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="name" value="{{ $product->name }}">
                    <input type="hidden" name="price" value="{{ $product->display_price }}">
                    <input type="hidden" name="image" value="{{ $product->image ? 'storage/' . $product->image : 'images/default-product.jpg' }}">
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="reviews-section">
        <h2>Reviews ({{ $product->reviews->count() }})</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Review Form -->
        <div class="review-form">
            <h3>Write a Review</h3>
            <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                @auth
                    <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                    <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                @else
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}">
                        @error('email')
                            <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                        @enderror
                    </div>
                @endauth

                <div class="form-group">
                    <label for="rating">Rating *</label>
                    <div class="rating-input">
                        <select id="rating" name="rating" required>
                            <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                            <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 - Very Good</option>
                            <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 - Good</option>
                            <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 - Fair</option>
                            <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 - Poor</option>
                        </select>
                    </div>
                    @error('rating')
                        <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="comment">Your Review *</label>
                    <textarea id="comment" name="comment" required>{{ old('comment') }}</textarea>
                    @error('comment')
                        <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                    @enderror
                </div>

            <div class="form-group">
                <label for="review-image">Add a photo (optional)</label>
                <input type="file" id="review-image" name="image" accept="image/*" class="file-input image-input" data-preview-target="review-image-preview" data-error-target="review-image-error">
                <img id="review-image-preview" class="image-preview" alt="Review image preview">
                <small id="review-image-error" class="file-error"></small>
                @error('image')
                    <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>

                <button type="submit" class="btn-submit-review">Submit Review</button>
            </form>
        </div>

        <!-- Reviews List -->
        <div class="reviews-list">
            @if($product->reviews->count() > 0)
                @foreach($product->reviews as $review)
                    <div class="review-item">
                        <div class="review-header">
                            <span class="review-author">{{ $review->name }}</span>
                            <span class="review-date">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <div class="review-comment">{{ $review->comment }}</div>
                @if($review->image)
                    <div style="margin-top:10px;">
                        <img src="{{ asset('storage/' . $review->image) }}" alt="Review image" style="max-width:120px; border-radius:8px; border:1px solid #eee;" onerror="this.src='{{ asset('images/default-product.jpg') }}'">
                    </div>
                @endif
                    </div>
                @endforeach
            @else
                <div class="no-reviews">
                    <p>No reviews yet. Be the first to review this product!</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('review-image');
        if (!input) return;

        const previewId = input.dataset.previewTarget;
        const errorId = input.dataset.errorTarget;
        const preview = previewId ? document.getElementById(previewId) : null;
        const errorEl = errorId ? document.getElementById(errorId) : null;
        const maxSize = 2 * 1024 * 1024; // 2MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];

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
</script>
@endsection
