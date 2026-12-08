@extends('admin.layouts.app')
@section('title', 'Certificates')
@section('content')
  <div class="page-heading">
    <div>
      <div class="page-title">Certificates</div>
      <div class="page-sub">Upload or generate Force4Good certificates and send community invites.</div>
    </div>
    <form method="POST" action="{{ route('admin.certificates.send-invites', request()->only('search')) }}">
      @csrf
      <button class="primary-btn" type="submit">Email pending invites</button>
    </form>
  </div>
  @include('admin.partials.form-errors')
  <section class="section-card">
    <div class="admin-toolbar">
      <form method="GET" class="search-form">
        <input class="content-input" type="search" name="search" value="{{ $search }}" placeholder="Search name, email, company or NFP">
        <button class="export-btn" type="submit">Search</button>
        @if ($search)
          <a class="clear-link" href="{{ route('admin.certificates.index') }}">Clear</a>
        @endif
      </form>
      <span class="section-sub">{{ $activities->total() }} certificates</span>
    </div>

    @if ($activities->isEmpty())
      <div class="empty">{{ $search ? 'No certificates match your search.' : 'No certificates on file yet.' }}</div>
    @else
      <div class="table-wrap">
        <table class="cert-table">
          <thead>
            <tr>
              <th class="col-sno">S.No.</th>
              <th>Volunteer</th>
              <th>Email</th>
              <th class="col-hours">Hours</th>
              <th class="col-status">Status</th>
              <th class="col-actions">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($activities as $activity)
              @php
                $volunteer = $activity->volunteer;
                $status = $volunteer?->communityJoinStatus() ?? 'pending';
                $email = $volunteer?->user?->email;
                $badgeClass = match ($status) {
                    'accepted' => 'badge-done',
                    'declined' => 'badge-new',
                    default => 'badge-org',
                };
              @endphp
              <tr>
                <td class="col-sno">{{ $activities->firstItem() + $loop->index }}</td>
                <td>
                  <strong>{{ $volunteer?->name ?? '—' }}</strong>
                  @if ($volunteer?->company?->name)
                    <div class="cert-meta">{{ $volunteer->company->name }}</div>
                  @endif
                  @if ($activity->nfp?->name)
                    <div class="cert-meta">{{ $activity->nfp->name }}</div>
                  @endif
                </td>
                <td>{{ $email ?: '—' }}</td>
                <td class="col-hours">{{ $activity->recognisedHoursLabel() }}</td>
                <td class="col-status"><span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span></td>
                <td class="col-actions">
                  <div class="cert-actions">
                    @if ($activity->certificateUrl())
                      <a class="secondary-btn" href="{{ $activity->certificateUrl() }}" target="_blank" rel="noopener">View</a>
                    @endif

                    @if ($email)
                      <form method="POST" action="{{ route('admin.certificates.invite', $activity) }}">
                        @csrf
                        @if ($search !== '')
                          <input type="hidden" name="search" value="{{ $search }}">
                        @endif
                        <button class="secondary-btn" type="submit">Email invite</button>
                      </form>
                    @endif

                    <form method="POST" action="{{ route('admin.certificates.generate', $activity) }}">
                      @csrf
                      @if ($search !== '')
                        <input type="hidden" name="search" value="{{ $search }}">
                      @endif
                      <button class="secondary-btn" type="submit">Generate</button>
                    </form>

                    <form class="cert-upload" method="POST" action="{{ route('admin.certificates.update', $activity) }}" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')
                      @if ($search !== '')
                        <input type="hidden" name="search" value="{{ $search }}">
                      @endif
                      <label class="secondary-btn cert-file-btn">
                        Choose file
                        <input type="file" name="certificate" required onchange="this.form.requestSubmit()">
                      </label>
                      <button class="primary-btn" type="submit">Upload</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @include('admin.partials.pagination', ['paginator' => $activities])
    @endif
  </section>
@endsection
