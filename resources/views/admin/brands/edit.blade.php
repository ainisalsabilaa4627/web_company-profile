@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('page-heading', 'Edit Brand')

@section('content')

<div class="admin-page-heading">

    <div>
        <p class="admin-eyebrow">MANAJEMEN DATA</p>

        <h1>Edit Brand</h1>

        <p>Perbarui informasi brand kuliner yang sudah terdaftar.</p>
    </div>

</div>

@include('admin.brands.form', [
    'action' => route('admin.brands.update', $brand->id),
    'method' => 'PUT',
    'brand' => $brand,
    'buttonText' => 'Simpan Perubahan'
])

@endsection