@extends('layouts.app')

@section('title', 'My Counseling Schedule - dengar.id')

@section('content')
<div class="wrap">
    <div class="card">
        <h1>My Counseling Schedule</h1>
        <p class="subtitle">View your upcoming counseling sessions and counselor notes.</p>

        @forelse ($schedules as $schedule)
            <div style="border:1px solid var(--border); border-radius:16px; padding:20px; margin-top:20px; background:#fff;">
                <h3 style="font-size:18px; font-weight:600;">{{ $schedule->story?->title ?? 'Counseling Session' }}</h3>
                <p style="font-size:12px; color:var(--muted); margin-top:4px;">
                    Category: {{ $schedule->story?->category?->name ?? 'Uncategorized' }}
                </p>

                <div style="margin-top:12px;">
                    <p><strong>Date:</strong> {{ $schedule->schedule_date?->format('d M Y') ?? '-' }}</p>
                    <p><strong>Location:</strong> Lokasi: Tatap Muka di Ruang BK Sekolah</p>
                    @if ($schedule->notes)
                        <p><strong>Notes:</strong> {{ $schedule->notes }}</p>
                    @endif
                </div>
            </div>
        @empty
            <p style="margin-top:24px; color:var(--muted);">You have no upcoming counseling sessions.</p>
        @endforelse
    </div>
</div>
@endsection