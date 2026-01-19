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
                                <label class="font-weight-bold">Pemilik</label>
                                <select class="form-select @error('pemilik_id') is-invalid @enderror" name="pemilik_id">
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

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Data Hewan</label>
                                <input type="text" class="form-control @error('hewan_data') is-invalid @enderror"
                                    name="hewan_data" value="{{ old('hewan_data', $hewan_data) }}" placeholder="Format: NAMA JENIS USIA(..Th) BERAT(..kg)">
                                @error('hewan_data')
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
