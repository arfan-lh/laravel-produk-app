@extends('layouts.app')

@section('title', 'Register - Produk Manager')

@section('content')
<div class="container">
    <div style="max-width: 400px; margin: 0 auto;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 1.5rem; color: #333;">Register</h2>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-success" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-user-plus"></i> Register
                    </button>
                </div>
                
                <div style="text-align: center; margin-top: 1rem;">
                    <p style="color: #666;">Sudah punya akun? <a href="{{ route('login') }}" style="color: #667eea; text-decoration: none;">Login disini</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection