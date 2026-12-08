<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Force4Good</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
    <div class="top-bar">
        <a class="top-bar-brand" href="{{ route('admin.dashboard') }}">Force4Good <span>Admin</span></a>
        <div class="top-bar-right">
            <span class="top-bar-time">{{ auth()->user()->name }}</span>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="logout-btn" type="submit">Sign out</button>
            </form>
        </div>
    </div>

    <div class="layout">
        <aside class="sidebar">
            <div class="nav-section">Overview</div>
            <a class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <span class="nav-icon">📊</span> Platform Overview
            </a>
            <div class="nav-section">Management</div>
            <a class="nav-item {{ request()->routeIs('admin.volunteers.*') ? 'active' : '' }}" href="{{ route('admin.volunteers.index') }}"><span class="nav-icon">👤</span> Volunteers</a>
            <a class="nav-item {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}"><span class="nav-icon">🏢</span> Companies</a>
            <a class="nav-item {{ request()->routeIs('admin.nfps.*') ? 'active' : '' }}" href="{{ route('admin.nfps.index') }}"><span class="nav-icon">🌱</span> NFPs</a>
            <a class="nav-item {{ request()->routeIs('admin.ranks.*') ? 'active' : '' }}" href="{{ route('admin.ranks.index') }}"><span class="nav-icon">🏅</span> Ranks</a>
            @php($routeContactEnquiry = request()->route('contactEnquiry'))
            @php($activeEnquiryType = request()->query('type', $routeContactEnquiry instanceof \App\Models\ContactEnquiry ? $routeContactEnquiry->type : null))
            <details class="nav-menu" @if (request()->routeIs('admin.enquiries.*', 'admin.engagement-enquiries.*')) open @endif>
                <summary class="nav-item {{ request()->routeIs('admin.enquiries.*', 'admin.engagement-enquiries.*') ? 'active' : '' }}"><span class="nav-icon">📨</span> Enquiries</summary>
                <div class="nav-submenu">
                    <a class="nav-item {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}" href="{{ route('admin.enquiries.index') }}"><span class="nav-icon">📧</span> Corporate enquiries</a>
                    <a class="nav-item {{ $activeEnquiryType === \App\Models\ContactEnquiry::TYPE_BRAND_ENGAGEMENT ? 'active' : '' }}" href="{{ route('admin.engagement-enquiries.index', ['type' => \App\Models\ContactEnquiry::TYPE_BRAND_ENGAGEMENT]) }}"><span class="nav-icon">📣</span> Brand Engagement Enquiries</a>
                    <a class="nav-item {{ $activeEnquiryType === \App\Models\ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT ? 'active' : '' }}" href="{{ route('admin.engagement-enquiries.index', ['type' => \App\Models\ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT]) }}"><span class="nav-icon">👥</span> Employee Engagement Enquiries</a>
                </div>
            </details>
            <a class="nav-item {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}" href="{{ route('admin.certificates.index') }}"><span class="nav-icon">🎓</span> Certificates</a>
            <a class="nav-item {{ request()->routeIs('admin.event-photos.*') ? 'active' : '' }}" href="{{ route('admin.event-photos.index') }}"><span class="nav-icon">📷</span> Event photos</a>
            <div class="nav-section">Reports</div>
            <a class="nav-item {{ request()->routeIs('admin.reports.hours-cause') ? 'active' : '' }}" href="{{ route('admin.reports.hours-cause') }}"><span class="nav-icon">⏱</span> Hours by Cause</a>
            <a class="nav-item {{ request()->routeIs('admin.reports.hours-nfp') ? 'active' : '' }}" href="{{ route('admin.reports.hours-nfp') }}"><span class="nav-icon">🌱</span> Hours by NFP</a>
            <a class="nav-item {{ request()->routeIs('admin.reports.hours-company') ? 'active' : '' }}" href="{{ route('admin.reports.hours-company') }}"><span class="nav-icon">🏢</span> Hours by Company</a>
            <a class="nav-item {{ request()->routeIs('admin.reports.donations-cause') ? 'active' : '' }}" href="{{ route('admin.reports.donations-cause') }}"><span class="nav-icon">💛</span> Giving by Cause</a>
            <a class="nav-item {{ request()->routeIs('admin.reports.donations-nfp') ? 'active' : '' }}" href="{{ route('admin.reports.donations-nfp') }}"><span class="nav-icon">💝</span> Giving by NFP</a>
            <div class="nav-section">Website</div>
            <a class="nav-item" href="{{ route('home') }}"><span class="nav-icon">↗</span> View live site</a>
        </aside>

        <main class="main">
            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>

</html>
