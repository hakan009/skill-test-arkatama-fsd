@extends('layouts.app')

@section('title', 'Detail Pemilik')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3>{{ $pemilik->nama }}</h3>
                        <hr>
                        <p><strong>Alamat:</strong><br>{{ $pemilik->alamat }}</p>
                        <p><strong>No. Telepon:</strong><br>{{ $pemilik->no_telepon }}</p>
                        <hr>
                        <h4>Daftar Hewan</h4>
                        @if ($pemilik->hewans->count() > 0)
                            <ul>
                                @foreach ($pemilik->hewans as $hewan)
                                    <li>{{ $hewan->nama }} ({{ $hewan->spesies }})</li>
                                @endforeach
                            </ul>
                        @else
                            <p>Belum ada data hewan untuk pemilik ini.</p>
                        @endif
                        <a href="{{ route('pemilik.index') }}" class="btn btn-md btn-secondary mt-3">KEMBALI</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
