@extends('layouts.app')

@section('title', 'Admin Dashboard - dengar.id')

@section('content')
<div class="container">
    <div class="card" id="admin-dashboard-card">
        <span class="role-badge role-badge-admin" style="margin-bottom: 1rem;">Administrator Control</span>
        <h1 class="welcome-title">Welcome, Admin</h1>
        <p class="welcome-sub">You are successfully authenticated with administrative privileges.</p>

        <div class="meta-grid">
            <div class="meta-item">
                <div class="meta-label">Administrator</div>
                <div class="meta-value">{{ $user->name }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Username</div>
                <div class="meta-value">{{ $user->username }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Email Address</div>
                <div class="meta-value">{{ $user->email }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Total Registered Users</div>
                <div class="meta-value">{{ \App\Models\User::count() }} accounts</div>
            </div>
        </div>

        <div class="notice-box">
            <div class="notice-icon">⚙️</div>
            <div>
                <strong>Phase 1: RBAC System Operational</strong>
                <p style="margin-top: 0.25rem; color: #94a3b8; font-size: 0.85rem;">
                    Platform-wide governance and administrative tools are ready for Phase 2 integration.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
