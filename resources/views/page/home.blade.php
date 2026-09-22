@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 text-center py-5">
        <h2>Selamat Datang</h2>
        <p class="text-muted">
            Website profile mahasiswa Universitas Pamulang
        </p>
        <a href="{{ url('/profile') }}" class="btn btn-success">
            Lihat Profile
        </a>
    </div>
</div>
@endsection