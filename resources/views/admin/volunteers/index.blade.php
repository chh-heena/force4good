@extends('admin.layouts.app')
@section('title', 'Volunteers')
@section('content')
    <div class="page-heading"><div><div class="page-title">Volunteers</div><div class="page-sub">Manage volunteer accounts and profiles.</div></div><a class="primary-btn" href="{{ route('admin.volunteers.create') }}">+ Add volunteer</a></div>
    <section class="section-card">
        <div class="admin-toolbar"><form method="GET" class="search-form"><input class="content-input" type="search" name="search" value="{{ $search }}" placeholder="Search name, email, job or company"><button class="export-btn" type="submit">Search</button>@if ($search)<a class="clear-link" href="{{ route('admin.volunteers.index') }}">Clear</a>@endif</form><span class="section-sub">{{ $volunteers->total() }} volunteers</span></div>
        @if ($volunteers->isEmpty())<div class="empty">No volunteers found.</div>@else
            <div class="table-wrap"><table><thead><tr><th>S.No.</th><th>Name</th><th>Email</th><th>Job title</th><th>Company</th><th>Region</th><th>Actions</th></tr></thead><tbody>
            @foreach ($volunteers as $volunteer)<tr><td>{{ $volunteers->firstItem() + $loop->index }}</td><td><strong>{{ $volunteer->name }}</strong></td><td>{{ $volunteer->user?->email ?? '—' }}</td><td>{{ $volunteer->job_title ?: '—' }}</td><td>{{ $volunteer->company?->name ?? '—' }}</td><td><span class="badge badge-org">{{ ucfirst($volunteer->user?->region ?? '—') }}</span></td><td class="actions"><a href="{{ route('admin.volunteers.edit', $volunteer) }}">Edit</a>@if ($volunteer->document) @if ($volunteer->document->isVerified())<button type="button" class="document-verified" onclick="document.getElementById('document-modal-{{ $volunteer->id }}').style.display='flex'">Verified</button>@else<button type="button" class="action-link" onclick="document.getElementById('document-modal-{{ $volunteer->id }}').style.display='flex'">Verify Document</button>@endif @else<span style="color:#94a3b8;">No document</span>@endif<form method="POST" action="{{ route('admin.volunteers.destroy', $volunteer) }}" onsubmit="return confirm('Delete this volunteer account?')">@csrf @method('DELETE')<button type="submit" class="link-danger">Delete</button></form></td></tr>@endforeach
            </tbody></table></div>@include('admin.partials.pagination', ['paginator' => $volunteers])
        @endif
    </section>
    @foreach ($volunteers as $volunteer)
        @if ($volunteer->document)
            <div id="document-modal-{{ $volunteer->id }}" style="display:none;position:fixed;inset:0;z-index:1000;align-items:center;justify-content:center;padding:20px;background:rgba(15,23,42,.55);" onclick="if(event.target===this)this.style.display='none'">
                <div style="background:#fff;width:min(560px,100%);max-height:90vh;overflow:auto;border-radius:12px;padding:24px;box-shadow:0 20px 50px rgba(15,23,42,.25);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;"><strong style="font-size:18px;">Verify Document · {{ $volunteer->name }}</strong><button type="button" aria-label="Close" onclick="document.getElementById('document-modal-{{ $volunteer->id }}').style.display='none'" style="width:32px;height:32px;border-radius:50%;border:1px solid #e2e8f0;background:#fff;font-size:15px;line-height:1;color:#64748b;cursor:pointer;flex-shrink:0;">✕</button></div>
                    @php($document = $volunteer->document)
                    @if (in_array(strtolower(pathinfo($document->path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']))
                        <a href="{{ route('admin.volunteers.document.show', $volunteer) }}" target="_blank" rel="noopener" title="Open full document" style="display:block;"><img src="{{ route('admin.volunteers.document.show', $volunteer) }}" alt="{{ $volunteer->name }} document" style="display:block;width:100%;max-height:360px;object-fit:contain;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;cursor:zoom-in;"></a>
                    @else
                        <div style="padding:24px;text-align:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;"><a class="export-btn" style="display:inline-flex;" href="{{ route('admin.volunteers.document.show', $volunteer) }}" target="_blank" rel="noopener">View Document</a></div>
                    @endif
                    <form method="POST" action="{{ route('admin.volunteers.document.update', $volunteer) }}" style="display:flex;justify-content:center;align-items:end;gap:10px;margin-top:20px;">@csrf @method('PUT')<div><label for="document-status-{{ $volunteer->id }}" style="display:block;font-size:12px;margin-bottom:5px;">Status</label><select id="document-status-{{ $volunteer->id }}" name="status" class="content-input" required><option value="pending" @selected($document->isPending())>Pending</option><option value="verified" @selected($document->isVerified())>Verified</option><option value="rejected" @selected($document->isRejected())>Rejected</option></select></div><button type="submit" class="primary-btn">Save</button></form>
                </div>
            </div>
        @endif
    @endforeach
@endsection
