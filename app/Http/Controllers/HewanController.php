<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    public function index()
    {
        $hewans = Hewan::with('pemilik')->latest()->paginate(5);
        return view('hewan.index', compact('hewans'));
    }

    public function create()
    {
        $pemiliks = Pemilik::all();
        return view('hewan.create', compact('pemiliks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'spesies' => 'required',
            'ras' => 'required',
            'umur' => 'required|integer',
            'pemilik_id' => 'required|exists:pemiliks,id',
        ]);

        Hewan::create($request->all());

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil ditambahkan.');
    }

    public function show(Hewan $hewan)
    {
        return view('hewan.show', compact('hewan'));
    }

    public function edit(Hewan $hewan)
    {
        $pemiliks = Pemilik::all();
        return view('hewan.edit', compact('hewan', 'pemiliks'));
    }

    public function update(Request $request, Hewan $hewan)
    {
        $request->validate([
            'nama' => 'required',
            'spesies' => 'required',
            'ras' => 'required',
            'umur' => 'required|integer',
            'pemilik_id' => 'required|exists:pemiliks,id',
        ]);

        $hewan->update($request->all());

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        $hewan->delete();

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil dihapus.');
    }
}
