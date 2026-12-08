@include('admin.partials.form-errors')
<div class="form-grid">
    <label class="form-field">Organisation name<input class="content-input" name="name" value="{{ old('name', $nfp?->name) }}" required></label>
    <label class="form-field">Contact name<input class="content-input" name="contact_name" value="{{ old('contact_name', $nfp?->user?->name) }}" required></label>
    <label class="form-field">Account email<input class="content-input" type="email" name="email" value="{{ old('email', $nfp?->user?->email) }}" required></label>
    <label class="form-field">Password <small>{{ $nfp ? '(leave blank to keep current)' : '(minimum 8 characters)' }}</small><input class="content-input" type="password" name="password" {{ $nfp ? '' : 'required' }}></label>
    <label class="form-field">Region<select class="content-input" name="region" required><option value="india" @selected(old('region', $nfp?->region ?? 'india') === 'india')>India</option><option value="australia" @selected(old('region', $nfp?->region) === 'australia')>Australia</option></select></label>
    <label class="form-field">Cause<input class="content-input" name="cause" value="{{ old('cause', $nfp?->cause) }}"></label>
    <label class="form-field form-field-wide">Description<textarea class="content-input" name="description" rows="5">{{ old('description', $nfp?->description) }}</textarea></label>
</div>
<div class="form-actions"><button class="primary-btn" type="submit">{{ $nfp ? 'Update NFP' : 'Create NFP account' }}</button><a class="secondary-btn" href="{{ route('admin.nfps.index') }}">Cancel</a></div>
