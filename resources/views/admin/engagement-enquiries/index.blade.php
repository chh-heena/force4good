@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="page-heading">
        <div>
            <div class="page-title">{{ $title }}</div>
            <div class="page-sub">Search and manage enquiries submitted through this page.</div>
        </div>
        <a class="primary-btn" href="{{ route($createRoute, ['type' => $type]) }}">+ Add enquiry</a>
    </div>

    <section class="section-card">
        <div class="admin-toolbar">
            <form method="GET" action="{{ route($listingRoute) }}" class="search-form">
                <input type="hidden" name="type" value="{{ $type }}">
                <input class="content-input" type="search" name="search" value="{{ $search }}" placeholder="Search name, email or message">
                <button class="export-btn" type="submit">Search</button>
                @if ($search !== '')
                    <a class="clear-link" href="{{ route($listingRoute, ['type' => $type]) }}">Clear</a>
                @endif
            </form>
            <span class="section-sub">{{ $enquiries->total() }} enquiries</span>
        </div>

        @if ($enquiries->isEmpty())
            <div class="empty">No enquiries found.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Received</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enquiries as $enquiry)
                            <tr>
                                <td>{{ $enquiries->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $enquiry->name }}</strong></td>
                                <td>{{ $enquiry->email }}</td>
                                <td>{{ $enquiry->message }}</td>
                                <td>{{ $enquiry->created_at->format('j M Y') }}</td>
                                <td><span class="badge badge-{{ $enquiry->status === 'new' ? 'new' : 'done' }}">{{ ucfirst($enquiry->status) }}</span></td>
                                <td class="actions">
                                    <a href="{{ route($editRoute, $enquiry) }}">Edit</a>
                                    <form method="POST" action="{{ route($deleteRoute, $enquiry) }}" onsubmit="return confirm('Delete this enquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('admin.partials.pagination', ['paginator' => $enquiries])
        @endif
    </section>
@endsection
