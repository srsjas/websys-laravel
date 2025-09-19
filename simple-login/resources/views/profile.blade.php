@extends('layout')

@section('title', 'Profile - Simple Auth')

@section('content')
<div class="header">
    <h1>User Profile</h1>
    <p>Manage your account information</p>
</div>

<div class="content">
    {{-- Profile Information --}}
    <div class="user-info">
        <h3>Profile Details</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <div>
                <strong>Full Name:</strong><br>
                <span style="color: #6b7280;">{{ session('user.name') }}</span>
            </div>
            <div>
                <strong>Email Address:</strong><br>
                <span style="color: #6b7280;">{{ session('user.email') }}</span>
            </div>
            <div>
                <strong>User Role:</strong><br>
                <span style="color: #6b7280;">{{ session('user.role') }}</span>
            </div>
            <div>
                <strong>Last Login:</strong><br>
                <span style="color: #6b7280;">{{ session('user.login_time') }}</span>
            </div>
        </div>
    </div>

    {{-- Mock Profile Settings --}}
    <div style="margin-top: 20px;">
        <h4>Profile Settings</h4>
        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-top: 10px;">
            <p style="color: #6b7280; margin-bottom: 15px;">
                These are demo settings. In a real application, you would connect these to a database.
            </p>
            
            <div style="display: grid; gap: 10px;">
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" checked disabled>
                    <span>Email notifications</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" disabled>
                    <span>SMS notifications</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" checked disabled>
                    <span>Newsletter subscription</span>
                </label>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <div style="margin-top: 30px; text-align: center; display: flex; gap: 15px; justify-content: center;">
        <a href="{{ route('dashboard') }}" style="color: #4f46e5; text-decoration: none; font-weight: 500;">
            ← Back to Dashboard
        </a>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-weight: 500;">
                Logout →
            </button>
        </form>
    </div>
</div>
@endsection