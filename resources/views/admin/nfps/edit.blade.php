@extends('admin.layouts.app')
@section('title', 'Edit NFP')
@section('content')<div class="page-title">Edit NFP</div><div class="page-sub">Update the NFP profile or login account.</div><section class="section-card admin-form"><form method="POST" action="{{ route('admin.nfps.update', $nfp) }}">@csrf @method('PUT') @include('admin.nfps._form')</form></section>@endsection
