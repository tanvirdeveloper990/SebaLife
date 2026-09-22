@extends('site.layout')

@section('title', 'About Us – '.$site->company_name)

@section('content')
@include('site.partials.about', ['breadcrumb' => true])
@endsection
