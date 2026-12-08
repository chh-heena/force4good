@php
  /** @var \App\Models\Activity $activity */
  $volunteer = $activity->volunteer;
  $share = app(\App\Services\ShareMessage::class)->forActivity($activity);
  $profileUrl = $share['url'];
  $causeSlug = strtolower(preg_replace('/[^a-z]+/i', '', (string) $activity->cause) ?: 'education');
  $causeClass = match (true) {
      str_contains(strtolower((string) $activity->cause), 'environ') => 'c-environ',
      str_contains(strtolower((string) $activity->cause), 'health') => 'c-health',
      str_contains(strtolower((string) $activity->cause), 'poverty') => 'c-poverty',
      default => 'c-education',
  };
@endphp
<div class="activity-card" data-cause="{{ $causeSlug }}">
  <div class="card-header">
    <a href="{{ $profileUrl }}" class="vol-avatar feed-i15">{{ $volunteer?->initials() ?? 'V' }}</a>
    <div class="vol-info">
      <div class="vol-name-row">
        <a href="{{ $profileUrl }}" class="vol-name" style="text-decoration:none;color:inherit;">{{ $volunteer?->name }}</a>
        @if ($volunteer?->linkedin)
          <a href="{{ $volunteer->linkedin }}" target="_blank" class="li-icon-link" title="View LinkedIn profile">in</a>
        @endif
      </div>
      <div class="vol-meta">
        <strong>{{ $volunteer?->job_title ?: 'Volunteer' }}</strong>
        @if ($volunteer?->company)
          <span class="sep">·</span>
          {{ $volunteer->company->name }}
        @endif
      </div>
    </div>
    <div class="card-cause">
      @if ($activity->cause)
        <a href="{{ route('feed', ['cause' => $activity->cause]) }}" class="cause-tag {{ $causeClass }} feed-i27" title="See all activities for this cause">{{ $activity->cause }}</a>
      @endif
      <span class="time-ago">{{ optional($activity->created_at)->format('j M Y, g:i A') }}</span>
    </div>
  </div>

  @if ($activity->photo)
    <img class="feed-i28" src="{{ asset('storage/'.$activity->photo) }}" alt="Activity photo" loading="lazy">
  @endif

  <div class="card-body">
    @if ($activity->taggedVolunteers->isNotEmpty())
      <div class="tagged-with">
        <span class="tagged-with-label">🤝 with</span>
        @foreach ($activity->taggedVolunteers as $tagged)
          <a href="{{ route('volunteers.show', $tagged) }}" class="tagged-person">
            <span class="tagged-avatar feed-i29">{{ $tagged->initials() }}</span>{{ $tagged->name }}
          </a>
        @endforeach
        <span class="tag-notif">🔔 {{ $activity->taggedVolunteers->count() }} notified</span>
      </div>
    @endif

    <p class="card-desc">{{ $activity->description }}</p>
    
    @if ($activity->nfp)
      <div class="nfp-chips">
        <a href="{{ $activity?->nfp?->website ?? '#' }}" class="nfp-chip feed-i27" title="See all volunteers for this NFP">
          <div class="nfp-chip-icon"><svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg></div>
          <span class="nfp-chip-name">{{ $activity->nfp->name }}</span>
          
        </a>
      </div>
    @endif

    <div class="hours-pill">
      <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      {{ number_format((float) $activity->hours, 1) }} hours volunteered
      @if ($volunteer?->document?->isVerified())
        <span class="feed-i31"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#0d7a6e" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>Verified</span>
      @endif
    </div>
  </div>

  <div class="card-footer">
    <span class="share-label">Share to inspire:</span>
    <div class="share-menu-wrap">
      <button type="button" class="share-trigger" data-open-share-menu aria-expanded="false">↗ Share</button>
      <div class="share-menu" role="menu" aria-label="Share this post">
        @auth
          <a href="{{ $share['urls']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-li" data-share-platform="linkedin" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}"><div class="share-dot feed-i20"></div>LinkedIn</a>
          <a href="{{ $share['urls']['instagram'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-ig" data-share-platform="instagram" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}"><div class="share-dot feed-i21"></div>Instagram</a>
          <a href="{{ $share['urls']['facebook'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-fb" data-share-platform="facebook" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}"><div class="share-dot feed-i22"></div>Facebook</a>
          <a href="{{ $share['urls']['x'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-x" data-share-platform="x" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}"><div class="share-dot feed-i23"></div>X</a>
          <a href="{{ $share['urls']['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-wa" data-share-platform="whatsapp" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}"><div class="share-dot feed-i24"></div>WhatsApp</a>
        @else
          <a href="{{ route('login') }}" class="share-btn share-li"><div class="share-dot feed-i20"></div>LinkedIn</a>
          <a href="{{ route('login') }}" class="share-btn share-ig"><div class="share-dot feed-i21"></div>Instagram</a>
          <a href="{{ route('login') }}" class="share-btn share-fb"><div class="share-dot feed-i22"></div>Facebook</a>
          <a href="{{ route('login') }}" class="share-btn share-x"><div class="share-dot feed-i23"></div>X</a>
          <a href="{{ route('login') }}" class="share-btn share-wa"><div class="share-dot feed-i24"></div>WhatsApp</a>
        @endauth
      </div>
    </div>
    <button
      class="like-btn {{ ! empty($activity->inspired_by_user) ? 'liked' : '' }}"
      type="button"
      data-inspire-btn
      data-activity-id="{{ $activity->id }}"
      data-inspired="{{ ! empty($activity->inspired_by_user) ? '1' : '0' }}"
      data-count="{{ (int) ($activity->inspirations_count ?? 0) }}"
    ><svg class="icon-sm" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>{{ ! empty($activity->inspired_by_user) ? 'Inspired ✓' : 'Inspired' }} · {{ (int) ($activity->inspirations_count ?? 0) }}</button>
  </div>
</div>
