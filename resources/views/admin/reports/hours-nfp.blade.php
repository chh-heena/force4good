@extends('admin.layouts.app')
@section('title', 'Hours by NFP')
@section('content')
    <div class="page-title">Volunteer Hours by NFP</div>
    <div class="page-sub">Which charities and organisations receive the most volunteer time.</div>
    <section class="section-card"><div class="section-header"><div><div class="section-title">NFP breakdown</div><div class="section-sub">{{ $totalRows }} NFP groups</div></div></div>
        @if (! $hasRows)<div class="empty">No activities logged yet.</div>@else<div class="table-wrap"><table><thead><tr><th>S.No.</th><th>NFP / Organisation</th><th>Cause</th><th>Volunteers</th><th>Activities</th><th>Total Hours</th><th>Verified</th></tr></thead><tbody>@foreach ($rows as $row)<tr><td>{{ $firstRow + $loop->index }}</td><td><strong>{{ $row->nfp_name }}</strong></td><td><span class="badge badge-teal">{{ $row->cause }}</span></td><td>{{ number_format($row->unique_volunteers) }}</td><td>{{ number_format($row->activity_count) }}</td><td><strong>{{ number_format($row->total_hours, 1) }}</strong></td><td>{{ number_format($row->verified_activities) }}</td></tr>@endforeach</tbody></table></div>@include('admin.partials.pagination', ['paginator' => $rows])@endif
    </section>
@endsection
