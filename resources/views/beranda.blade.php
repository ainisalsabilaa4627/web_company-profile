@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @include('beranda.hero')

    <section class="container py-5">
        @include('beranda.tantangan')
        @include('beranda.solusi')
    </section>

    @include('beranda.mengapa-mki')
@endsection
