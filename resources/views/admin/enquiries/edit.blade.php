@extends('admin.layouts.app')
@section('title', 'Edit Enquiry')
@section('content')<div class="page-title">Edit corporate enquiry</div><div class="page-sub">Update the contact details or follow-up status.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}">@csrf @method('PUT') @include('admin.enquiries._form')</form></section>@endsection
