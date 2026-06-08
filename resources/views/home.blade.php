@extends('layouts.app')
@push('head')
<link rel="preload" as="image" href="{{ asset('images/header1.webp') }}" type="image/webp">
@endpush
@section('content')
    @include('partials.home.hero')
    @include('partials.home.about')
    @include('partials.home.services')
    @include('partials.home.projects')
    @include('partials.home.gallery-preview')
    @include('partials.home.clients')
    @include('partials.home.contact')
@endsection
