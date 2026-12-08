@include('admin.partials.form-errors')
<div class="form-grid">
    <label class="form-field">Full name<input class="content-input" name="name"
            value="{{ old('name', $volunteer?->name) }}" required></label>
    <label class="form-field">Email<input class="content-input" type="email" name="email"
            value="{{ old('email', $volunteer?->user?->email) }}" required></label>
    <label class="form-field">Password
        <small>{{ $volunteer ? '(leave blank to keep current)' : '(minimum 8 characters)' }}</small><input
            class="content-input" type="password" name="password" {{ $volunteer ? '' : 'required' }}></label>
    <label class="form-field">Region<select class="content-input" name="region" required>
            <option value="india" @selected(old('region', $volunteer?->user?->region ?? 'india') === 'india')>India
            </option>
            <option value="australia" @selected(old('region', $volunteer?->user?->region) === 'australia')>Australia
            </option>
        </select></label>
    <label class="form-field">Job title<input class="content-input" name="job_title"
            value="{{ old('job_title', $volunteer?->job_title) }}"></label>
    <label class="form-field">Company<select class="content-input" name="company_id">
            <option value="">No company</option>@foreach($companies as $company)
            <option value="{{ $company->id }}" @selected((string) old('company_id', $volunteer?->company_id) === (string) $company->id)>{{ $company->name }}</option>@endforeach
        </select></label>
    <label class="form-field">Total hours<input class="content-input" type="number" 
            name="total_hours" value="{{ old('total_hours', intval($volunteer?->total_hours) ?? 0) }}"></label>
    <label class="form-field form-field-wide">Bio<textarea class="content-input" name="bio"
            rows="5">{{ old('bio', $volunteer?->bio) }}</textarea></label>
</div>
<div class="form-actions"><button class="primary-btn"
        type="submit">{{ $volunteer ? 'Update volunteer' : 'Create volunteer account' }}</button><a
        class="secondary-btn" href="{{ route('admin.volunteers.index') }}">Cancel</a></div>