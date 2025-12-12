@extends('layouts.app')

@section('title', 'Edit Produk - Produk Manager')

@section('content')
<div class="container">
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 1.5rem; color: #333;">Edit Produk</h2>
            
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <span style="color: #ff416c; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Deskripsi *</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <span style="color: #ff416c; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Harga (Rp) *</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" step="100" required>
                        @error('price')
                            <span style="color: #ff416c; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Stok *</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
                        @error('stock')
                            <span style="color: #ff416c; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div style="margin-bottom: 1rem;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 2px solid #e0e0e0;">
                        @else
                            <div style="width: 150px; height: 150px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-box fa-2x"></i>
                            </div>
                        @endif
                    </div>
                    
                    <label class="form-label">Ubah Gambar</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @error('image')
                        <span style="color: #ff416c; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                    <small style="color: #666;">Biarkan kosong jika tidak ingin mengubah gambar</small>
                </div>
                
                <div class="form-group" style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; padding: 1rem;">
                        <i class="fas fa-save"></i> Update Produk
                    </button>
                    <a href="{{ route('products.index') }}" class="btn" style="flex: 1; background: #e0e0e0; color: #333; padding: 1rem; text-align: center; text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection