@extends('layouts.app')

@section('title', 'Login - Produk Manager')

@section('content')
<div class="container">
    <div style="max-width: 400px; margin: 0 auto;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 1.5rem; color: #333;">Login</h2>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </div>
                
                <div style="text-align: center; margin-top: 1rem;">
                    <p style="color: #666;">Belum punya akun? <a href="{{ route('register') }}" style="color: #667eea; text-decoration: none;">Daftar disini</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection