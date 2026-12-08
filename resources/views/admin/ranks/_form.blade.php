@include('admin.partials.form-errors')
@php($backgroundColor = old('background_color') ?: ($rank?->background_color ?: '#ffffff'))
<div class="form-grid">
    <label class="form-field">Rank<input class="content-input" type="number" name="level" min="1" value="{{ old('level', $rank?->level) }}" required></label>
    <label class="form-field">Name<input class="content-input" name="name" value="{{ old('name', $rank?->name) }}" required></label>
    <label class="form-field">Image<input class="content-input" type="file" name="image" accept="image/jpeg,image/png,image/webp">@if ($rank?->imageUrl())<small>Choose a new image to replace the current one.</small>@endif</label>
    <label class="form-field">Background color<input class="content-input" type="color" name="background_color" value="{{ $backgroundColor }}"></label>
    <label class="form-field">Kit item<input class="content-input" name="kit_item" value="{{ old('kit_item', $rank?->kit_item) }}"></label>
    <label class="form-field">Hours required<input class="content-input" type="number" name="hours_required" min="0" value="{{ old('hours_required', $rank?->hours_required ?? 0) }}"></label>
    <label class="form-field">Shares required<input class="content-input" type="number" name="shares_required" min="0" value="{{ old('shares_required', $rank?->shares_required ?? 0) }}"></label>
</div>
<div class="form-actions"><button class="primary-btn" type="submit">{{ $rank ? 'Update rank' : 'Create rank' }}</button><a class="secondary-btn" href="{{ route('admin.ranks.index') }}">Cancel</a></div>