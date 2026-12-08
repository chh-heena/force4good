@extends('admin.layouts.app')
@section('title', 'Add NFP')
@section('content')<div class="page-title">Add NFP</div><div class="page-sub">Create a not-for-profit profile and login account.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.nfps.store') }}">@csrf @include('admin.nfps._form', ['nfp' => null])</form></section>@endsection
