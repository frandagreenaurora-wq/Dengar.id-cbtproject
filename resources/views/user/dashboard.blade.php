@extends('layouts.app')

@section('title', 'User Dashboard - dengar.id')

@section('content')
<div class="container">
    <div class="card" id="user-dashboard-card">
        <span class="role-badge role-badge-user" style="margin-bottom: 1rem;">Student / User Portal</span>
        <h1 class="welcome-title">Welcome, User</h1>
        <p class="welcome-sub">You are successfully authenticated into your dengar.id account.</p>

        <div class="meta-grid">
            <div class="meta-item">
                <div class="meta-label">Full Name</div>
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
                <div class="meta-label">Assigned Role</div>
                <div class="meta-value">{{ ucfirst($user->role?->name ?? 'user') }}</div>
            </div>
        </div>

        <div class="notice-box">
            <div class="notice-icon">💬</div>
            <div>
                <strong>Phase 1: Authentication & RBAC Active</strong>
                <p style="margin-top: 0.25rem; color: #94a3b8; font-size: 0.85rem;">
                    Stories submission and counseling workflows will be available in Phase 2 and Phase 3.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
