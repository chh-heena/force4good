@extends('admin.layouts.app')
@section('title', 'Event photos')
@section('content')
  <div class="page-heading">
    <div>
      <div class="page-title">Event photos</div>
      <div class="page-sub">Upload photos of The Hans Foundation Hackathon for the awards page.</div>
    </div>
  </div>
  @include('admin.partials.form-errors')
  <section class="section-card admin-form">
    <form method="POST" action="{{ route('admin.event-photos.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-grid">
        <label class="form-field">Photo<input class="content-input" type="file" name="photo" required></label>
        <label class="form-field">Caption<input class="content-input" name="caption" value="{{ old('caption') }}" maxlength="255"></label>
      </div>
      <div class="form-actions">
        <button class="primary-btn" type="submit">Upload photo</button>
      </div>
    </form>
  </section>
  <section class="section-card">
    @if ($photos->isEmpty())
      <div class="empty">No event photos uploaded yet. They will appear on the awards page once added.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Photo</th>
              <th>Caption</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($photos as $photo)
              <tr>
                <td><img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Event photo' }}" style="width:96px;height:64px;object-fit:cover;border-radius:8px;"></td>
                <td>{{ $photo->caption ?: '—' }}</td>
                <td class="actions">
                  <form method="POST" action="{{ route('admin.event-photos.destroy', $photo) }}" onsubmit="return confirm('Remove this photo?')">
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
    @endif
  </section>
@endsection
