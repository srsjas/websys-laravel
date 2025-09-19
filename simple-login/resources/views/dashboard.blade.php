@extends('layout')

@section('title', 'Dashboard - Simple Auth')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, {{ session('user.name') }}!</p>
    </div>
    <div>
        <span>{{ session('user.role') }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>
</div>

<div class="content">
    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- User Information --}}
    <div class="user-info">
        <h3>Your Account Information</h3>
        <p><strong>Name:</strong> {{ session('user.name') }}</p>
        <p><strong>Email:</strong> {{ session('user.email') }}</p>
        <p><strong>Role:</strong> {{ session('user.role') }}</p>
        <p><strong>Login Time:</strong> {{ session('user.login_time') }}</p>
    </div>

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ strlen(session('user.name')) }}</div>
            <p>Name Length</p>
        </div>
        
        <div class="stat-card">
            <div class="stat-number">{{ session()->getId() ? 'Active' : 'Inactive' }}</div>
            <p>Session Status</p>
        </div>
        
        <div class="stat-card">
            <div class="stat-number">{{ rand(1, 100) }}</div>
            <p>Random Number</p>
        </div>
    </div>

    {{-- Additional Content --}}
    <div style="margin-top: 30px; padding: 20px; background: #f1f5f9; border-radius: 8px;">
        <h4>Dashboard Features:</h4>
        <ul style="margin-top: 10px; padding-left: 20px;">
            <li>✅ Session-based authentication</li>
            <li>✅ No database required</li>
            <li>✅ Multiple user accounts</li>
            <li>✅ Role-based information</li>
            <li>✅ Secure logout functionality</li>
        </ul>
    </div>

    <div style="margin-top: 20px; text-align: center;">
        <a href="{{ route('profile') }}" style="color: #4f46e5; text-decoration: none; font-weight: 500;">
            View Profile →
        </a>
    </div>
</div>
@endsection