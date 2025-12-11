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


    <section class="hero">
        <h1>Welcome to CraftsyCo</h1>
        <p>Discover beautiful handmade crafts made with passion and creativity.</p>
    </section>

    <section class="our-collection">
        <h2>Our Collection</h2>
        <div class="product-container">
            <div class="product-grid">
            @forelse($products as $item)
                <!-- Product Card -->
                <a href="{{ route('product.detail', $item->id) }}" class="product-card" style="text-decoration: none; display: block; color: inherit;">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/default-product.jpg') }}" alt="{{ $item->name }}" onerror="this.src='{{ asset('images/default-product.jpg') }}'">
                    <h4>{{ $item->name }}</h4>
                    <p>{{ $item->display_price }}</p>
                </a>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <p style="font-size: 1.2rem; color: #666;">No products available at the moment.</p>
                </div>
            @endforelse
            </div>
        </div>
    </section>

@endsection
