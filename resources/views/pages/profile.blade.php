@extends('layouts.app')

@php
  $profileShare = app(\App\Services\ShareMessage::class)->forVolunteer($volunteer);
@endphp

@section('title', ($isOwner ? 'My Profile' : $volunteer->name).' — Force4Good')
@section('meta_description', $profileShare['caption'])
@section('og_title', $profileShare['caption'])
@section('og_description', $profileShare['caption'])
@section('og_url', $profileShare['url'])
@section('og_image', $profileShare['image'])

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/profile.css') }}?v={{time()}}">
@endpush

@section('content')
@php
  $totalShares = (int) $shareCounts->sum();
  $liShares = (int) ($shareCounts['linkedin'] ?? 0);
  $igShares = (int) ($shareCounts['instagram'] ?? 0);
  $fbShares = (int) ($shareCounts['facebook'] ?? 0);
  $xShares = (int) ($shareCounts['x'] ?? 0);
  $waShares = (int) ($shareCounts['whatsapp'] ?? 0);
  $nfpHours = $activities->groupBy(fn ($a) => $a->nfp_id ?: 'none')
    ->map(fn ($group) => [
      'nfp' => $group->first()->nfp,
      'hours' => (float) $group->sum('hours'),
    ])
    ->filter(fn ($row) => $row['nfp'])
    ->sortByDesc('hours')
    ->values();
  $maxNfpHours = max(1.0, (float) ($nfpHours->max('hours') ?: 1));
  $causes = $activities->pluck('cause')->filter()->unique()->values();
  $hours = (float) $volunteer->total_hours;
  $currentRank = getRankForHours($ranks, $hours);
  $currentLevel = (int) ($currentRank->level ?? 0);
  $nextRank = $ranks->first(fn ($r) => (int) $r->level === $currentLevel + 1);
  $rankEmojis = [
    'Recruit' => '🎖',
    'Volunteer' => '🟠',
    'Changemaker' => '🚀',
    'Champion' => '🏅',
    'Hero' => '🌟',
    'Legend' => '🏆',
    'Leader' => '⭐',
  ];
  $causeClass = function (?string $cause): string {
    $c = strtolower($cause ?? '');
    if (str_contains($c, 'health')) return 'c-health';
    if (str_contains($c, 'education')) return 'c-blue';
    return 'c-green';
  };
  $galleryPhotos = $galleryPhotos ?? collect();
  $profileGalleryPhotos = $galleryPhotos->values();
  $profileGalleryPosts = $profileGalleryPhotos
    ->groupBy(fn ($photo) => $photo->gallery_post_id ?: 'photo-'.$photo->id)
    ->map(fn ($photos) => $photos->sortBy('id')->values())
    ->values();
  $document = $volunteer->document;
@endphp

@if (session('status'))
  <div style="background:#E6F6F4;color:#0a5f56;text-align:center;padding:10px 16px;font-size:13px;font-weight:600;">{{ session('status') }}</div>
@endif

<!-- ── PROFILE HEADER ── -->
<div class="profile-header">
  <div class="profile-header-inner">
    <div class="profile-top">
      <!-- Photo -->
      <div class="profile-photo-wrap">
      <div class="profile-photo">
        @if ($volunteer->photoUrl())
          <img src="{{ $volunteer->photoUrl() }}" alt="{{ $volunteer->name }}">
        @else
          {{ $volunteer->initials() }}
        @endif
      </div>
        @if ($isOwner)
          <div class="photo-edit-btn" title="Change photo" onclick="openEditProfile()">✏️</div>
        @endif
      </div>
      <!-- Info -->
      <div class="profile-info">
        <div class="profile-name-row">
          <span class="profile-name">{{ $volunteer->name }}</span>
          @if ($volunteer->linkedin)
            <a href="{{ $volunteer->linkedin }}" target="_blank" rel="noopener" class="li-badge" title="LinkedIn profile">in</a>
          @endif
          @if ($currentRank)
            <span class="profile-i1" title="Force4Good rank">{{ $rankEmojis[$currentRank->name] ?? '🏅' }} {{ $currentRank->name }}</span>
          @endif
        </div>
        <div class="profile-title">
          {{ $volunteer->job_title ?: 'Volunteer' }}
          @if ($volunteer->company)
            · <strong>{{ $volunteer->company->name }}</strong>
          @endif
        </div>
        @if ($volunteer->bio)
          <div class="profile-why" style="display: none;">"{{ $volunteer->bio }}"</div>
        @endif
      </div>
      <!-- Actions -->
      <div class="profile-actions">
        @if ($isOwner)
          <button class="btn-edit" type="button" onclick="openEditProfile()">✏️ Edit profile</button>
        @endif
        <button class="btn-edit" type="button" onclick="shareProfile()">🔗 Share profile</button>
        @if ($isOwner)
          <button class="btn-post-activity" type="button" onclick="openModal()">📸 Post activity</button>
        @endif
      </div>
    </div>

    <!-- Stats strip -->
    <div class="stats-strip">
      <div class="stat-item">
        <div class="stat-num">{{ number_format($hours, $hours == floor($hours) ? 0 : 1) }} <span class="profile-i2">✓</span></div>
        <div class="stat-label">Hours volunteered</div>
        <div class="stat-note profile-i3">✓ Tracked on Force4Good</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" id="post-count">{{ $activities->count() }}</div>
        <div class="stat-label">Activities posted</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">{{ $nfpHours->count() }}</div>
        <div class="stat-label">NFPs supported</div>
      </div>
      <div class="stat-item profile-i4" onclick="goToSharedPosts()" title="See all posts you've shared to social media">
        <div class="stat-num" id="total-shares-stat">{{ $totalShares }}</div>
        <div class="stat-label">Posts shared</div>
        <div class="stat-note profile-i5">📢 View social shares →</div>
      </div>
      <!-- <div class="stat-item">
        <div class="stat-num">{{ $totalShares }}</div>
        <div class="stat-label">{{ $isOwner ? 'Your social reach' : 'Social shares' }}</div>
        <div class="stat-note">shares recorded</div>
      </div> -->
    </div>
  </div>
</div>

@php
  $certificates = $activities->filter(fn ($activity) => $activity->certificateUrl());
  $showCertsTab = $certificates->isNotEmpty();
  $showDocTab = $isOwner;
  $showGalleryTab = $isOwner || $profileGalleryPhotos->isNotEmpty();
  $hasMediaTabs = $showCertsTab || $showDocTab || $showGalleryTab;
  $defaultMediaTab = $showCertsTab ? 'certs' : ($showGalleryTab ? 'gallery' : 'doc');
@endphp
@if ($hasMediaTabs)
  <div class="profile-certs">
    <div class="profile-certs-inner">
      <div class="media-tabs" role="tablist">
        @if ($showCertsTab)
          <button type="button" class="media-tab{{ $defaultMediaTab === 'certs' ? ' active' : '' }}" role="tab" onclick="switchMediaTab(this,'certs')">🏅 Force4Good certificates ({{ $certificates->count() }})</button>
        @endif
        @if ($showGalleryTab)
          <button type="button" class="media-tab{{ $defaultMediaTab === 'gallery' ? ' active' : '' }}" role="tab" onclick="switchMediaTab(this,'gallery')">📷 Photos ({{ $profileGalleryPhotos->count() }})</button>
        @endif
        @if ($showDocTab)
          <button type="button" class="media-tab{{ $defaultMediaTab === 'doc' ? ' active' : '' }}" role="tab" onclick="switchMediaTab(this,'doc')">📄 Document</button>
        @endif
      </div>

      @if ($showCertsTab)
        <div class="media-panel" id="media-tab-certs" role="tabpanel" style="{{ $defaultMediaTab === 'certs' ? '' : 'display:none;' }}">
          <p class="profile-certs-lead">Recognised volunteering, including The Hans Foundation Hackathon.</p>
          <div class="profile-certs-grid">
            @foreach ($certificates as $activity)
              <article class="profile-cert-card">
                <img src="{{ $activity->certificateUrl() }}" alt="Force4Good certificate">
                <div class="profile-cert-meta">
                  <strong>{{ $activity->nfp?->name ?? 'Force4Good' }}</strong>
                  <span>{{ $activity->recognisedHoursLabel() }}</span>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      @endif

      @if ($showDocTab)
        <div class="media-panel" id="media-tab-doc" role="tabpanel" style="{{ $defaultMediaTab === 'doc' ? '' : 'display:none;' }}">
          @if ($document)
            <div style="display:flex;flex-wrap:wrap;gap:18px;align-items:flex-start;">
              <div style="width:220px;">
                @if (in_array(strtolower(pathinfo($document->path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']))
                  <img src="{{ route('profile.document.show') }}" alt="Uploaded volunteer document" style="display:block;width:220px;height:160px;object-fit:contain;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
                @else
                  <div style="display:flex;align-items:center;justify-content:center;width:220px;height:160px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;font-size:42px;">📄</div>
                @endif
              </div>
              <div style="min-width:220px;flex:1;">
                <div style="font-size:13px;color:#64748b;margin-bottom:8px;">Status</div>
                <strong style="display:inline-block;padding:6px 10px;border-radius:999px;background:{{ $document->isVerified() ? '#dcfce7' : ($document->isRejected() ? '#fee2e2' : '#fef3c7') }};color:{{ $document->isVerified() ? '#166534' : ($document->isRejected() ? '#991b1b' : '#92400e') }};font-size:13px;">{{ $document->statusLabel() }}</strong>
                <div style="margin-top:14px;"><a class="btn-edit" href="{{ route('profile.document.show') }}" target="_blank" rel="noopener">View document</a></div>
                @if ($document->isRejected())
                  <div style="font-size:13px;color:#991b1b;margin-top:14px;">This document was rejected. Please upload a new document.</div>
                @endif
              </div>
            </div>
          @else
            <div style="font-size:13px;color:#64748b;margin-bottom:14px;">No document uploaded yet.</div>
          @endif
          @if (! $document || $document->isRejected())
            <div style="margin-top:18px;"><button type="button" class="btn-edit" onclick="openDocumentUploadModal()">Upload document</button></div>
          @endif
        </div>
      @endif

      @if ($showGalleryTab)
        <div class="media-panel" id="media-tab-gallery" role="tabpanel" style="{{ $defaultMediaTab === 'gallery' ? '' : 'display:none;' }}">
          @if ($isOwner)
            <div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
              <button type="button" class="btn-edit" onclick="openGalleryModal()">📷 Post photo</button>
            </div>
          @endif
          @if ($profileGalleryPhotos->isEmpty())
            <div style="font-size:13px;color:#6b7280;padding:8px 0;">No gallery images yet.</div>
          @else
            <div class="profile-gallery-grid">
              @foreach ($profileGalleryPosts as $postPhotos)
                @php
                  $photo = $postPhotos->first();
                  $galleryPostId = $photo->gallery_post_id ?: $photo->id;
                  $photoCount = $postPhotos->count();
                  $photoLayout = match ($photoCount) {
                    1 => 'single',
                    2 => 'two',
                    3 => 'three',
                    4 => 'four',
                    default => 'many',
                  };
                  $visiblePostPhotos = $postPhotos->take(5);
                  $hiddenPhotosCount = max(0, $photoCount - $visiblePostPhotos->count());
                @endphp
                <article id="gallery-post-{{ $galleryPostId }}" class="post-card profile-gallery-card">
                  <div class="post-header">
                    <span class="post-cause c-blue">📷 Photo</span>
                    <span class="post-time">{{ optional($photo->created_at)->format('j M Y, g:i A') }}</span>
                    @if ($isOwner)
                      <form method="POST" action="{{ route('profile.gallery.destroy', $photo) }}" class="activity-delete-form gallery-photo-delete-action" onsubmit="return confirm('Delete this photo post and all its images?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="activity-delete-btn" aria-label="Delete photo post">🗑 Delete</button>
                      </form>
                    @endif
                  </div>
                  <div class="gallery-photo-post-images {{ $photoLayout }}">
                    @foreach ($visiblePostPhotos as $postPhoto)
                      <div class="gallery-photo-post-tile">
                        <button type="button" class="gallery-photo-preview-trigger" aria-label="Preview volunteer gallery photo" data-photo-url="{{ $postPhoto->url() }}" data-photo-alt="Volunteer gallery photo" data-share-id="{{ $postPhoto->id }}">
                          <img class="post-photo" src="{{ $postPhoto->url() }}" alt="Volunteer gallery photo" loading="lazy">
                        </button>
                        @if ($hiddenPhotosCount > 0 && $loop->last)
                          <span class="gallery-photo-post-more" aria-label="{{ $hiddenPhotosCount }} more photos">+{{ $hiddenPhotosCount }}</span>
                        @endif
                      </div>
                    @endforeach
                  </div>
                  @if ($hiddenPhotosCount > 0)
                    <div class="gallery-photo-post-hidden-previews" hidden>
                      @foreach ($postPhotos->skip(5) as $postPhoto)
                        <button type="button" class="gallery-photo-preview-trigger" aria-label="Preview volunteer gallery photo" data-photo-url="{{ $postPhoto->url() }}" data-photo-alt="Volunteer gallery photo" data-share-id="{{ $postPhoto->id }}"></button>
                      @endforeach
                    </div>
                  @endif
                  <div class="post-footer card-footer gallery-photo-post-actions">
                    @if ($photo->taggedVolunteers->isNotEmpty())
                      <details class="profile-gallery-card-tags" name="gallery-{{ $volunteer->id }}-tagged-volunteers">
                        <summary>🤝 {{ $photo->taggedVolunteers->count() }} {{ $photo->taggedVolunteers->count() === 1 ? 'volunteer' : 'volunteers' }} tagged</summary>
                        <div class="profile-gallery-tag-list">
                          @foreach ($photo->taggedVolunteers as $tagged)
                            <a href="{{ route('volunteers.show', $tagged) }}" class="tagged-person">{{ $tagged->name }}</a>
                          @endforeach
                        </div>
                      </details>
                    @endif
                    <div class="gallery-photo-share-action">
                      <button type="button" class="share-trigger gallery-share-trigger" aria-label="Share photo post" title="Share photo post" data-share-type="gallery_photo" data-share-id="{{ $photo->id }}" data-share-url="{{ route('volunteers.show', $volunteer).'#gallery-post-'.$galleryPostId }}" data-share-images="{{ $postPhotos->map(fn ($postPhoto) => $postPhoto->url())->values()->toJson() }}" data-share-title="Force4Good photo post">↗ Share</button>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>
          @endif
        </div>
      @endif
    </div>
  </div>
@endif

<!-- ── POSTS SHARED BANNER ── -->
<div class="share-reward-bar">
  <div class="share-reward-inner">
    <div class="share-reward-icon">📢</div>
    <div class="share-reward-text">
      <div class="share-reward-title">Posts shared to social media</div>
      <div class="share-reward-sub">Every volunteer post you've shared to social media, broken down by platform. Keep spreading the word and inspiring others to give back.</div>
    </div>
    <div class="share-counters">
      <div class="share-counter-card share-counter-total">
        <div class="share-counter-num" id="counter-total">{{ $totalShares }}</div>
        <div class="share-counter-label">Total shares</div>
      </div>
      <div class="share-counter-card">
        <div class="share-counter-num scn-li" id="counter-li">{{ $liShares }}</div>
        <div class="share-counter-label">LinkedIn</div>
      </div>
      <div class="share-counter-card">
        <div class="share-counter-num scn-ig" id="counter-ig">{{ $igShares }}</div>
        <div class="share-counter-label">Instagram</div>
      </div>
      <div class="share-counter-card">
        <div class="share-counter-num scn-fb" id="counter-fb">{{ $fbShares }}</div>
        <div class="share-counter-label">Facebook</div>
      </div>
      <div class="share-counter-card">
        <div class="share-counter-num profile-i6" id="counter-x">{{ $xShares }}</div>
        <div class="share-counter-label">X</div>
      </div>
      <div class="share-counter-card">
        <div class="share-counter-num profile-i7" id="counter-wa">{{ $waShares }}</div>
        <div class="share-counter-label">WhatsApp</div>
      </div>
    </div>
  </div>
</div>

<!-- ── MAIN ── -->
<div class="main">

  <!-- ── FEED ── -->
  <div>
    <div class="feed-header">
      <div class="feed-title">{{ $isOwner ? 'My activities' : $volunteer->name.'\'s activities' }}</div>
      <div class="feed-tabs">
        <button class="feed-tab active" onclick="switchTab(this,'my')">{{ $isOwner ? 'My posts' : 'Posts' }}</button>
        @if ($isOwner)
          <button class="feed-tab" onclick="switchTab(this,'shared')">Posts I've shared</button>
        @endif
      </div>
    </div>

    <!-- Composer -->
    @if ($isOwner)
    <div class="composer-card">
      <div class="composer-row">
        <div class="composer-avatar">{{ $volunteer->initials() }}</div>
        <div class="composer-trigger" onclick="openModal()">Share your latest volunteering activity...</div>
        <div class="composer-photo-btn" onclick="openModal()" title="Add photo">📸</div>
      </div>
      <div class="profile-i8">
        <button class="profile-i9" type="button" onclick="openModal()">⏱ Log volunteering</button>
        <button class="profile-i10" type="button" onclick="openDonationModal()">💝 Log a donation</button>
      </div>
    </div>
    @endif

    <!-- ── MY POSTS TAB ── -->
    <div id="tab-my">
      @forelse ($activities as $activity)
        @php
          $causeCss = $causeClass($activity->cause);
          $title = \Illuminate\Support\Str::limit($activity->description, 90, '…');
        @endphp
        <div class="post-card" data-post-id="activity-{{ $activity->id }}">
          <div class="post-header">
            <span class="post-cause {{ $causeCss }}">{{ $activity->cause }}</span>
            <span class="post-time">{{ optional($activity->created_at)->format('j M Y, g:i A') }}</span>
            @if ($isOwner)
              <form method="POST" action="{{ route('activities.destroy', $activity) }}" class="activity-delete-form" onsubmit="return confirm('Delete this activity?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="activity-delete-btn">🗑 Delete</button>
              </form>
            @endif
          </div>
          @if ($activity->photo)
            <img class="post-photo" src="{{ asset('storage/'.$activity->photo) }}" alt="Activity photo" loading="lazy" style="display:block;width:100%;max-height:360px;object-fit:cover;border-radius:12px;margin:12px 0 0;">
          @else
            <div class="post-photo">🌟</div>
          @endif
          <div class="post-body">
            <div class="post-title">{{ $title }}</div>
            @if ($activity->taggedVolunteers->isNotEmpty())
              <div class="tagged-with">
                <span class="tagged-with-label">🤝 with</span>
                @foreach ($activity->taggedVolunteers as $tagged)
                  <a href="{{ route('volunteers.show', $tagged) }}" class="tagged-person">
                    <span class="tagged-avatar profile-i11">{{ $tagged->initials() }}</span>{{ $tagged->name }}
                  </a>
                @endforeach
                @if ($isOwner)
                  <span class="tag-notif">🔔 Notified</span>
                @endif
              </div>
            @endif

            <div class="post-desc">{{ $activity->description }}</div>
            @if ($activity->nfp)
              <div class="nfp-chip">
                <div class="nfp-chip-icon">🏠</div>
                @if ($activity->nfp->website)
                  <a class="nfp-chip-name" href="{{ \App\Models\Nfp::normalizeWebsite($activity->nfp->website) }}" target="_blank" rel="noopener noreferrer">{{ $activity->nfp->name }}</a>
                @else
                  <span class="nfp-chip-name">{{ $activity->nfp->name }}</span>
                @endif
                <span class="profile-i13">·</span>
                <span class="nfp-chip-hrs">{{ number_format((float) $activity->hours, 1) }} hrs</span>
                @if ($isOwner)
                  <button type="button" class="nfp-chip-edit js-edit-activity" data-activity-id="{{ $activity->id }}" data-cause="{{ e($activity->cause) }}" data-hours="{{ $activity->hours }}" data-date="{{ optional($activity->activity_date)->format('Y-m-d') }}" data-description="{{ e($activity->description) }}" data-nfp-id="{{ $activity->nfp_id }}" data-nfp-name="{{ $activity->nfp ? e($activity->nfp->name) : '' }}" data-tagged="{{ $activity->taggedVolunteers->pluck('id')->implode(',') }}">✏️ Edit post</button>
                @endif
              </div>
            @else
              <div class="nfp-chip">
                <div class="nfp-chip-icon">⏱</div>
                <span class="nfp-chip-name">Volunteering</span>
                <span class="profile-i13">·</span>
                <span class="nfp-chip-hrs">{{ number_format((float) $activity->hours, 1) }} hrs</span>
                @if ($isOwner)
                  <button type="button" class="nfp-chip-edit js-edit-activity" data-activity-id="{{ $activity->id }}" data-cause="{{ e($activity->cause) }}" data-hours="{{ $activity->hours }}" data-date="{{ optional($activity->activity_date)->format('Y-m-d') }}" data-description="{{ e($activity->description) }}" data-nfp-id="" data-nfp-name="" data-tagged="{{ $activity->taggedVolunteers->pluck('id')->implode(',') }}">✏️ Edit post</button>
                @endif
              </div>
            @endif
          </div>
          <div class="post-footer card-footer">
            @php
              $share = app(\App\Services\ShareMessage::class)->forActivity($activity);
            @endphp
            <span class="share-label">{{ $isOwner ? 'Promote:' : 'Share this post:' }}</span>
            <div class="share-menu-wrap">
              <button type="button" class="share-trigger" data-open-share-menu aria-expanded="false">↗ Share</button>
              <div class="share-menu" role="menu" aria-label="Share this post">
                @auth
                  <a href="{{ $share['urls']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-li" data-share-platform="linkedin" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" onclick="shareOwn(event,'LinkedIn')"><div class="share-dot profile-i14"></div>LinkedIn</a>
                  <a href="{{ $share['urls']['instagram'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-ig" data-share-platform="instagram" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" onclick="shareOwn(event,'Instagram')"><div class="share-dot profile-i15"></div>Instagram</a>
                  <a href="{{ $share['urls']['facebook'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-fb" data-share-platform="facebook" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" onclick="shareOwn(event,'Facebook')"><div class="share-dot profile-i16"></div>Facebook</a>
                  <a href="{{ $share['urls']['x'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-x" data-share-platform="x" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" onclick="shareOwn(event,'X')"><div class="share-dot profile-i17"></div>X</a>
                  <a href="{{ $share['urls']['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="share-btn share-wa" data-share-platform="whatsapp" data-share-type="activity" data-share-id="{{ $activity->id }}" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" onclick="shareOwn(event,'WhatsApp')"><div class="share-dot profile-i18"></div>WhatsApp</a>
                @else
                  <a href="{{ route('login') }}" class="share-btn share-li"><div class="share-dot profile-i14"></div>LinkedIn</a>
                  <a href="{{ route('login') }}" class="share-btn share-ig"><div class="share-dot profile-i15"></div>Instagram</a>
                  <a href="{{ route('login') }}" class="share-btn share-fb"><div class="share-dot profile-i16"></div>Facebook</a>
                  <a href="{{ route('login') }}" class="share-btn share-x"><div class="share-dot profile-i17"></div>X</a>
                  <a href="{{ route('login') }}" class="share-btn share-wa"><div class="share-dot profile-i18"></div>WhatsApp</a>
                @endauth
              </div>
            </div>
            <button class="like-btn" type="button" onclick="toggleLike(this)">🤍 Inspired · 0</button>
          </div>
        </div>
      @empty
        <div class="post-card">
          <div class="post-body">
            <div class="post-desc">{{ $isOwner ? 'No activities posted yet. Share your first volunteering story!' : 'No activities posted yet.' }}</div>
          </div>
        </div>
      @endforelse
    </div><!-- /tab-my -->

    <!-- ── POSTS I'VE SHARED TAB ── -->
    <div class="profile-i23" id="tab-shared" style="display:none;">
      <div class="profile-i24">
        🏅 <strong>You've shared {{ $totalShares }} posts to social media.</strong> Every share helps spread inspiration — keep going!
      </div>
      <div class="post-card">
        <div class="post-body">
          <div class="post-desc">Detailed share history from other volunteers will appear here as you amplify their work.</div>
        </div>
      </div>
    </div><!-- /tab-shared -->
  </div>

  <!-- ── SIDEBAR ── -->
  <aside class="sidebar">

    <!-- NFP breakdown -->
    <div class="sidebar-card">
      <div class="sc-head">
        <div class="sc-title">{{ $isOwner ? 'NFPs I support' : 'NFPs supported' }}</div>
        <span class="sc-link">{{ number_format($hours, $hours == floor($hours) ? 0 : 1) }} hrs total</span>
      </div>
      <div class="sc-body">
        @forelse ($nfpHours as $row)
          @php $pct = min(100, round(($row['hours'] / $maxNfpHours) * 100)); @endphp
          <div class="nfp-stat-row">
            <div class="nfp-stat-icon">🏠</div>
            <div class="nfp-stat-info">
              <div class="nfp-stat-name">{{ $row['nfp']->name }}</div>
              <div class="nfp-bar"><div class="nfp-bar-fill" style="width:{{ $pct }}%"></div></div>
            </div>
            <div class="nfp-hrs-pill">{{ number_format($row['hours'], 1) }} hrs</div>
          </div>
        @empty
          <div style="font-size:13px;color:#888;">No NFP hours logged yet.</div>
        @endforelse
      </div>
    </div>

    <!-- Sharing breakdown -->
    <div class="sidebar-card">
      <div class="sc-head">
        <div class="sc-title">🏅 Sharing score breakdown</div>
      </div>
      <div class="sc-body">
        <div class="profile-i35">Times this profile has shared posts to social media</div>
        <div class="share-mini-row">
          <div class="share-mini-icon profile-i36">
            <span class="profile-i37">in</span>
          </div>
          <div class="share-mini-info">LinkedIn</div>
          <div class="share-mini-count profile-i38" id="sb-li">{{ $liShares }}</div>
        </div>
        <div class="share-mini-row">
          <div class="share-mini-icon profile-i39">📷</div>
          <div class="share-mini-info">Instagram</div>
          <div class="share-mini-count profile-i40" id="sb-ig">{{ $igShares }}</div>
        </div>
        <div class="share-mini-row">
          <div class="share-mini-icon profile-i41">👍</div>
          <div class="share-mini-info">Facebook</div>
          <div class="share-mini-count profile-i42" id="sb-fb">{{ $fbShares }}</div>
        </div>
        <div class="profile-i43">
          <span class="profile-i28">Total shares</span>
          <div class="profile-i44" id="sb-total">{{ $totalShares }}</div>
        </div>
      </div>
    </div>

    <!-- Causes -->
    <div class="sidebar-card">
      <div class="sc-head"><div class="sc-title">{{ $isOwner ? 'My causes' : 'Causes' }}</div></div>
      <div class="sc-body">
        <div>
          @forelse ($causes as $cause)
            <span class="cause-pill">{{ $cause }}</span>
          @empty
            <span style="font-size:13px;color:#888;">No causes yet.</span>
          @endforelse
        </div>
      </div>
    </div>

    @if ($isOwner && $donations->isNotEmpty())
      <div class="sidebar-card">
        <div class="sc-head"><div class="sc-title">🔒 Private donations</div></div>
        <div class="sc-body">
          @foreach ($donations as $donation)
            <div style="font-size:13px;padding:8px 0;border-bottom:1px solid #eee;">
              <strong>₹{{ number_format((float) $donation->amount, 0) }}</strong>
              · {{ $donation->nfp?->name ?: 'NFP' }}
              <div style="color:#888;font-size:12px;">{{ optional($donation->donated_at)->format('j M Y') }}</div>
            </div>
          @endforeach
        </div>
      </div>
    @endif

    <!-- Force4Good Rank — mirrors the ranks on the Rewards page, driven by volunteered hours -->
    <div class="sidebar-card">
      <div class="sc-head">
        <div class="sc-title">🎖 {{ $isOwner ? 'Your' : '' }} Force4Good Rank</div>
        <a href="{{ route('rewards') }}" class="sc-link">View rewards →</a>
      </div>
      <div class="sc-body">
        <div class="track-header">
          <span class="track-icon">⏱</span>
          <span class="track-title">Earned through volunteered hours</span>
          <span class="track-current">{{ $rankEmojis[$currentRank->name ?? ''] ?? '🏅' }} {{ $currentRank->name ?? 'Recruit' }}</span>
        </div>

        @foreach ($ranks as $rank)
          @php
            $earned = $currentLevel >= (int) $rank->level;
            $isCurrent = (int) ($currentRank?->id) === (int) $rank->id;
            $tierClass = $isCurrent ? 'badge-tier current-tier profile-i45' : ($earned ? 'badge-tier profile-i45' : 'badge-tier locked-tier profile-i45');
          @endphp
          <a href="{{ route('rewards') }}" class="{{ $tierClass }}">
            <div class="tier-emoji">{{ $rankEmojis[$rank->name] ?? '🎖' }}</div>
            <div class="tier-info">
              <div class="tier-name {{ $earned || $isCurrent ? '' : 'locked' }}">
                {{ $rank->name }}
                @if ($isCurrent)
                  <span class="profile-i48">Current</span>
                @elseif ($earned)
                  <span class="profile-i46">Earned</span>
                @endif
              </div>
              <div class="tier-threshold {{ $isCurrent ? 'profile-i5' : '' }}">
                {{ $rank->earnCriteriaLabel() }}
                @if ($isCurrent)
                  <!-- — you've given {{ number_format($hours, $hours == floor($hours) ? 0 : 1) }} hrs ✓ -->
                @endif
              </div>
            </div>
            @if ($earned && ! $isCurrent)
              <div class="tier-check">✅</div>
            @elseif (! $earned)
              <div class="tier-lock">🔒</div>
            @endif
          </a>

          @if ($isCurrent && $nextRank && $nextRank->hours_required > 0)
            @php
              $need = (float) $nextRank->hours_required;
              $pct = min(100, round(($hours / max(1, $need)) * 100));
              $remain = max(0, $need - $hours);
            @endphp
            <div class="next-level-bar">
              <div class="nl-label">Progress to <strong>{{ $rankEmojis[$nextRank->name] ?? '' }} {{ $nextRank->name }}</strong> ({{ number_format($need, 0) }} hrs) <span>{{ number_format($hours, 0) }} / {{ number_format($need, 0) }} hrs</span></div>
              <div class="nl-bar"><div class="nl-fill" style="width:{{ $pct }}%"></div></div>
              <div class="nl-hint">{{ number_format($remain, 0) }} more volunteered hours to unlock {{ $rankEmojis[$nextRank->name] ?? '' }} {{ $nextRank->name }}</div>
            </div>
          @endif
        @endforeach

        <div class="profile-i51">
          <a class="profile-i52" href="{{ route('rewards') }}">See all ranks &amp; rewards →</a>
        </div>
      </div>
    </div>

  </aside>
</div><!-- /main -->

@if ($isOwner)
<!-- ── EDIT PROFILE MODAL ── -->
<div class="modal-overlay" id="edit-profile-overlay" onclick="closeEditOutside(event)">
  <div class="modal" id="edit-profile-modal">
    <div class="modal-header">
      <div class="modal-title">✏️ Edit your profile</div>
      <div class="modal-close" onclick="closeEditProfile()">✕</div>
    </div>
    <form method="POST" action="{{ route('profile.update') }}">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Full name <span class="m-req">*</span></label>
            <input class="m-input" name="name" type="text" value="{{ old('name', $volunteer->name) }}" required maxlength="120">
          </div>
          <div class="m-group">
            <label class="m-label">Job title</label>
            <input class="m-input" name="job_title" type="text" value="{{ old('job_title', $volunteer->job_title) }}" maxlength="120">
          </div>
        </div>
        <div class="m-group">
          <label class="m-label">Company / Organisation</label>
          <input class="m-input" name="company" type="text" value="{{ old('company', $volunteer->company?->name) }}" maxlength="160">
        </div>
        <div class="m-group">
          <label class="m-label">LinkedIn profile URL</label>
          <input class="m-input" name="linkedin" type="url" value="{{ old('linkedin', $volunteer->linkedin) }}" placeholder="https://linkedin.com/in/your-name">
        </div>
        <div class="m-group">
          <label class="m-label">Why I volunteer</label>
          <textarea class="m-textarea" name="bio" rows="4" maxlength="2000" placeholder="Tell the community what drives you to give back...">{{ old('bio', $volunteer->bio) }}</textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="m-btn-cancel" onclick="closeEditProfile()">Cancel</button>
        <button type="submit" class="m-btn-post">Save changes</button>
      </div>
    </form>
  </div>
</div>

<!-- ── VOLUNTEER GALLERY MODAL ── -->
@if ($isOwner)
<div class="modal-overlay{{ $errors->has('images') ? ' open' : '' }}" id="gallery-overlay" onclick="closeGalleryOutside(event)">
  <div class="modal" id="gallery-modal">
    <div class="modal-header">
      <div class="modal-title">📷 Post photo</div>
      <div class="modal-close" onclick="closeGalleryModal()">✕</div>
    </div>
    <form method="POST" action="{{ route('profile.gallery.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
          <div class="photo-drop" id="gallery-drop" onclick="document.getElementById('gallery-images').click()" style="min-height:170px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
          <div class="photo-drop-icon">📸</div>
          <div class="photo-drop-label">Select multiple volunteer photos</div>
          <div class="photo-drop-sub">JPG or PNG · Up to 10 photos · Max 10MB each</div>
        </div>
        <input class="profile-i23" type="file" id="gallery-images" name="images[]" accept="image/jpeg,image/png" multiple onchange="handleGalleryPhotos(this)">
        <div id="gallery-upload-error" role="alert" style="margin-top:8px;color:#b91c1c;font-size:13px;" @if (! $errors->has('images')) hidden @endif>{{ $errors->first('images') }}</div>

        <div id="gallery-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;min-height:120px;justify-content:flex-start;align-items:flex-start;"></div>

        <div class="m-group" style="margin-top:20px;">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
            <label class="m-label" for="gallery-tag-search">Tag volunteers</label>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end;">
              <span id="gallery-tag-count" aria-live="polite">0 tagged</span>
              <button type="button" class="btn-edit" aria-label="Tag all {{ $taggableVolunteers->count() }} volunteers" title="Tag all volunteers" onclick="tagAllGalleryVolunteers()" {{ $taggableVolunteers->isEmpty() ? 'disabled' : '' }}>Tag all</button>
              <button type="button" class="btn-edit" id="gallery-untag-all" onclick="untagAllGalleryVolunteers()" style="display:none;" disabled>Untag all</button>
            </div>
          </div>
          <input class="m-input" id="gallery-tag-search" type="text" placeholder="Search volunteers by name or email" autocomplete="off" onfocus="renderGalleryTagResults()">
          <div id="gallery-tag-results" style="display:none;max-height:180px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;background:#fff;margin-top:8px;"></div>
          <div id="gallery-tag-selected" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;min-height:20px;"></div>
          <div class="profile-i55">Search by name and email; multiple volunteers can be added.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="m-btn-cancel" onclick="closeGalleryModal()">Cancel</button>
        <button type="submit" class="m-btn-post">Save gallery</button>
      </div>
    </form>
  </div>
</div>
@endif

<!-- ── VOLUNTEER DOCUMENT MODAL ── -->
@if ($isOwner && (! $document || $document->isRejected()))
<div class="modal-overlay" id="document-upload-overlay" onclick="closeDocumentUploadOutside(event)">
  <div class="modal" id="document-upload-modal">
    <div class="modal-header">
      <div class="modal-title">📄 Upload volunteer document</div>
      <div class="modal-close" onclick="closeDocumentUploadModal()">✕</div>
    </div>
    <form method="POST" action="{{ route('profile.document.store') }}" enctype="multipart/form-data" id="document-upload-form">
      @csrf
      <div class="modal-body">
        <div class="photo-drop" id="document-drop" onclick="document.getElementById('volunteer-document').click()" style="min-height:180px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
          <div class="photo-drop-icon">📄</div>
          <div class="photo-drop-label">Drop your document here or click to browse</div>
          <div class="photo-drop-sub">JPG, PNG or PDF · Max 10MB</div>
        </div>
        <input class="profile-i23" id="volunteer-document" type="file" name="document" accept="image/jpeg,image/png,application/pdf" required onchange="handleDocumentFile(this)">
        <img id="document-preview" class="photo-preview-modal" src="" alt="Document preview" style="display:none;max-height:220px;object-fit:contain;">
      </div>
      <div class="modal-footer">
        <button type="button" class="m-btn-cancel" onclick="closeDocumentUploadModal()">Cancel</button>
        <button type="submit" class="m-btn-post" id="document-upload-submit">Upload document</button>
      </div>
    </form>
  </div>
</div>
@endif

<!-- ── POST ACTIVITY MODAL ── -->
<div class="modal-overlay" id="modal-overlay" onclick="closeModalOutside(event)">
  <div class="modal" id="modal">
    <div class="modal-header">
      <div class="modal-title">📸 Post a volunteering activity</div>
      <div class="modal-close" onclick="closeModal()">✕</div>
    </div>
    <form method="POST" action="{{ route('activities.store') }}" id="activity-form" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="cause" id="m-cause" value="">
      <div class="modal-body">
        <!-- Photo upload (visual only for now) -->
        <div class="photo-drop" id="photo-drop" onclick="document.getElementById('modal-photo').click()">
          <div class="photo-drop-icon">📸</div>
          <div class="photo-drop-label">Upload a photo of your activity</div>
          <div class="photo-drop-sub">JPG or PNG · Max 10MB · Click or drag and drop</div>
        </div>
        <input class="profile-i23" type="file" id="modal-photo" name="photo" accept="image/jpeg,image/png" onchange="handleModalPhoto(this)">
        <img id="modal-photo-preview" class="photo-preview-modal" src="" alt="Preview">

        <!-- Cause -->
        <div class="m-group">
          <label class="m-label">Cause <span class="m-req">*</span></label>
          <div class="cause-select-grid">
            @foreach (['🌱 Environment','📚 Education','❤️ Health','👶 Children','🏠 Poverty Alleviation','🤝 Human Rights','💼 Economic Empowerment','🧡 Social Services','🐾 Animal Welfare'] as $causeOpt)
              <div class="cause-opt" data-cause="{{ $causeOpt }}" onclick="selCause(this)">{{ $causeOpt }}</div>
            @endforeach
          </div>
        </div>

        <!-- NFP + date -->
        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Not for Profit</label>
            <select class="m-input" name="nfp_id" id="m-nfp-id">
              <option value="">Select an NFP…</option>
              @foreach ($nfps as $nfp)
                <option value="{{ $nfp->id }}">{{ $nfp->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="m-group">
            <label class="m-label">Or new NFP name</label>
            <input class="m-input" name="nfp_name" id="m-nfp" type="text" placeholder="e.g. Awaaz Foundation">
          </div>
        </div>
        <div class="m-group">
          <label class="m-label">New NFP website <span class="m-req">*</span> if you typed a name</label>
          <input class="m-input" name="nfp_website" id="m-nfp-website" type="url" placeholder="e.g. https://www.awaaz.org">
        </div>

        <!-- Hours + date -->
        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Hours volunteered <span class="m-req">*</span></label>
            <input class="m-input" name="hours" id="m-hrs" type="number" min="0.5" max="24" step="0.5" placeholder="e.g. 4" required>
          </div>
          <div class="m-group">
            <label class="m-label">Activity date <span class="m-req">*</span></label>
            <input class="m-input" name="activity_date" id="m-date" type="date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required>
          </div>
        </div>

        <!-- Description -->
        <div class="m-group">
          <label class="m-label">What did you do? Tell the community <span class="m-req">*</span></label>
          <textarea class="m-textarea" name="description" id="m-desc" required placeholder="Share what you did, who you helped, and what it meant to you. Your story could inspire the next volunteer..."></textarea>
        </div>

        <!-- Tag colleagues -->
        <div class="m-group">
          <label class="m-label">🤝 Tag colleagues who volunteered with you</label>
          <select class="m-input" name="tagged_volunteer_ids[]" id="m-tags-select" multiple size="4">
            @foreach ($taggableVolunteers as $taggable)
              <option value="{{ $taggable->id }}">{{ $taggable->name }}</option>
            @endforeach
          </select>
          <div class="profile-i55">Hold Ctrl/Cmd to select multiple colleagues. Tagged colleagues are notified.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="m-btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="m-btn-post" id="activity-submit-btn">🌟 Post activity</button>
      </div>
    </form>
  </div>
</div>

<!-- ── EDIT ACTIVITY (FULL POST) ── -->
<div class="modal-overlay" id="edit-activity-overlay" onclick="closeEditActivityOutside(event)">
  <div class="modal" id="edit-activity-modal">
    <div class="modal-header">
      <div class="modal-title">✏️ Edit post</div>
      <div class="modal-close" onclick="closeEditActivity()">✕</div>
    </div>
    <form method="POST" action="" id="edit-activity-form" data-action-template="{{ url('/activities') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <input type="hidden" name="cause" id="e-cause" value="">
      <div class="modal-body">
        <div class="photo-drop" id="edit-photo-drop" onclick="document.getElementById('edit-photo').click()">
          <div class="photo-drop-icon">📸</div>
          <div class="photo-drop-label">Change photo (optional)</div>
          <div class="photo-drop-sub">JPG or PNG · Max 10MB · Leave empty to keep current photo</div>
        </div>
        <input class="profile-i23" type="file" id="edit-photo" name="photo" accept="image/jpeg,image/png" onchange="handleEditPhoto(this)">
        <img id="edit-photo-preview" class="photo-preview-modal" src="" alt="Preview" style="display:none;">

        <div class="m-group">
          <label class="m-label">Cause <span class="m-req">*</span></label>
          <div class="cause-select-grid" id="edit-cause-grid">
            @foreach (['🌱 Environment','📚 Education','❤️ Health','👶 Children','🏠 Poverty Alleviation','🤝 Human Rights','💼 Economic Empowerment','🧡 Social Services','🐾 Animal Welfare'] as $causeOpt)
              <div class="cause-opt" data-cause="{{ $causeOpt }}" onclick="selEditCause(this)">{{ $causeOpt }}</div>
            @endforeach
          </div>
        </div>

        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Not for Profit</label>
            <select class="m-input" name="nfp_id" id="e-nfp-id">
              <option value="">Select an NFP…</option>
              @foreach ($nfps as $nfp)
                <option value="{{ $nfp->id }}">{{ $nfp->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="m-group">
            <label class="m-label">Or new NFP name</label>
            <input class="m-input" name="nfp_name" id="e-nfp" type="text" placeholder="e.g. Awaaz Foundation">
          </div>
        </div>
        <div class="m-group">
          <label class="m-label">New NFP website <span class="m-req">*</span> if you typed a name</label>
          <input class="m-input" name="nfp_website" id="e-nfp-website" type="url" placeholder="e.g. https://www.awaaz.org">
        </div>
        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Hours given <span class="m-req">*</span></label>
            <input class="m-input" name="hours" id="e-hrs" type="number" min="0.5" max="24" step="0.5" required>
          </div>
          <div class="m-group">
            <label class="m-label">Activity date <span class="m-req">*</span></label>
            <input class="m-input" name="activity_date" id="e-date" type="date" max="{{ now()->toDateString() }}" required>
          </div>
        </div>
        <div class="m-group">
          <label class="m-label">What did you do? <span class="m-req">*</span></label>
          <textarea class="m-textarea" name="description" id="e-desc" rows="4" maxlength="2000" required placeholder="Share what you did, who you helped, and what it meant to you..."></textarea>
        </div>
        <div class="m-group">
          <label class="m-label">🤝 Tag colleagues who volunteered with you</label>
          <select class="m-input" name="tagged_volunteer_ids[]" id="e-tags-select" multiple size="4">
            @foreach ($taggableVolunteers as $taggable)
              <option value="{{ $taggable->id }}">{{ $taggable->name }}</option>
            @endforeach
          </select>
          <div class="profile-i55">Hold Ctrl/Cmd to select multiple colleagues. Tagged colleagues are notified.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="m-btn-cancel" onclick="closeEditActivity()">Cancel</button>
        <button type="submit" class="m-btn-post">Save changes</button>
      </div>
    </form>
  </div>
</div>

<!-- ── DONATION MODAL ── -->
<div class="modal-overlay" id="donation-overlay" onclick="closeDonationOutside(event)">
  <div class="modal" id="donation-modal">
    <div class="modal-header profile-i56">
      <div class="modal-title profile-i57">💰 Log a donation</div>
      <div class="modal-close" onclick="closeDonationModal()">✕</div>
    </div>
    <form method="POST" action="{{ route('donations.store') }}" id="donation-form">
      @csrf
      <div class="modal-body">
        <div class="profile-i58">
          🔒 <strong>Your giving stays private.</strong> Donations are never shown publicly or on any leaderboard.
        </div>

        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Amount donated (₹) <span class="m-req">*</span></label>
            <input class="m-input" name="amount" id="d-amount" type="number" min="1" step="0.01" placeholder="e.g. 25000" required>
          </div>
          <div class="m-group">
            <label class="m-label">Date of donation <span class="m-req">*</span></label>
            <input class="m-input" name="donated_at" id="d-date" type="date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required>
          </div>
        </div>

        <div class="m-row">
          <div class="m-group">
            <label class="m-label">Not for Profit you donated to</label>
            <select class="m-input" name="nfp_id" id="d-nfp-id">
              <option value="">Select an NFP…</option>
              @foreach ($nfps as $nfp)
                <option value="{{ $nfp->id }}">{{ $nfp->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="m-group">
            <label class="m-label">Or NFP name</label>
            <input class="m-input" name="nfp_name" id="d-nfp" type="text" placeholder="e.g. Teach For India">
          </div>
        </div>
        <div class="m-group">
          <label class="m-label">New NFP website <span class="m-req">*</span> if you typed a name</label>
          <input class="m-input" name="nfp_website" id="d-nfp-website" type="url" placeholder="e.g. https://www.teachforindia.org">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="m-btn-cancel" onclick="closeDonationModal()">Cancel</button>
        <button type="submit" class="m-btn-post profile-i66">💰 Save my donation</button>
      </div>
    </form>
  </div>
</div>
@endif

<!-- ── SHARE GALLERY PHOTO MODAL ── -->
<div id="gallery-photo-share-modal" onclick="if(event.target===this)closeGalleryPhotoShareModal()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:8200;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:32px;max-width:380px;width:calc(100% - 32px);box-shadow:0 24px 60px rgba(0,0,0,.2);">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <div style="font-family:'DM Serif Display',serif;font-size:20px;">Share this photo post</div>
      <button type="button" onclick="closeGalleryPhotoShareModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#999;">✕</button>
    </div>
    <button type="button" class="gallery-photo-file-share-btn" onclick="shareGalleryPhotoFile()" disabled style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:12px;background:#0a5f56;color:#fff;border:0;border-radius:9px;padding:12px 14px;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;">
      <span aria-hidden="true">↗</span><span class="gallery-photo-file-share-label">Preparing photos...</span>
    </button>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
      <button type="button" class="gallery-photo-share-btn" data-share-platform="linkedin" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-text="" onclick="doShareGalleryPhoto('LinkedIn')" style="display:flex;align-items:center;gap:8px;background:#EBF3FB;color:#0A66C2;border:1.5px solid #c8dff5;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:#0A66C2;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:900;">in</span>LinkedIn</button>
      <button type="button" class="gallery-photo-share-btn" data-share-platform="instagram" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-text="" onclick="doShareGalleryPhoto('Instagram')" style="display:flex;align-items:center;gap:8px;background:#FDE8F5;color:#C13584;border:1.5px solid #F4B8E4;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-radius:3px;display:inline-block;"></span>Instagram</button>
      <button type="button" class="gallery-photo-share-btn" data-share-platform="facebook" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-text="" onclick="doShareGalleryPhoto('Facebook')" style="display:flex;align-items:center;gap:8px;background:#E8EDF9;color:#1877F2;border:1.5px solid #B5C8F4;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:#1877F2;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:900;">f</span>Facebook</button>
      <button type="button" class="gallery-photo-share-btn" data-share-platform="x" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-text="" onclick="doShareGalleryPhoto('X')" style="display:flex;align-items:center;gap:8px;background:#e8e8e8;color:#000;border:1.5px solid #ccc;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:#000;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:900;">𝕏</span>X</button>
      <button type="button" class="gallery-photo-share-btn" data-share-platform="whatsapp" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-text="" onclick="doShareGalleryPhoto('WhatsApp')" style="display:flex;align-items:center;gap:8px;background:#e7f9ef;color:#128C7E;border:1.5px solid #b2dfc9;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="font-size:14px;">💬</span>WhatsApp</button>
      <button type="button" class="gallery-photo-share-btn" data-share-platform="copy" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-text="" onclick="doShareGalleryPhoto('Copy')" style="display:flex;align-items:center;gap:8px;background:#f5f0ea;color:#555;border:1.5px solid #e0dbd2;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="font-size:14px;">🔗</span>Copy post link</button>
    </div>
  </div>
</div>

<div id="gallery-photo-preview-modal" class="gallery-photo-preview-overlay" onclick="if(event.target===this)closeGalleryPhotoPreview()">
  <div class="gallery-photo-preview-dialog" role="dialog" aria-modal="true" aria-label="Volunteer gallery photo preview">
    <div class="gallery-photo-preview-toolbar">
      <button type="button" class="gallery-photo-preview-close" aria-label="Close photo preview" onclick="closeGalleryPhotoPreview()">&times;</button>
      <span id="gallery-photo-preview-counter" class="gallery-photo-preview-counter" aria-live="polite"></span>
      <button type="button" id="gallery-preview-share-trigger" class="gallery-share-trigger gallery-photo-preview-share" aria-label="Share photo" title="Share photo" data-share-type="gallery_photo" data-share-id="" data-share-url="" data-share-title="Volunteer gallery photo">🔗 Share</button>
    </div>
    <div class="gallery-photo-preview-stage">
      <button type="button" class="gallery-photo-preview-nav previous" aria-label="Previous photo" title="Previous photo" onclick="navigateGalleryPhotoPreview(-1)">‹</button>
      <img id="gallery-photo-preview-image" class="gallery-photo-preview-image" src="" alt="Volunteer gallery photo">
      <button type="button" class="gallery-photo-preview-nav next" aria-label="Next photo" title="Next photo" onclick="navigateGalleryPhotoPreview(1)">›</button>
    </div>
  </div>
</div>

<!-- ── SHARE PROFILE MODAL ── -->
<div id="share-profile-modal" onclick="if(event.target===this)closeShareProfileModal()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:8000;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:32px;max-width:360px;width:calc(100% - 32px);box-shadow:0 24px 60px rgba(0,0,0,.2);">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <div style="font-family:'DM Serif Display',serif;font-size:20px;">Share this profile</div>
      <button type="button" onclick="closeShareProfileModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#999;">✕</button>
    </div>
    <div style="background:#f8f5f1;border:1px solid #ede8e1;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;line-height:1.5;color:#333;white-space:pre-wrap;">{{ $profileShare['text'] }}</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
      <button type="button" class="profile-share-btn" data-share-platform="linkedin" data-share-type="volunteer" data-share-id="{{ $volunteer->id }}" data-share-url="{{ $profileShare['url'] }}" data-share-text="{{ $profileShare['text'] }}" onclick="doShareProfile('LinkedIn')" style="display:flex;align-items:center;gap:8px;background:#EBF3FB;color:#0A66C2;border:1.5px solid #c8dff5;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:#0A66C2;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:900;">in</span>LinkedIn</button>
      <button type="button" class="profile-share-btn" data-share-platform="instagram" data-share-type="volunteer" data-share-id="{{ $volunteer->id }}" data-share-url="{{ $profileShare['url'] }}" data-share-text="{{ $profileShare['text'] }}" onclick="doShareProfile('Instagram')" style="display:flex;align-items:center;gap:8px;background:#FDE8F5;color:#C13584;border:1.5px solid #F4B8E4;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-radius:3px;display:inline-block;"></span>Instagram</button>
      <button type="button" class="profile-share-btn" data-share-platform="facebook" data-share-type="volunteer" data-share-id="{{ $volunteer->id }}" data-share-url="{{ $profileShare['url'] }}" data-share-text="{{ $profileShare['text'] }}" onclick="doShareProfile('Facebook')" style="display:flex;align-items:center;gap:8px;background:#E8EDF9;color:#1877F2;border:1.5px solid #B5C8F4;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:#1877F2;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:900;">f</span>Facebook</button>
      <button type="button" class="profile-share-btn" data-share-platform="x" data-share-type="volunteer" data-share-id="{{ $volunteer->id }}" data-share-url="{{ $profileShare['url'] }}" data-share-text="{{ $profileShare['text'] }}" onclick="doShareProfile('X')" style="display:flex;align-items:center;gap:8px;background:#e8e8e8;color:#000;border:1.5px solid #ccc;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="width:14px;height:14px;background:#000;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:900;">𝕏</span>X</button>
      <button type="button" class="profile-share-btn" data-share-platform="whatsapp" data-share-type="volunteer" data-share-id="{{ $volunteer->id }}" data-share-url="{{ $profileShare['url'] }}" data-share-text="{{ $profileShare['text'] }}" onclick="doShareProfile('WhatsApp')" style="display:flex;align-items:center;gap:8px;background:#e7f9ef;color:#128C7E;border:1.5px solid #b2dfc9;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="font-size:14px;">💬</span>WhatsApp</button>
      <button type="button" class="profile-share-btn" data-share-platform="copy" data-share-type="volunteer" data-share-id="{{ $volunteer->id }}" data-share-url="{{ $profileShare['url'] }}" data-share-text="{{ $profileShare['text'] }}" onclick="doShareProfile('Copy')" style="display:flex;align-items:center;gap:8px;background:#f5f0ea;color:#555;border:1.5px solid #e0dbd2;border-radius:9px;padding:11px 14px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;"><span style="font-size:14px;">🔗</span>Copy link</button>
    </div>
  </div>
</div>

<!-- ── TOAST ── -->
<div class="toast" id="toast">
  <span class="toast-icon" id="toast-icon">✅</span>
  <span id="toast-msg"></span>
</div>

<script>
// ── Sharing counters (from server) ──
const shares = { li: {{ $liShares }}, ig: {{ $igShares }}, fb: {{ $fbShares }}, x: {{ $xShares }}, wa: {{ $waShares }} };
const canRecordShare = {{ auth()->check() ? 'true' : 'false' }};
const shareStoreUrl = @json(route('shares.store'));
let galleryPhotoPreviewOpener = null;
let galleryPhotoPreviewReturnFocus = null;

function getTotal() { return shares.li + shares.ig + shares.fb + (shares.x||0) + (shares.wa||0); }

function platformKey(platform) {
  const map = { LinkedIn:'li', Instagram:'ig', Facebook:'fb', X:'x', WhatsApp:'wa', li:'li', ig:'ig', fb:'fb', x:'x', wa:'wa', linkedin:'li', instagram:'ig', facebook:'fb', whatsapp:'wa', copy:'copy' };
  return map[platform] || platform;
}

function platformApiName(platform) {
  const map = { LinkedIn:'linkedin', Instagram:'instagram', Facebook:'facebook', X:'x', WhatsApp:'whatsapp', Copy:'copy', li:'linkedin', ig:'instagram', fb:'facebook', x:'x', wa:'whatsapp', linkedin:'linkedin', instagram:'instagram', facebook:'facebook', whatsapp:'whatsapp', copy:'copy' };
  return map[platform] || String(platform).toLowerCase();
}

function recordShare(el, platform) {
  if (!canRecordShare || !el) return Promise.resolve();
  const apiPlatform = platformApiName(platform || el.dataset.sharePlatform);
  const type = el.dataset.shareType;
  const id = Number(el.dataset.shareId);
  if (!apiPlatform || !type || !id) return Promise.resolve();
  const token = document.querySelector('meta[name="csrf-token"]')?.content;
  return fetch(shareStoreUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': token || '',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify({ platform: apiPlatform, shareable_type: type, shareable_id: id })
  }).catch(function(){});
}

// Keeps every "Posts Shared" counter across the page in sync with the volunteer's social shares
function updateShareUI() {
  const t = getTotal();
  const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
  set('counter-total', t);
  set('counter-li', shares.li);
  set('counter-ig', shares.ig);
  set('counter-fb', shares.fb);
  set('counter-x', shares.x || 0);
  set('counter-wa', shares.wa || 0);
  set('sb-li', shares.li);
  set('sb-ig', shares.ig);
  set('sb-fb', shares.fb);
  set('sb-total', t);
  set('total-shares-stat', t);
}

// Share ANOTHER volunteer's post to social media (increments the "Posts Shared" counters)
function shareOther(e, platform) {
  e.preventDefault();
  const trigger = e.currentTarget || e.target;
  const shareContext = getPostShareContext(trigger);
  const labels = { li:'LinkedIn', ig:'Instagram', fb:'Facebook', x:'X', wa:'WhatsApp' };
  const platformName = labels[platform] || 'social media';
  const key = platformKey(platform);

  recordShare(trigger, platform);
  if (shares[key] !== undefined) {
    shares[key]++;
    updateShareUI();
  }

  openPlatformShare(platformName, shareContext.text, shareContext.url, trigger && trigger.href);
}

function getPostShareContext(trigger) {
  const text = trigger && trigger.dataset ? (trigger.dataset.shareText || '') : '';
  const url = trigger && trigger.dataset ? (trigger.dataset.shareUrl || '') : '';
  if (text && url) {
    return { title: text.split('\n')[0] || text, desc: '', text, url };
  }

  const card = trigger && trigger.closest ? trigger.closest('.post-card') : null;
  const titleEl = card ? card.querySelector('.post-title') : null;
  const descEl = card ? card.querySelector('.post-desc') : null;
  const title = titleEl ? titleEl.textContent.trim() : 'Force4Good post';
  const desc = descEl ? descEl.textContent.replace(/\s+/g, ' ').trim() : '';
  const fallbackUrl = window.location.href.split('#')[0];
  return { title, desc, text: title + (desc ? ' — ' + desc : ''), url: fallbackUrl };
}

function buildPostShareUrl(platform, shareText, shareUrl) {
  if (window.Force4GoodShare) {
    return window.Force4GoodShare.platformUrl(platformApiName(platform), shareText, shareUrl);
  }

  return shareUrl;
}

function openPlatformShare(platform, shareText, shareUrl, fallbackHref) {
  if (window.Force4GoodShare) {
    window.Force4GoodShare.openShare(platformApiName(platform), shareText, shareUrl, fallbackHref);
    return;
  }

  window.open(fallbackHref || shareUrl, '_blank', 'noopener,noreferrer,width=700,height=600');
}

// Share YOUR OWN post (doesn't count toward ambassador score)
function shareOwn(e, platform) {
  e.preventDefault();
  const trigger = e.currentTarget || e.target;
  recordShare(trigger, platform);
  const shareContext = getPostShareContext(trigger);
  openPlatformShare(platform, shareContext.text, shareContext.url, trigger && trigger.href);
}

// Share your whole PROFILE — shows platform picker
function openGalleryPhotoShareModal(trigger) {
  const modal = document.getElementById('gallery-photo-share-modal');
  const buttons = document.querySelectorAll('.gallery-photo-share-btn');
  if (!modal || !buttons.length) return;

  const photoId = trigger.dataset.shareId || '';
  const shareUrl = trigger.dataset.shareUrl || window.location.href.split('#')[0];
  let photoUrls = [];
  try {
    photoUrls = JSON.parse(trigger.dataset.shareImages || '[]');
  } catch (error) {}
  if (!Array.isArray(photoUrls)) photoUrls = [];
  modal.dataset.shareUrl = shareUrl;
  modal.dataset.shareTitle = trigger.dataset.shareTitle || 'Force4Good photo post';
  modal._photoFiles = [];

  buttons.forEach((button) => {
    button.dataset.shareId = photoId;
    button.dataset.shareUrl = shareUrl;
    button.dataset.shareType = 'gallery_photo';
  });

  modal.style.display = 'flex';
  prepareGalleryPhotoFiles(modal, photoUrls);
}

function setGalleryPhotoPreview(trigger) {
  const modal = document.getElementById('gallery-photo-preview-modal');
  const image = document.getElementById('gallery-photo-preview-image');
  const shareButton = document.getElementById('gallery-preview-share-trigger');
  const counter = document.getElementById('gallery-photo-preview-counter');
  if (!modal || !image) return;

  image.src = trigger.dataset.photoUrl;
  image.alt = trigger.dataset.photoAlt || 'Volunteer gallery photo';
  if (shareButton) {
    shareButton.dataset.shareId = trigger.dataset.shareId || '';
    shareButton.dataset.shareUrl = trigger.dataset.photoUrl || '';
  }
  galleryPhotoPreviewOpener = trigger;

  const postPhotos = Array.from(trigger.closest('.profile-gallery-card')?.querySelectorAll('.gallery-photo-preview-trigger') || []);
  const photoIndex = postPhotos.indexOf(trigger);
  if (counter) counter.textContent = postPhotos.length > 1 ? (photoIndex + 1) + ' / ' + postPhotos.length : '';
  modal.querySelectorAll('.gallery-photo-preview-nav').forEach((button) => {
    button.hidden = postPhotos.length < 2;
  });
}

function openGalleryPhotoPreview(trigger) {
  const modal = document.getElementById('gallery-photo-preview-modal');
  if (!modal) return;

  galleryPhotoPreviewReturnFocus = trigger;
  setGalleryPhotoPreview(trigger);
  modal.style.display = 'flex';
  modal.querySelector('.gallery-photo-preview-close')?.focus();
}

function navigateGalleryPhotoPreview(direction) {
  const post = galleryPhotoPreviewOpener?.closest('.profile-gallery-card');
  const postPhotos = Array.from(post?.querySelectorAll('.gallery-photo-preview-trigger') || []);
  if (postPhotos.length < 2) return;

  const currentIndex = postPhotos.indexOf(galleryPhotoPreviewOpener);
  const nextIndex = (currentIndex + direction + postPhotos.length) % postPhotos.length;
  setGalleryPhotoPreview(postPhotos[nextIndex]);
}

function closeGalleryPhotoPreview() {
  const modal = document.getElementById('gallery-photo-preview-modal');
  if (modal) modal.style.display = 'none';
  galleryPhotoPreviewReturnFocus?.focus();
  galleryPhotoPreviewOpener = null;
  galleryPhotoPreviewReturnFocus = null;
}

function prepareGalleryPhotoFiles(modal, photoUrls) {
  const button = modal.querySelector('.gallery-photo-file-share-btn');
  const label = button && button.querySelector('.gallery-photo-file-share-label');
  if (!button || !label) return;

  button.disabled = true;
  label.textContent = 'Preparing photos...';
  modal._photoFiles = [];
  const requestKey = String(Date.now()) + Math.random();
  modal.dataset.photoShareRequest = requestKey;
  const fallbackLabel = 'Share post link';

  if (!photoUrls.length || !navigator.share || !navigator.canShare || typeof File === 'undefined') {
    button.disabled = false;
    label.textContent = fallbackLabel;
    return;
  }

  Promise.all(photoUrls.map((photoUrl, index) => fetch(photoUrl, { credentials: 'same-origin' })
    .then((response) => {
      if (!response.ok) throw new Error('Photo could not be loaded');
      return response.blob();
    })
    .then((blob) => {
      if (!blob.type.startsWith('image/')) throw new Error('Invalid photo type');

      const extension = blob.type.split('/')[1].split('+')[0].replace('jpeg', 'jpg');
      return new File([blob], 'force4good-photo-' + (index + 1) + '.' + extension, { type: blob.type });
    })))
    .then((files) => {
      if (modal.dataset.photoShareRequest !== requestKey) return;
      if (!navigator.canShare({ files })) {
        button.disabled = false;
        label.textContent = fallbackLabel;
        return;
      }

      modal._photoFiles = files;
      button.disabled = false;
      label.textContent = 'Share all ' + files.length + ' photos';
    })
    .catch(() => {
      if (modal.dataset.photoShareRequest !== requestKey) return;
      button.disabled = false;
      label.textContent = fallbackLabel;
    });
}

async function shareGalleryPhotoFile() {
  const modal = document.getElementById('gallery-photo-share-modal');
  const files = modal && modal._photoFiles;
  const shareUrl = modal?.dataset.shareUrl || window.location.href.split('#')[0];
  const shareTitle = modal?.dataset.shareTitle || 'Force4Good photo post';
  if (!navigator.share) {
    window.Force4GoodShare.shareLink('copy', shareUrl, 'Photo post link copied to clipboard.');
    closeGalleryPhotoShareModal();
    return;
  }

  try {
    if (files && files.length && navigator.canShare && navigator.canShare({ files })) {
      await navigator.share({ files, title: shareTitle, text: shareUrl });
    } else {
      await navigator.share({ title: shareTitle, text: shareUrl, url: shareUrl });
    }

    closeGalleryPhotoShareModal();
  } catch (error) {
    if (error.name !== 'AbortError') {
      showToast('⚠️', 'Could not share the photo post. Copy its link instead.');
    }
  }
}

function closeGalleryPhotoShareModal() {
  const modal = document.getElementById('gallery-photo-share-modal');
  if (modal) modal.style.display = 'none';
}

function doShareGalleryPhoto(platform) {
  const modal = document.getElementById('gallery-photo-share-modal');
  closeGalleryPhotoShareModal();
  const btn = modal?.querySelector('.gallery-photo-share-btn[data-share-platform="' + platformApiName(platform) + '"]');
  recordShare(btn, platform);
  const shareUrl = (modal && modal.dataset.shareUrl) || window.location.href.split('#')[0];
  const msgs = {
    LinkedIn: '💼 Photo post link copied. Choose an app to share the post.',
    Instagram: '📷 Photo post link copied. Choose an app to share the post.',
    Facebook: '👍 Photo post link copied. Choose an app to share the post.',
    X: '🐦 Photo post link copied. Choose an app to share the post.',
    WhatsApp: '💬 Photo post link copied. Choose an app to share the post.',
    Copy: '🔗 Photo post link copied to clipboard.'
  };

  window.Force4GoodShare.shareLink(platformApiName(platform), shareUrl, msgs[platform]);
}

function shareProfile() {
  document.getElementById('share-profile-modal').style.display='flex';
}
function closeShareProfileModal(){
  document.getElementById('share-profile-modal').style.display='none';
}
function doShareProfile(platform){
  closeShareProfileModal();
  const btn = document.querySelector('.profile-share-btn[data-share-platform="' + platformApiName(platform) + '"]');
  recordShare(btn, platform);
  const msgs = {
    LinkedIn: '💼 Opening LinkedIn with the Force4Good share text.',
    Instagram: '📷 Share text copied — paste it into your Instagram post or story.',
    Facebook: '👍 Opening Facebook with the Force4Good share text.',
    X: '🐦 Opening X with the Force4Good share text.',
    WhatsApp: '💬 Opening WhatsApp with the Force4Good share text.',
    Copy: '🔗 Share text and profile link copied to clipboard.'
  };

  const shareUrl = (btn && btn.dataset.shareUrl) || window.location.href.split('#')[0];
  const shareText = (btn && btn.dataset.shareText) || shareUrl;

  if (platform === 'Copy') {
    if (window.Force4GoodShare) {
      window.Force4GoodShare.copyText(shareText);
    } else if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(shareText).catch(function(){});
    }
    showToast('🔗', msgs.Copy);
    return;
  }

  openPlatformShare(platform, shareText, shareUrl);
  if (platform === 'Instagram') {
    showToast('📷', msgs.Instagram);
  }
}

function showToast(icon, msg) {
  const t = document.getElementById('toast');
  document.getElementById('toast-icon').textContent = icon;
  document.getElementById('toast-msg').textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3200);
}

function openEditProfile() {
  const overlay = document.getElementById('edit-profile-overlay');
  if (!overlay) return;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeEditProfile() {
  const overlay = document.getElementById('edit-profile-overlay');
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}
function closeEditOutside(e) {
  if (e.target === document.getElementById('edit-profile-overlay')) closeEditProfile();
}

function openEditActivity(btn) {
  const overlay = document.getElementById('edit-activity-overlay');
  const form = document.getElementById('edit-activity-form');
  if (!overlay || !form) return;
  const id = btn.getAttribute('data-activity-id');
  form.action = form.getAttribute('data-action-template').replace(/\/?$/, '/') + id;
  const cause = btn.getAttribute('data-cause') || '';
  document.getElementById('e-cause').value = cause;
  document.querySelectorAll('#edit-cause-grid .cause-opt').forEach(function (c) {
    c.classList.toggle('sel', (c.dataset.cause || c.textContent.trim()) === cause);
  });
  document.getElementById('e-hrs').value = btn.getAttribute('data-hours') || '';
  document.getElementById('e-date').value = btn.getAttribute('data-date') || '';
  document.getElementById('e-desc').value = btn.getAttribute('data-description') || '';
  document.getElementById('e-nfp-id').value = btn.getAttribute('data-nfp-id') || '';
  document.getElementById('e-nfp').value = '';
  document.getElementById('e-nfp-website').value = '';
  const tagged = (btn.getAttribute('data-tagged') || '').split(',').filter(Boolean);
  const tagsSelect = document.getElementById('e-tags-select');
  if (tagsSelect) {
    Array.from(tagsSelect.options).forEach(function (opt) {
      opt.selected = tagged.includes(opt.value);
    });
  }
  const photoInput = document.getElementById('edit-photo');
  if (photoInput) photoInput.value = '';
  const preview = document.getElementById('edit-photo-preview');
  if (preview) { preview.src = ''; preview.style.display = 'none'; }
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeEditActivity() {
  const overlay = document.getElementById('edit-activity-overlay');
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}
function closeEditActivityOutside(e) {
  if (e.target === document.getElementById('edit-activity-overlay')) closeEditActivity();
}
document.querySelectorAll('.js-edit-activity').forEach(function (btn) {
  btn.addEventListener('click', function () { openEditActivity(btn); });
});

// ── Tabs ──
function switchMediaTab(btn, tab) {
  document.querySelectorAll('.media-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  ['certs', 'doc', 'gallery'].forEach(function (key) {
    const panel = document.getElementById('media-tab-' + key);
    if (panel) panel.style.display = key === tab ? 'block' : 'none';
  });
}
function switchTab(btn, tab) {
  document.querySelectorAll('.feed-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const my = document.getElementById('tab-my');
  const shared = document.getElementById('tab-shared');
  if (my) my.style.display = tab === 'my' ? 'block' : 'none';
  if (shared) shared.style.display = tab === 'shared' ? 'block' : 'none';
}

// Jump to the "Posts I've shared" tab — used by the "Posts shared" stat
function goToSharedPosts() {
  const tabs = document.querySelectorAll('.feed-tab');
  const sharedBtn = Array.from(tabs).find(b => /shared/i.test(b.textContent));
  if (sharedBtn) switchTab(sharedBtn, 'shared');
  const feed = document.querySelector('.feed-header');
  if (feed) feed.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ── Like ──
function toggleLike(btn) {
  const liked = btn.classList.toggle('liked');
  const parts = btn.textContent.split('·');
  const count = parseInt(parts[1]) + (liked ? 1 : -1);
  btn.textContent = (liked ? '❤️' : '🤍') + ' Inspired · ' + count;
}

function resetPostModal() {
  const form = document.getElementById('activity-form');
  if (form) form.reset();
  const cause = document.getElementById('m-cause');
  if (cause) cause.value = '';
  const date = document.getElementById('m-date');
  if (date) date.value = new Date().toISOString().split('T')[0];
  const preview = document.getElementById('modal-photo-preview');
  if (preview) preview.style.display = 'none';
  const drop = document.getElementById('photo-drop');
  if (drop) {
    drop.classList.remove('has-photo');
    const icon = drop.querySelector('.photo-drop-icon');
    const label = drop.querySelector('.photo-drop-label');
    const sub = drop.querySelector('.photo-drop-sub');
    if (icon) icon.textContent = '📸';
    if (label) label.textContent = 'Upload a photo of your activity';
    if (sub) sub.textContent = 'JPG or PNG · Max 10MB · Click or drag and drop';
  }
  document.querySelectorAll('.cause-opt').forEach(c => c.classList.remove('sel'));
}
function openModal() {
  const overlay = document.getElementById('modal-overlay');
  if (!overlay) return;
  resetPostModal();
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal() {
  const overlay = document.getElementById('modal-overlay');
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}
function closeModalOutside(e) {
  if (e.target === document.getElementById('modal-overlay')) closeModal();
}

// ── Donation modal ──
function openDonationModal() {
  const overlay = document.getElementById('donation-overlay');
  if (!overlay) return;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
  const d = document.getElementById('d-date');
  if (d && !d.value) d.value = new Date().toISOString().split('T')[0];
  if (d) d.max = new Date().toISOString().split('T')[0];
}
function closeDonationModal() {
  const overlay = document.getElementById('donation-overlay');
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}
function closeDonationOutside(e) {
  if (e.target === document.getElementById('donation-overlay')) closeDonationModal();
}

function handleModalPhoto(input) {
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    const prev = document.getElementById('modal-photo-preview');
    if (prev) {
      prev.src = e.target.result;
      prev.style.display = 'block';
    }
    const drop = document.getElementById('photo-drop');
    if (!drop) return;
    drop.classList.add('has-photo');
    drop.querySelector('.photo-drop-icon').textContent = '✅';
    drop.querySelector('.photo-drop-label').textContent = file.name;
    drop.querySelector('.photo-drop-sub').textContent = 'Click to change photo';
  };
  reader.readAsDataURL(file);
}

function openGalleryModal() {
  const overlay = document.getElementById('gallery-overlay');
  if (!overlay) return;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
  updateGalleryTagControls();
  renderGalleryTagResults();
}
function closeGalleryModal() {
  const overlay = document.getElementById('gallery-overlay');
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}
function closeGalleryOutside(e) {
  if (e.target === document.getElementById('gallery-overlay')) closeGalleryModal();
}

function openDocumentUploadModal() {
  const overlay = document.getElementById('document-upload-overlay');
  if (!overlay) return;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeDocumentUploadModal() {
  const overlay = document.getElementById('document-upload-overlay');
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}
function closeDocumentUploadOutside(e) {
  if (e.target === document.getElementById('document-upload-overlay')) closeDocumentUploadModal();
}
function handleDocumentFile(input) {
  const file = input.files && input.files[0];
  if (!file) return;
  const drop = document.getElementById('document-drop');
  const preview = document.getElementById('document-preview');
  if (drop) {
    drop.classList.add('has-photo');
    drop.querySelector('.photo-drop-icon').textContent = '✅';
    drop.querySelector('.photo-drop-label').textContent = file.name;
    drop.querySelector('.photo-drop-sub').textContent = 'Click to change document';
  }
  if (preview && file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = function (event) {
      preview.src = event.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  } else if (preview) {
    preview.src = '';
    preview.style.display = 'none';
  }
}
const documentDrop = document.getElementById('document-drop');
if (documentDrop) {
  ['dragenter', 'dragover'].forEach(function (eventName) {
    documentDrop.addEventListener(eventName, function (event) {
      event.preventDefault();
      documentDrop.classList.add('has-photo');
    });
  });
  documentDrop.addEventListener('dragleave', function () { documentDrop.classList.remove('has-photo'); });
  documentDrop.addEventListener('drop', function (event) {
    event.preventDefault();
    const input = document.getElementById('volunteer-document');
    if (!input || !event.dataTransfer.files.length) return;
    input.files = event.dataTransfer.files;
    handleDocumentFile(input);
  });
}

function handleGalleryPhotos(input) {
  const preview = document.getElementById('gallery-preview');
  if (!preview) return;
  preview.innerHTML = '';

  const uploadError = document.getElementById('gallery-upload-error');
  const files = Array.from(input.files || []);
  if (files.length > 10) {
    input.value = '';
    handleGalleryPhotos(input);
    if (uploadError) {
      uploadError.textContent = 'A photo post can contain up to 10 photos.';
      uploadError.hidden = false;
    }
    return;
  }
  if (uploadError) {
    uploadError.textContent = '';
    uploadError.hidden = true;
  }

  files.forEach(file => {
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.createElement('img');
      img.src = e.target.result;
      img.alt = file.name;
      img.style.width = '120px';
      img.style.height = '120px';
      img.style.objectFit = 'cover';
      img.style.background = '#f8fafc';
      img.style.borderRadius = '10px';
      img.style.border = '1px solid #e2e8f0';
      img.style.display = 'block';
      preview.appendChild(img);
    };
    reader.readAsDataURL(file);
  });

  const drop = document.getElementById('gallery-drop');
  if (drop) {
    drop.querySelector('.photo-drop-icon').textContent = files.length ? '✅' : '📸';
    drop.querySelector('.photo-drop-label').textContent = files.length ? (files.length + ' file' + (files.length > 1 ? 's' : '') + ' selected') : 'Select multiple volunteer photos';
    drop.querySelector('.photo-drop-sub').textContent = files.length ? 'Click to change selection' : 'JPG or PNG · Max 10MB each · Click or drag and drop';
  }
}

const galleryTagData = @json($taggableVolunteers->map(fn ($volunteer) => ['id' => (int) $volunteer->id, 'name' => $volunteer->name, 'email' => $volunteer->user?->email ?? '']));
const gallerySelectedIds = new Set();

function renderGalleryTagResults() {
  const input = document.getElementById('gallery-tag-search');
  const results = document.getElementById('gallery-tag-results');
  if (!input || !results) return;

  const query = input.value.trim().toLowerCase();
  const matches = galleryTagData.filter(item => {
    const haystack = `${item.name} ${item.email}`.toLowerCase();
    return haystack.includes(query) && !gallerySelectedIds.has(item.id);
  });

  if (!matches.length) {
    results.style.display = 'block';
    results.textContent = galleryTagData.length
      ? 'All volunteers have been tagged.'
      : 'No volunteers available.';
    return;
  }

  results.style.display = 'block';
  results.replaceChildren();

  matches.forEach(item => {
    const option = document.createElement('button');
    option.type = 'button';
    option.className = 'gallery-tag-option';
    option.style.cssText = 'width:100%;padding:10px 12px;border:0;border-bottom:1px solid #eef2f7;background:#fff;text-align:left;cursor:pointer;display:flex;justify-content:space-between;gap:8px;align-items:center;';

    const details = document.createElement('span');
    const name = document.createElement('span');
    name.style.cssText = 'display:block;font-weight:600;color:#111827;';
    name.textContent = item.name;
    const email = document.createElement('span');
    email.style.cssText = 'display:block;font-size:12px;color:#6b7280;';
    email.textContent = item.email || 'No email available';
    details.append(name, email);

    const selectLabel = document.createElement('span');
    selectLabel.style.cssText = 'font-size:11px;background:#eef6ff;color:#0f766e;border-radius:999px;padding:4px 8px;';
    selectLabel.textContent = 'Select';
    option.append(details, selectLabel);
    option.addEventListener('click', () => addGalleryTag(item.id, item.name, item.email));
    results.appendChild(option);
  });
}

function updateGalleryTagControls() {
  const count = gallerySelectedIds.size;
  const countLabel = document.getElementById('gallery-tag-count');
  const tagAllButton = document.querySelector('button[onclick="tagAllGalleryVolunteers()"]');
  const untagAllButton = document.getElementById('gallery-untag-all');

  if (countLabel) countLabel.textContent = count + ' tagged';
  if (tagAllButton) tagAllButton.disabled = count === galleryTagData.length;
  if (untagAllButton) {
    untagAllButton.disabled = count === 0;
    untagAllButton.style.display = count > 0 ? 'inline-flex' : 'none';
  }
}

function addGalleryTag(id, name, email, refreshResults = true) {
  const numericId = Number(id);
  if (!numericId || gallerySelectedIds.has(numericId)) return;

  gallerySelectedIds.add(numericId);

  const selected = document.getElementById('gallery-tag-selected');
  const hidden = document.createElement('input');
  hidden.type = 'hidden';
  hidden.name = 'tagged_volunteer_ids[]';
  hidden.value = numericId;
  selected.appendChild(hidden);

  const chip = document.createElement('div');
  chip.style.display = 'inline-flex';
  chip.style.alignItems = 'center';
  chip.style.gap = '6px';
  chip.style.background = '#eef6ff';
  chip.style.border = '1px solid #cfe5ff';
  chip.style.color = '#0f172a';
  chip.style.borderRadius = '999px';
  chip.style.padding = '6px 10px';
  chip.style.fontSize = '12px';
  const label = document.createElement('span');
  label.textContent = name;
  chip.appendChild(label);

  const removeButton = document.createElement('button');
  removeButton.type = 'button';
  removeButton.setAttribute('aria-label', `Remove ${name}`);
  removeButton.textContent = '×';
  removeButton.style.border = 'none';
  removeButton.style.background = 'none';
  removeButton.style.color = '#475569';
  removeButton.style.cursor = 'pointer';
  removeButton.style.fontWeight = '700';
  chip.appendChild(removeButton);

  removeButton.addEventListener('click', () => {
    gallerySelectedIds.delete(numericId);
    chip.remove();
    selected.querySelectorAll('input[name="tagged_volunteer_ids[]"]').forEach(input => {
      if (Number(input.value) === numericId) input.remove();
    });
    updateGalleryTagControls();
    renderGalleryTagResults();
  });
  selected.appendChild(chip);
  updateGalleryTagControls();

  if (refreshResults) {
    document.getElementById('gallery-tag-search').value = '';
    renderGalleryTagResults();
  }
}

function tagAllGalleryVolunteers() {
  galleryTagData.forEach(item => addGalleryTag(item.id, item.name, item.email, false));
  document.getElementById('gallery-tag-search').value = '';
  updateGalleryTagControls();
  renderGalleryTagResults();
}

function untagAllGalleryVolunteers() {
  gallerySelectedIds.clear();
  document.getElementById('gallery-tag-selected').replaceChildren();
  document.getElementById('gallery-tag-search').value = '';
  updateGalleryTagControls();
  renderGalleryTagResults();
}

const gallerySearchInput = document.getElementById('gallery-tag-search');
if (gallerySearchInput) {
  gallerySearchInput.addEventListener('input', renderGalleryTagResults);
  document.addEventListener('click', event => {
    const results = document.getElementById('gallery-tag-results');
    const tagSection = results?.closest('.m-group');
    const openedGalleryModal = event.target.closest('[onclick="openGalleryModal()"]');
    if (results && !tagSection?.contains(event.target) && !openedGalleryModal) {
      results.style.display = 'none';
    }
  });
}

const pd = document.getElementById('photo-drop');
if (pd) {
  pd.addEventListener('dragover', e => { e.preventDefault(); pd.style.borderColor = 'var(--org)'; });
  pd.addEventListener('dragleave', () => pd.style.borderColor = '');
  pd.addEventListener('drop', e => {
    e.preventDefault(); pd.style.borderColor = '';
    const file = e.dataTransfer.files[0];
    if (file) {
      const dt = new DataTransfer();
      dt.items.add(file);
      document.getElementById('modal-photo').files = dt.files;
      handleModalPhoto(document.getElementById('modal-photo'));
    }
  });
}

function selCause(el) {
  const grid = el.closest('.cause-select-grid');
  (grid ? grid.querySelectorAll('.cause-opt') : document.querySelectorAll('.cause-opt')).forEach(c => c.classList.remove('sel'));
  el.classList.add('sel');
  const hidden = document.getElementById('m-cause');
  if (hidden) hidden.value = el.dataset.cause || el.textContent.trim();
}
function selEditCause(el) {
  const grid = el.closest('.cause-select-grid');
  (grid ? grid.querySelectorAll('.cause-opt') : document.querySelectorAll('#edit-cause-grid .cause-opt')).forEach(c => c.classList.remove('sel'));
  el.classList.add('sel');
  const hidden = document.getElementById('e-cause');
  if (hidden) hidden.value = el.dataset.cause || el.textContent.trim();
}
function handleEditPhoto(input) {
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    const prev = document.getElementById('edit-photo-preview');
    if (prev) {
      prev.src = e.target.result;
      prev.style.display = 'block';
    }
  };
  reader.readAsDataURL(file);
}

document.querySelectorAll('.gallery-photo-preview-trigger').forEach(function (button) {
  button.addEventListener('click', function () {
    openGalleryPhotoPreview(button);
  });
});

document.addEventListener('keydown', function (event) {
  const modal = document.getElementById('gallery-photo-preview-modal');
  if (!modal || modal.style.display !== 'flex') return;

  if (event.key === 'Escape') {
    closeGalleryPhotoPreview();
  } else if (event.key === 'ArrowLeft') {
    event.preventDefault();
    navigateGalleryPhotoPreview(-1);
  } else if (event.key === 'ArrowRight') {
    event.preventDefault();
    navigateGalleryPhotoPreview(1);
  }
});

document.querySelectorAll('.gallery-share-trigger').forEach(function (button) {
  button.addEventListener('click', function (event) {
    event.preventDefault();
    event.stopPropagation();
    openGalleryPhotoShareModal(button);
  });
});

document.getElementById('edit-activity-form')?.addEventListener('submit', function (e) {
  const cause = document.getElementById('e-cause');
  if (!cause || !cause.value.trim()) {
    e.preventDefault();
    showToast('⚠️', 'Please select a cause');
  }
});

document.getElementById('activity-form')?.addEventListener('submit', function (e) {
  const cause = document.getElementById('m-cause');
  if (!cause || !cause.value.trim()) {
    e.preventDefault();
    showToast('⚠️', 'Please select a cause');
  }
});
</script>





<script>
var f4gOpen=false;
function f4gToggle(){
  f4gOpen=!f4gOpen;
  var m=document.getElementById('f4g-dropmenu');
  var h=document.getElementById('f4g-ham');
  if(m){m.classList.toggle('open',f4gOpen);}
  if(h){
    document.getElementById('hb1').style.transform=f4gOpen?'translateY(7px) rotate(45deg)':'';
    document.getElementById('hb2').style.opacity=f4gOpen?'0':'1';
    document.getElementById('hb3').style.transform=f4gOpen?'translateY(-7px) rotate(-45deg)':'';
  }
}
function f4gClose(){
  f4gOpen=false;
  var m=document.getElementById('f4g-dropmenu');
  if(m)m.classList.remove('open');
  var h=document.getElementById('f4g-ham');
  if(h){
    document.getElementById('hb1').style.transform='';
    document.getElementById('hb2').style.opacity='1';
    document.getElementById('hb3').style.transform='';
  }
}
</script>

<script>
/* Verified NFP list (verified against public records). New entries route to review. */
const VERIFIED_NFPS = [
  "Teach For India","Pratham","CRY (Child Rights and You)","Goonj",
  "SNEHA (Society for Nutrition, Education and Health Action)","Akshaya Patra Foundation",
  "Smile Foundation","Magic Bus India Foundation","Nanhi Kali","HelpAge India","CARE India",
  "Salaam Baalak Trust","SaveLIFE Foundation","GiveIndia","Educate Girls","Doctors For You","Apnalaya"
];

function attachAutocomplete(input, list) {
  if (!input || input.dataset.acAttached) return;
  input.dataset.acAttached = "1";
  input.setAttribute("autocomplete","off");
  const wrap = document.createElement("div");
  wrap.className = "ac-wrap";
  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);
  const dd = document.createElement("div");
  dd.className = "ac-dropdown";
  wrap.appendChild(dd);
  const note = document.createElement("div");
  note.className = "ac-pending-note";
  wrap.appendChild(note);

  function render() {
    const q = input.value.trim().toLowerCase();
    dd.innerHTML = "";
    if (!q) { dd.classList.remove("open"); return; }
    const L = window.f4gLocalize ? list.map(window.f4gLocalize) : list;
    const matches = L.filter(x => x.toLowerCase().includes(q)).slice(0, 6);
    matches.forEach(m => {
      const item = document.createElement("div");
      item.className = "ac-item";
      item.innerHTML = '<span class="ac-check">✓</span><span class="ac-name">' + m + '</span><span class="ac-verified">Verified</span>';
      item.addEventListener("mousedown", function(e){
        e.preventDefault();
        input.value = m; input.dataset.verified = "true";
        const select = input.id === "d-nfp" ? document.getElementById("d-nfp-id") : document.getElementById("m-nfp-id");
        if (select) select.value = "";
        note.classList.remove("show"); dd.classList.remove("open");
      });
      dd.appendChild(item);
    });
    const exact = list.some(x => x.toLowerCase() === q);
    if (!exact) {
      const add = document.createElement("div");
      add.className = "ac-add";
      add.innerHTML = 'Can\'t find "' + input.value + '"? <strong>Request to add it →</strong>';
      add.addEventListener("mousedown", function(e){
        e.preventDefault();
        input.dataset.verified = "pending";
        note.innerHTML = '⏳ "' + input.value + '" will be sent to the Force4Good team to verify before it\'s added — this prevents duplicates.';
        note.classList.add("show"); dd.classList.remove("open");
      });
      dd.appendChild(add);
    }
    dd.classList.add("open");
  }
  input.addEventListener("input", function(){ note.classList.remove("show"); render(); });
  input.addEventListener("focus", render);
  document.addEventListener("click", function(e){ if (!wrap.contains(e.target)) dd.classList.remove("open"); });
}

document.addEventListener("DOMContentLoaded", function(){
  const nfpNames = @json($nfps->pluck('name')->values());
  const list = nfpNames.length ? nfpNames : VERIFIED_NFPS;
  attachAutocomplete(document.getElementById("m-nfp"), list);
  attachAutocomplete(document.getElementById("d-nfp"), list);
});
</script>
@push('page_js')
<script>
(() => {
  const positionGalleryTagPanel = details => {
    const panel = details.querySelector('.profile-gallery-tag-list');
    if (!panel) return;

    panel.style.marginLeft = '0px';
    const bounds = panel.getBoundingClientRect();
    const viewportRight = document.documentElement.clientWidth - 16;
    const offset = Math.max(16 - bounds.left, Math.min(0, viewportRight - bounds.right));
    panel.style.marginLeft = `${offset}px`;
  };

  document.querySelectorAll('.profile-gallery-card-tags').forEach(details => {
    details.addEventListener('toggle', () => {
      if (details.open) {
        requestAnimationFrame(() => positionGalleryTagPanel(details));
      }
    });
  });

  window.addEventListener('resize', () => {
    document.querySelectorAll('.profile-gallery-card-tags[open]').forEach(positionGalleryTagPanel);
  });
})();
</script>
@endpush
@endsection
