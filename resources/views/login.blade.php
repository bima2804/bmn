@extends('layouts.app')

@section('content')
<div class="login-container">
    <h1>BMN Management</h1>
    <h2>SISTEM INVENTARIS BARANG MILIK NEGARA</h2>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="email@kemenkeu.go.id">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="......">
        </div>
        <div class="options">
            <label><input type="checkbox"> Ingat saya</label>
            <a href="#">Lupa password?</a>
        </div>
        <button type="submit">Login</button>
    </form>
</div>
@endsection