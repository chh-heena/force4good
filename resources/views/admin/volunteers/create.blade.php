@extends('admin.layouts.app')
@section('title', 'Add Volunteer')
@section('content')<div class="page-title">Add volunteer</div><div class="page-sub">Create a volunteer profile and login account.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.volunteers.store') }}">@csrf @include('admin.volunteers._form', ['volunteer' => null])</form></section>@endsection
