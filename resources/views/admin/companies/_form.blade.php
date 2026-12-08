@include('admin.partials.form-errors')
<div class="form-grid">
    <label class="form-field">Company name<input class="content-input" name="name" value="{{ old('name', $company?->name) }}" required></label>
    <label class="form-field">Contact name<input class="content-input" name="contact_name" value="{{ old('contact_name', $company?->user?->name) }}" required></label>
    <label class="form-field">Account email<input class="content-input" type="email" name="email" value="{{ old('email', $company?->user?->email) }}" required></label>
    <label class="form-field">Password <small>{{ $company ? '(leave blank to keep current)' : '(minimum 8 characters)' }}</small><input class="content-input" type="password" name="password" {{ $company ? '' : 'required' }}></label>
    <label class="form-field">Region<select class="content-input" name="region" required><option value="india" @selected(old('region', $company?->region ?? 'india') === 'india')>India</option><option value="australia" @selected(old('region', $company?->region) === 'australia')>Australia</option></select></label>
    <label class="form-field">Industry<input class="content-input" name="industry" value="{{ old('industry', $company?->industry) }}"></label>
    <label class="form-field">Employee count<input class="content-input" type="number" min="0" name="employee_count" value="{{ old('employee_count', $company?->employee_count) }}"></label>
    <label class="form-field form-field-wide">Description<textarea class="content-input" name="description" rows="5">{{ old('description', $company?->description) }}</textarea></label>
</div>
<div class="form-actions"><button class="primary-btn" type="submit">{{ $company ? 'Update company' : 'Create company account' }}</button><a class="secondary-btn" href="{{ route('admin.companies.index') }}">Cancel</a></div>
