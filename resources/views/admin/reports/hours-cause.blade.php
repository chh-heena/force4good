@extends('admin.layouts.app')
@section('title', 'Hours by Cause')
@section('content')
    <div class="page-title">Volunteer Hours by Cause</div>
    <div class="page-sub">Which causes receive the most volunteer time.</div>
    <section class="section-card">
        <div class="section-header"><div><div class="section-title">Hours breakdown</div><div class="section-sub">{{ $totalRows }} cause groups</div></div></div>
        @if (! $hasRows)<div class="empty">No activities logged yet.</div>@else
            <div class="report-bars">@foreach ($rows as $row)<div class="bar-row"><div class="bar-label">{{ $row->cause ?: 'Unspecified' }}</div><div class="bar-track"><div class="bar-fill" style="width: {{ max(4, ((float) $row->total_hours / $maxHours) * 100) }}%">{{ number_format($row->total_hours, 1) }} hrs</div></div><div class="bar-meta">{{ number_format($row->unique_volunteers) }} volunteers</div></div>@endforeach</div>
            <div class="table-wrap"><table><thead><tr><th>S.No.</th><th>Cause</th><th>Volunteers</th><th>Activities</th><th>Total Hours</th><th>Avg per Activity</th></tr></thead><tbody>@foreach ($rows as $row)<tr><td>{{ $firstRow + $loop->index }}</td><td><strong>{{ $row->cause ?: 'Unspecified' }}</strong></td><td>{{ number_format($row->unique_volunteers) }}</td><td>{{ number_format($row->activity_count) }}</td><td><strong>{{ number_format($row->total_hours, 1) }}</strong></td><td>{{ number_format($row->avg_hours_per_activity, 1) }}</td></tr>@endforeach</tbody></table></div>@include('admin.partials.pagination', ['paginator' => $rows])
        @endif
    </section>
@endsection
