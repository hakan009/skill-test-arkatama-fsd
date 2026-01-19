@extends('layouts.app')

@section('title', 'Detail Hewan')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3>{{ $hewan->nama }}</h3>
                        <hr>
                        <p><strong>Spesies:</strong> {{ $hewan->spesies }}</p>
                        <p><strong>Ras:</strong> {{ $hewan->ras }}</p>
                        <p><strong>Umur:</strong> {{ $hewan->umur }} tahun</p>
                        <p><strong>Pemilik:</strong> {{ $hewan->pemilik->nama }}</p>
                        <a href="{{ route('hewan.index') }}" class="btn btn-md btn-secondary mt-3">KEMBALI</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
