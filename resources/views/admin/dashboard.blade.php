@extends('layouts.app')

@section('content')
    <div class="admin-dashboard">
        <h1>Admin Dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}!</p>

        <div class="cards">
            <div class="card">
                <h2>Products</h2>
                <p>{{ $stats['products'] }}</p>
                <a href="{{ route('products.index') }}" class="btn">Manage Products</a>
            </div>
            <div class="card">
                <h2>Orders</h2>
                <p>{{ $stats['orders'] }}</p>
                <a href="{{ route('orders.index') }}" class="btn">View Orders</a>
            </div>
            <div class="card">
                <h2>Users</h2>
                <p>{{ $stats['users'] }}</p>
                <a href="{{ route('users.index') }}" class="btn">Manage Users</a>
            </div>
        </div>
    </div>

    <style>
        .admin-dashboard {
            max-width: 1200px;
            margin: 50px auto;
            padding: 30px;
        }
        .admin-dashboard h1 { font-size:2.5rem; color:#333; margin-bottom:20px; }
        .cards { display:flex; flex-wrap:wrap; gap:25px; margin-top:30px; }
        .card {
            flex:1 1 300px;
            background:#fff;
            padding:25px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
            text-align:center;
        }
        .card h2 { font-size:1.5rem; color:#333; margin-bottom:10px; }
        .card p { font-size:2rem; color:#2ecc71; margin-bottom:15px; }
        .card .btn {
            display:inline-block;
            background:#222;
            color:#fff;
            padding:10px 20px;
            border-radius:8px;
            text-decoration:none;
        }
        .card .btn:hover { background:#444; }
    </style>
@endsection
