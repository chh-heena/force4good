@extends('admin.layouts.app')
@section('title', 'Add Enquiry')
@section('content')<div class="page-title">Add corporate enquiry</div><div class="page-sub">Record an enquiry received outside the website.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.enquiries.store') }}">@csrf @include('admin.enquiries._form', ['enquiry' => null])</form></section>@endsection
