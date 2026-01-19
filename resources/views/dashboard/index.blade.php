@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Jumlah Pemilik</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $jumlah_pemilik }}</h5>
                    <p class="card-text">Total pemilik yang terdaftar.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Jumlah Hewan</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $jumlah_hewan }}</h5>
                    <p class="card-text">Total hewan yang terdaftar.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <h2>Selamat Datang di Aplikasi Klinik Hewan</h2>
        <p>Gunakan menu navigasi di atas untuk mengelola data pemilik dan hewan.</p>
    </div>
@endsection
