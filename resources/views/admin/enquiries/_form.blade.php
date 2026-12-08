@include('admin.partials.form-errors')
<div class="form-grid">
    <label class="form-field">Name<input class="content-input" name="name" value="{{ old('name', $enquiry?->name) }}" required></label>
    <label class="form-field">Job title<input class="content-input" name="job_title" value="{{ old('job_title', $enquiry?->job_title) }}"></label>
    <label class="form-field">Company<input class="content-input" name="company" value="{{ old('company', $enquiry?->company) }}"></label>
    <label class="form-field">Email<input class="content-input" type="email" name="email" value="{{ old('email', $enquiry?->email) }}" required></label>
    <label class="form-field">Phone<input class="content-input" name="phone" value="{{ old('phone', $enquiry?->phone) }}"></label>
    <label class="form-field">Status<select class="content-input" name="status" required><option value="new" @selected(old('status', $enquiry?->status ?? 'new') === 'new')>New</option><option value="contacted" @selected(old('status', $enquiry?->status) === 'contacted')>Contacted</option><option value="converted" @selected(old('status', $enquiry?->status) === 'converted')>Converted</option></select></label>
</div>
<div class="form-actions"><button class="primary-btn" type="submit">{{ $enquiry ? 'Update enquiry' : 'Create enquiry' }}</button><a class="secondary-btn" href="{{ route('admin.enquiries.index') }}">Cancel</a></div>
