@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <header class="page-heading">
        <div>
            <div class="page-title">Platform overview</div>
            <div class="page-sub">A live summary of Force4Good activity.</div>
        </div>
        <time class="dashboard-date" datetime="{{ now()->toIso8601String() }}">{{ now()->format('j M Y, H:i') }}</time>
    </header>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-num">{{ number_format($stats['volunteers']) }}</div>
            <div class="stat-label">Volunteers joined</div>
        </div>
        <div class="stat-card" style="border-top-color: var(--teal)">
            <div class="stat-num" style="color: var(--teal)">{{ number_format($stats['companies']) }}</div>
            <div class="stat-label">Companies registered</div>
        </div>
        <div class="stat-card" style="border-top-color: #8e44ad">
            <div class="stat-num" style="color: #8e44ad">{{ number_format($stats['nfps']) }}</div>
            <div class="stat-label">NFPs on platform</div>
        </div>
        <div class="stat-card" style="border-top-color: var(--navy)">
            <div class="stat-num" style="color: var(--navy)">{{ number_format($stats['hours'], 2) }}</div>
            <div class="stat-label">Volunteer hours</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ number_format($stats['activities']) }}</div>
            <div class="stat-label">Activities logged</div>
        </div>
        <div class="stat-card" style="border-top-color: #27ae60">
            <div class="stat-num" style="color: #27ae60">{{ number_format($stats['newEnquiries']) }}</div>
            <div class="stat-label">New corporate enquiries</div>
        </div>
    </div>

    <section class="section-card">
        <div class="section-header">
            <div>
                <div class="section-title">Recent corporate enquiries</div>
                <div class="section-sub">The latest requests from companies interested in employee rewards.</div>
            </div>
            <span class="badge badge-org">{{ $stats['newEnquiries'] }} new</span>
        </div>

        @if ($recentEnquiries->isEmpty())
            <div class="empty">No corporate enquiries have been received yet.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Received</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentEnquiries as $enquiry)
                            <tr>
                                <td><strong>{{ $enquiry->name }}</strong></td>
                                <td>{{ $enquiry->company ?: '—' }}</td>
                                <td><a href="mailto:{{ $enquiry->email }}" style="color: var(--org)">{{ $enquiry->email }}</a></td>
                                <td style="color: var(--muted); font-size: 12px">{{ $enquiry->created_at->format('j M Y') }}</td>
                                <td><span class="badge badge-{{ $enquiry->status === 'new' ? 'new' : 'done' }}">{{ ucfirst($enquiry->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="section-card dashboard-note">
        <div class="section-header">
            <div>
                <div class="section-title">Welcome, {{ $admin->name }}</div>
                <div class="section-sub">Use the management links to review platform activity. Detailed reports are being migrated to Force4Good pages.</div>
            </div>
        </div>
    </section>
@endsection
