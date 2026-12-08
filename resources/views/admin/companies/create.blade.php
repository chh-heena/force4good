@extends('admin.layouts.app')
@section('title', 'Add Company')
@section('content')<div class="page-title">Add company</div><div class="page-sub">Create a company profile and login account.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.companies.store') }}">@csrf @include('admin.companies._form', ['company' => null])</form></section>@endsection
