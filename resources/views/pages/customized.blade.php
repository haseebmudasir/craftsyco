@extends('layouts.app')

@section('content')
    <style>
        /* Page Background & Hero */
        body {
            font-family: 'Poppins', sans-serif;
            background: #DDC3C3;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(to right, #6B3F69, #8D5F8C);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .hero h1 { font-size: 2.8rem; font-weight: 700; }
        .hero p { font-size: 1.2rem; margin-top: 10px; }

        /* Collections Section */
        h2 {
            text-align: center;
            margin: 40px 0 20px;
            color: #333;
        }
        .product-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 180px));
            gap: 20px;
            padding: 0 20px 50px;
            align-items: stretch;
            justify-content: start;
        }

        /* Product Cards */
        .product-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            height: 200px;
            width: 180px;
            box-sizing: border-box;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .product-card img {
            width: 100%;
            border-radius: 8px;
            height: 120px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .product-card h4 { 
            margin: 6px 0 3px; 
            font-size: 0.9rem; 
            color: #333;
            line-height: 1.2;
            min-height: 30px;
            max-height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-card p { 
            color: #000000; 
            margin: 0;
            font-weight: 600;
            font-size: 0.85rem;
        }

    </style>


    <section class="text-center py-4">
        <div class="container">
            <h1 class="display-5 fw-bold">Customized Collections</h1>
        </div>
    </section>

    <!-- Filter Controls -->
    <section class="py-3" style="background: #f8f9fa;">
        <div class="product-container">
            <div style="display: flex; gap: 15px; align-items: center; justify-content: center; flex-wrap: wrap; padding: 15px 20px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="font-weight: 600; color: #333;">Sort by:</label>
                    <select id="sort-filter" class="form-select" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px; cursor: pointer;">
                        <option value="latest">Latest First</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="name_asc">Name: A to Z</option>
                    </select>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="font-weight: 600; color: #333;">Price Range:</label>
                    <input type="number" id="min-price" placeholder="Min" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px; width: 100px;">
                    <span>-</span>
                    <input type="number" id="max-price" placeholder="Max" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px; width: 100px;">
                </div>
                <button id="apply-filters" style="padding: 8px 20px; background: #6B3F69; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">Apply Filters</button>
                <button id="reset-filters" style="padding: 8px 20px; background: #999; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">Reset</button>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="product-container">
            <div id="loading-indicator" style="text-align: center; padding: 40px; display: none;">
                <p style="font-size: 1.2rem; color: #666;">Loading products...</p>
            </div>
            <div id="product-grid-container" class="product-grid">
                @forelse($products as $item)
                    <!-- Product Card -->
                    <a href="{{ route('product.detail', $item->id) }}" class="product-card" style="text-decoration: none; display: block; color: inherit;">
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/default-product.jpg') }}" alt="{{ $item->name }}" onerror="this.src='{{ asset('images/default-product.jpg') }}'">
                        <h4>{{ $item->name }}</h4>
                        <p>{{ $item->display_price }}</p>
                    </a>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <p style="font-size: 1.2rem; color: #666;">No customized products available at the moment.</p>
                    </div>
                @endforelse
            </div>
            <div id="pagination-container" style="text-align: center; margin-top: 30px; display: none;">
                <button id="load-more" style="padding: 12px 30px; background: #6B3F69; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">Load More Products</button>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productGrid = document.getElementById('product-grid-container');
            const loadingIndicator = document.getElementById('loading-indicator');
            const sortFilter = document.getElementById('sort-filter');
            const minPrice = document.getElementById('min-price');
            const maxPrice = document.getElementById('max-price');
            const applyFilters = document.getElementById('apply-filters');
            const resetFilters = document.getElementById('reset-filters');
            const loadMoreBtn = document.getElementById('load-more');
            const paginationContainer = document.getElementById('pagination-container');
            
            let currentPage = 1;
            let hasMore = false;
            let isLoading = false;

            function renderProducts(products) {
                if (currentPage === 1) {
                    productGrid.innerHTML = '';
                }

                if (products.length === 0 && currentPage === 1) {
                    productGrid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px;"><p style="font-size: 1.2rem; color: #666;">No products found matching your criteria.</p></div>';
                    paginationContainer.style.display = 'none';
                    return;
                }

                products.forEach(product => {
                    const card = document.createElement('a');
                    card.href = product.url;
                    card.className = 'product-card';
                    card.style.cssText = 'text-decoration: none; display: block; color: inherit;';
                    card.innerHTML = `
                        <img src="${product.image_url}" alt="${product.name}" onerror="this.src='{{ asset('images/default-product.jpg') }}'">
                        <h4>${product.name}</h4>
                        <p>${product.display_price}</p>
                    `;
                    productGrid.appendChild(card);
                });

                if (hasMore) {
                    paginationContainer.style.display = 'block';
                } else {
                    paginationContainer.style.display = 'none';
                }
            }

            function loadProducts(page = 1, append = false) {
                if (isLoading) return;
                
                isLoading = true;
                loadingIndicator.style.display = page === 1 ? 'block' : 'none';
                if (!append) {
                    productGrid.innerHTML = '';
                }

                const params = {
                    category: 'customized',
                    sort_by: sortFilter.value,
                    per_page: 12,
                    page: page
                };

                if (minPrice.value) params.min_price = minPrice.value;
                if (maxPrice.value) params.max_price = maxPrice.value;

                axios.get('{{ route('products.filter') }}', { params })
                    .then(response => {
                        if (response.data.success) {
                            renderProducts(response.data.data);
                            hasMore = response.data.pagination.has_more;
                            currentPage = response.data.pagination.current_page;
                        }
                    })
                    .catch(error => {
                        console.error('Error loading products:', error);
                        productGrid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px;"><p style="font-size: 1.2rem; color: #d32f2f;">Error loading products. Please try again.</p></div>';
                    })
                    .finally(() => {
                        isLoading = false;
                        loadingIndicator.style.display = 'none';
                    });
            }

            applyFilters.addEventListener('click', function() {
                currentPage = 1;
                loadProducts(1, false);
            });

            resetFilters.addEventListener('click', function() {
                sortFilter.value = 'latest';
                minPrice.value = '';
                maxPrice.value = '';
                currentPage = 1;
                loadProducts(1, false);
            });

            sortFilter.addEventListener('change', function() {
                currentPage = 1;
                loadProducts(1, false);
            });

            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    if (hasMore && !isLoading) {
                        loadProducts(currentPage + 1, true);
                    }
                });
            }

            // Initial load with filters
            loadProducts(1, false);
        });
    </script>
@endsection
