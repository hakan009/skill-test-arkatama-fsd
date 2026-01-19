@extends('layouts.app')

@section('title', 'Edit Hewan')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('hewan.update', $hewan->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Nama</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    name="nama" value="{{ old('nama', $hewan->nama) }}" placeholder="Masukkan Nama Hewan">
                                @error('nama')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Spesies</label>
                                <input type="text" class="form-control @error('spesies') is-invalid @enderror"
                                    name="spesies" value="{{ old('spesies', $hewan->spesies) }}" placeholder="Masukkan Spesies Hewan">
                                @error('spesies')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Ras</label>
                                <input type="text" class="form-control @error('ras') is-invalid @enderror"
                                    name="ras" value="{{ old('ras', $hewan->ras) }}" placeholder="Masukkan Ras Hewan">
                                @error('ras')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Umur</label>
                                <input type="number" class="form-control @error('umur') is-invalid @enderror"
                                    name="umur" value="{{ old('umur', $hewan->umur) }}" placeholder="Masukkan Umur Hewan">
                                @error('umur')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Pemilik</label>
                                <select class="form-control @error('pemilik_id') is-invalid @enderror" name="pemilik_id">
                                    <option value="">Pilih Pemilik</option>
                                    @foreach ($pemiliks as $pemilik)
                                        <option value="{{ $pemilik->id }}"
                                            {{ old('pemilik_id', $hewan->pemilik_id) == $pemilik->id ? 'selected' : '' }}>
                                            {{ $pemilik->nama }}</option>
                                    @endforeach
                                </select>
                                @error('pemilik_id')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-md btn-primary me-3">UPDATE</button>
                            <a href="{{ route('hewan.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
