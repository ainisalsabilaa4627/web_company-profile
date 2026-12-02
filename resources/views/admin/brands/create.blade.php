@extends('layouts.admin')

@section('title', 'Tambah Brand')

@section('page-heading', 'Tambah Brand')

@section('content')

<div class="admin-page-heading">

    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>

        <h1>Tambah Brand</h1>

        <p>Tambahkan brand kuliner baru ke dalam sistem MKI.</p>
    </div>

</div>

@include('admin.brands.form', [
    'action' => route('admin.brands.store'),
    'method' => 'POST',
    'brand' => null,
    'buttonText' => 'Simpan Brand'
])

@endsection