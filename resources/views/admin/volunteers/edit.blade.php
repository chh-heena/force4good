@extends('admin.layouts.app')
@section('title', 'Edit Volunteer')
@section('content')
    <div class="page-title">Edit volunteer</div>
    <div class="page-sub">Update the volunteer profile or login account.</div>
    <section class="section-card admin-form">
        <form method="POST" action="{{ route('admin.volunteers.update', $volunteer) }}">@csrf @method('PUT')
            @include('admin.volunteers._form')
        </form>
    </section>
@endsection