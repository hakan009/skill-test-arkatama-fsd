@extends('layouts.app')

@section('title', 'Data Hewan')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div>
                    <h3 class="text-center my-4">Data Hewan</h3>
                    <hr>
                </div>
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <a href="{{ route('hewan.create') }}" class="btn btn-md btn-success mb-3">TAMBAH HEWAN</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">NAMA</th>
                                    <th scope="col">KODE HEWAN</th>
                                    <th scope="col">SPESIES</th>
                                    <th scope="col">RAS</th>
                                    <th scope="col">TANGGAL LAHIR</th>
                                    <th scope="col">BERAT (KG)</th>
                                    <th scope="col">PEMILIK</th>
                                    <th scope="col" style="width: 20%">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($hewans as $hewan)
                                    <tr>
                                        <td>{{ $hewan->nama }}</td>
                                        <td>{{ $hewan->kode_hewan }}</td>
                                        <td>{{ $hewan->spesies }}</td>
                                        <td>{{ $hewan->ras }}</td>
                                        <td>{{ \Carbon\Carbon::parse($hewan->tanggal_lahir)->format('d-m-Y') }}</td>
                                        <td>{{ $hewan->berat }}</td>
                                        <td>{{ $hewan->pemilik->nama }}</td>
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                action="{{ route('hewan.destroy', $hewan->id) }}" method="POST">
                                                <a href="{{ route('hewan.show', $hewan->id) }}"
                                                    class="btn btn-sm btn-dark">SHOW</a>
                                                <a href="{{ route('hewan.edit', $hewan->id) }}"
                                                    class="btn btn-sm btn-primary">EDIT</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <div class="alert alert-danger">
                                        Data Hewan belum Tersedia.
                                    </div>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $hewans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
