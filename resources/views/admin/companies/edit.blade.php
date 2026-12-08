@extends('admin.layouts.app')
@section('title', 'Edit Company')
@section('content')<div class="page-title">Edit company</div><div class="page-sub">Update the company profile or login account.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.companies.update', $company) }}">@csrf @method('PUT') @include('admin.companies._form')</form></section>@endsection
