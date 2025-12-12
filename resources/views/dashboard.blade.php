@extends('layouts.app')

@section('title', 'Dashboard - Produk Manager')

@section('content')
<div class="container">
    <!-- Welcome Message -->
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Selamat Datang, {{ $user->name }}!</h1>
        <p style="font-size: 1.1rem;">Kelola produk Anda dengan mudah melalui dashboard ini</p>
    </div>

    <!-- Stats Section -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-number">{{ $totalProducts }}</div>
            <p>Total Produk</p>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-number">{{ $products->count() }}</div>
            <p>Produk Aktif</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; color: #333;">Aksi Cepat</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk Baru
            </a>
            <a href="{{ route('products.index') }}" class="btn" style="background: #e0e0e0; color: #333;">
                <i class="fas fa-list"></i> Lihat Semua Produk
            </a>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; color: #333;">Produk Terbaru</h2>
        
        @if($products->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Tanggal Ditambah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product) }}" class="btn" style="background: #667eea; color: white; padding: 0.3rem 0.8rem; margin-right: 0.5rem;">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align: center; padding: 2rem; color: #666;">
            <i class="fas fa-box-open fa-3x" style="margin-bottom: 1rem; color: #ccc;"></i>
            <p>Belum ada produk. Yuk tambah produk pertama Anda!</p>
            <a href="{{ route('products.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
        </div>
        @endif
    </div>
</div>
@endsection