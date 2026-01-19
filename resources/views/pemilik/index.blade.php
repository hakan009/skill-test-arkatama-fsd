@extends('layouts.app')

@section('title', 'Data Pemilik')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div>
                    <h3 class="text-center my-4">Data Pemilik</h3>
                    <hr>
                </div>
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <a href="{{ route('pemilik.create') }}" class="btn btn-md btn-success mb-3">TAMBAH PEMILIK</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">NAMA</th>
                                    <th scope="col">ALAMAT</th>
                                    <th scope="col">NO. TELEPON</th>
                                    <th scope="col" style="width: 20%">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pemiliks as $pemilik)
                                    <tr>
                                        <td>{{ $pemilik->nama }}</td>
                                        <td>{{ $pemilik->alamat }}</td>
                                        <td>{{ $pemilik->no_telepon }}</td>
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                action="{{ route('pemilik.destroy', $pemilik->id) }}" method="POST">
                                                <a href="{{ route('pemilik.show', $pemilik->id) }}"
                                                    class="btn btn-sm btn-dark">SHOW</a>
                                                <a href="{{ route('pemilik.edit', $pemilik->id) }}"
                                                    class="btn btn-sm btn-primary">EDIT</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <div class="alert alert-danger">
                                        Data Pemilik belum Tersedia.
                                    </div>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $pemiliks->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
