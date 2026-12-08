@extends('admin.layouts.app')
@section('title', 'Hours by Company')
@section('content')
    <div class="page-title">Volunteer Hours by Company</div>
    <div class="page-sub">Which organisations have the most active volunteer communities.</div>
    <section class="section-card"><div class="section-header"><div><div class="section-title">Company leaderboard</div><div class="section-sub">{{ $totalRows }} company groups</div></div></div>
        @if (! $hasRows)<div class="empty">No activities logged yet.</div>@else<div class="table-wrap"><table><thead><tr><th>S.No.</th><th>Company</th><th>Active Volunteers</th><th>Activities</th><th>Total Hours</th><th>Avg Hours / Person</th></tr></thead><tbody>@foreach ($rows as $row)<tr><td>{{ $firstRow + $loop->index }}</td><td><strong>{{ $row->company }}</strong></td><td>{{ number_format($row->volunteers) }}</td><td>{{ number_format($row->activity_count) }}</td><td><strong>{{ number_format($row->total_hours, 1) }}</strong></td><td>{{ number_format($row->avg_hours_per_volunteer, 1) }}</td></tr>@endforeach</tbody></table></div>@include('admin.partials.pagination', ['paginator' => $rows])@endif
    </section>
@endsection
