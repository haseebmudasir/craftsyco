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

    .admin-nav {
        margin-top: 15px;
        display: flex;
        gap: 15px;
    }

    .admin-nav a {
        padding: 8px 20px;
        background: #6B3F69;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
    }

    .admin-nav a:hover {
        background: #8D5F8C;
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
        vertical-align: top;
    }
    
    tr:hover {
        background: #f8f9fa;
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

    .message-text {
        max-width: 400px;
        word-wrap: break-word;
    }
</style>

<div class="admin-container">
    <div class="admin-header">
        <h1>Contact Messages</h1>
        <div class="admin-nav">
            <a href="{{ route('admin.index') }}">Products</a>
            <a href="{{ route('admin.index') }}#categories">Categories</a>
            <a href="{{ route('admin.contacts') }}">Contacts</a>
            <a href="{{ route('admin.reviews') }}">Reviews</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="form-section">
        <h2>All Contact Messages ({{ $contacts->total() }})</h2>
        @if($contacts->count() > 0)
            <div class="products-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>
                                <td>{{ $contact->id }}</td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td class="message-text">{{ $contact->message }}</td>
                                <td>{{ $contact->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete this message?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px;">
                {{ $contacts->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; color: #666;">
                <p style="font-size: 18px; margin: 0;">No contact messages found.</p>
            </div>
        @endif
    </div>
</div>
@endsection








