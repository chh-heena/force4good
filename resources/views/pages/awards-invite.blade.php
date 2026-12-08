@extends('layouts.app')

@section('title', 'Your Force4Good certificate')

@section('content')
  <div style="max-width:720px;margin:40px auto;padding:0 24px 64px;">
    @if (session('status'))
      <div style="background:#E6F6F4;color:#0a5f56;text-align:center;padding:10px 16px;font-size:13px;font-weight:600;border-radius:8px;margin-bottom:16px;">{{ session('status') }}</div>
    @endif
    <p style="font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#F7941D;">Awards &amp; Recognition</p>
    <h1 style="font-family:'DM Serif Display',serif;font-size:36px;color:#1a3568;margin:8px 0 12px;">{{ $volunteer->name }}</h1>
    <p style="color:#5a6b72;line-height:1.6;">Your Force4Good certificate for The Hans Foundation Hackathon. Choose whether to join the Force4Good community.</p>
    @foreach ($volunteer->activities as $activity)
      @if ($activity->certificateUrl())
        <img src="{{ $activity->certificateUrl() }}" alt="Force4Good certificate" style="width:100%;border-radius:16px;margin:20px 0;border:1px solid #ede8e1;">
        <p style="font-weight:600;color:#1a3568;">{{ $activity->recognisedHoursLabel() }}</p>
      @endif
    @endforeach
    @if ($volunteer->isPendingCommunityJoin())
      <div style="display:flex;gap:12px;margin-top:24px;">
        <form method="POST" action="{{ $acceptUrl }}">
          @csrf
          <button type="submit" style="background:#10b981;color:#fff;border:0;border-radius:8px;padding:12px 18px;font-weight:700;cursor:pointer;">Accept invite</button>
        </form>
        <form method="POST" action="{{ $declineUrl }}">
          @csrf
          <button type="submit" style="background:#ef4444;color:#fff;border:0;border-radius:8px;padding:12px 18px;font-weight:700;cursor:pointer;">Decline invite</button>
        </form>
      </div>
    @else
      <p style="margin-top:24px;font-weight:700;">Status: {{ ucfirst($volunteer->communityJoinStatus()) }}</p>
    @endif
  </div>
@endsection
