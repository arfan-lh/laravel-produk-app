@extends('layouts.app')

@section('title', 'Home - Produk Manager')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="card text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Selamat Datang di ProdukManager</h1>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Kelola produk Anda dengan mudah dan efisien</p>
        
        @auth
            <a href="{{ route('dashboard') }}" class="btn" style="background: white; color: #667eea; font-size: 1.1rem;">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        @else
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('login') }}" class="btn" style="background: white; color: #667eea;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white;">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>
        @endauth
    </div>

    <!-- Featured Products -->
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 2rem; color: #333;">Produk Unggulan</h2>
        
        <div class="product-grid">
            @foreach($products as $product)
            <div class="product-card">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                @else
                    <div style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-box fa-3x"></i>
                    </div>
                @endif
                <div class="product-info">
                    <h3 style="font-size: 1.3rem; margin-bottom: 0.5rem; color: #333;">{{ $product->name }}</h3>
                    <p style="color: #666; margin-bottom: 1rem; font-size: 0.9rem;">{{ Str::limit($product->description, 100) }}</p>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div style="color: #888; font-size: 0.9rem;">Stok: {{ $product->stock }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Features Section -->
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 2rem; color: #333;">Fitur Utama</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3 style="margin-bottom: 1rem; color: #333;">Registrasi Mudah</h3>
                <p style="color: #666;">Daftar dengan mudah dan mulai kelola produk Anda</p>
            </div>
            
            <div style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 3rem; color: #56ab2f; margin-bottom: 1rem;">
                    <i class="fas fa-boxes"></i>
                </div>
                <h3 style="margin-bottom: 1rem; color: #333;">Kelola Produk</h3>
                <p style="color: #666;">Tambah, edit, dan hapus produk dengan antarmuka yang intuitif</p>
            </div>
            
            <div style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 3rem; color: #ff416c; margin-bottom: 1rem;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 style="margin-bottom: 1rem; color: #333;">Dashboard Lengkap</h3>
                <p style="color: #666;">Pantau semua aktivitas dalam dashboard yang informatif</p>
            </div>
        </div>
    </div>
</div>
@endsection