@extends('layout')

@section('title', 'Login - Simple Auth')

@section('content')
<div class="header">
    <h1>Welcome Back</h1>
    <p>Please sign in to your account</p>
</div>

<div class="content">
    {{-- Display success/error messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Login Form --}}
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                placeholder="Enter your email"
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                required 
                placeholder="Enter your password"
            >
        </div>

        <button type="submit" class="btn">Sign In</button>
    </form>

    {{-- Test Credentials --}}
    <div class="credentials">
        <h4>Test Credentials:</h4>
        <p><strong>Admin:</strong> admin@test.com / password123</p>
        <p><strong>User:</strong> user@demo.com / demo123</p>
        <p><strong>Manager:</strong> john@example.com / john123</p>
    </div>
</div>
@endsection