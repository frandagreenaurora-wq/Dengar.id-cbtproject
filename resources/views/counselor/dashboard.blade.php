@extends('layouts.app')

@section('title', 'Counselor Dashboard - dengar.id')

@section('content')
<div class="container">
    <div class="card" id="counselor-dashboard-card">
        <span class="role-badge role-badge-counselor" style="margin-bottom: 1rem;">Counselor Portal</span>
        <h1 class="welcome-title">Welcome, Counselor</h1>
        <p class="welcome-sub">You are successfully authenticated into your school counselor workspace.</p>

        <div class="meta-grid">
            <div class="meta-item">
                <div class="meta-label">Counselor Name</div>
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
                <div class="meta-label">Counselor Profile ID</div>
                <div class="meta-value">#{{ $user->counselor?->id ?? 'Active' }}</div>
            </div>
        </div>

        <div class="notice-box">
            <div class="notice-icon">🛡️</div>
            <div>
                <strong>Phase 1: Counselor Portal Access Active</strong>
                <p style="margin-top: 0.25rem; color: #94a3b8; font-size: 0.85rem;">
                    Story review and student follow-up management will be enabled in Phase 2 & 3.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
