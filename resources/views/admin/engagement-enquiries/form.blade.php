@extends('admin.layouts.app')

@section('title', ($contactEnquiry ? 'Edit ' : 'Add ') . $title)

@section('content')
    <div class="page-heading">
        <div>
            <div class="page-title">{{ $contactEnquiry ? 'Edit' : 'Add' }} {{ $title }}</div>
            <div class="page-sub">Manage the contact details, message and status.</div>
        </div>
    </div>

    <section class="section-card admin-form">
        <form method="POST" action="{{ route($submitRoute, $contactEnquiry ?? ['type' => $type]) }}">
            @csrf
            @if ($contactEnquiry)
                @method('PUT')
            @else
                <input type="hidden" name="type" value="{{ $type }}">
            @endif

            @include('admin.partials.form-errors')
            <div class="form-grid">
                <label class="form-field">Name<input class="content-input" name="name" value="{{ old('name', $contactEnquiry?->name) }}" required maxlength="120"></label>
                <label class="form-field">Email<input class="content-input" type="email" name="email" value="{{ old('email', $contactEnquiry?->email) }}" required maxlength="255"></label>
                <label class="form-field">Status<select class="content-input" name="status" required>@foreach ($statuses as $status => $label)<option value="{{ $status }}" @selected(old('status', $contactEnquiry?->status ?? \App\Models\ContactEnquiry::STATUS_NEW) === $status)>{{ $label }}</option>@endforeach</select></label>
                <label class="form-field">Message<textarea class="content-input" name="message" rows="6" required maxlength="5000">{{ old('message', $contactEnquiry?->message) }}</textarea></label>
            </div>

            <div class="form-actions">
                <button class="primary-btn" type="submit">{{ $contactEnquiry ? 'Update enquiry' : 'Create enquiry' }}</button>
                <a class="secondary-btn" href="{{ route($listingRoute, ['type' => $type]) }}">Cancel</a>
            </div>
        </form>
    </section>
@endsection
