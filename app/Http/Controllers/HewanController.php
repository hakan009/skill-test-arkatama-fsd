<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class HewanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hewans = Hewan::with('pemilik')->latest()->paginate(5);
        return view('hewan.index', compact('hewans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Asumsi semua pemilik valid untuk saat ini
        $pemiliks = Pemilik::orderBy('nama')->get();
        return view('hewan.create', compact('pemiliks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pemilik_id' => 'required|exists:pemiliks,id',
            'hewan_data' => [
                'required',
                'string',
                // Pastikan formatnya "word word numberTh floatkg"
                function ($attribute, $value, $fail) {
                    $parts = explode(' ', $value, 4);
                    if (count($parts) !== 4) {
                        $fail('Format input hewan harus: NAMA_HEWAN[spasi]JENIS[spasi]USIA(..Th)[spasi]BERAT(..kg)');
                        return;
                    }
                    if (!preg_match('/^\d+Th$/', $parts[2])) {
                        $fail('Format usia harus angka diikuti "Th", contoh: 2Th');
                    }
                    if (!preg_match('/^[\d\.]+kg$/', $parts[3])) {
                        $fail('Format berat harus angka desimal diikuti "kg", contoh: 4.5kg');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return redirect()->route('hewan.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Memecah data
        list($nama, $spesies, $usiaStr, $beratStr) = explode(' ', $request->input('hewan_data'), 4);

        $usia = (int) $usiaStr;
        $berat = (float) $beratStr;
        $tanggal_lahir = Carbon::now()->subYears($usia)->format('Y-m-d');

        Hewan::create([
            'nama' => $nama,
            'spesies' => $spesies,
            'ras' => 'N/A', // 'ras' tidak ada di input, diisi default
            'tanggal_lahir' => $tanggal_lahir,
            'berat' => $berat,
            'pemilik_id' => $request->input('pemilik_id'),
        ]);

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hewan $hewan)
    {
        return view('hewan.show', compact('hewan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hewan $hewan)
    {
        $pemiliks = Pemilik::orderBy('nama')->get();
        // Membuat kembali string data hewan untuk ditampilkan di form edit
        $usia = Carbon::parse($hewan->tanggal_lahir)->age;
        $hewan_data = "{$hewan->nama} {$hewan->spesies} {$usia}Th {$hewan->berat}kg";

        return view('hewan.edit', compact('hewan', 'pemiliks', 'hewan_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hewan $hewan)
    {
        $validator = Validator::make($request->all(), [
            'pemilik_id' => 'required|exists:pemiliks,id',
            'hewan_data' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $parts = explode(' ', $value, 4);
                    if (count($parts) !== 4) {
                        $fail('Format input hewan harus: NAMA_HEWAN[spasi]JENIS[spasi]USIA(..Th)[spasi]BERAT(..kg)');
                        return;
                    }
                    if (!preg_match('/^\d+Th$/', $parts[2])) {
                        $fail('Format usia harus angka diikuti "Th", contoh: 2Th');
                    }
                    if (!preg_match('/^[\d\.]+kg$/', $parts[3])) {
                        $fail('Format berat harus angka desimal diikuti "kg", contoh: 4.5kg');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return redirect()->route('hewan.edit', $hewan->id)
                ->withErrors($validator)
                ->withInput();
        }

        // Memecah data
        list($nama, $spesies, $usiaStr, $beratStr) = explode(' ', $request->input('hewan_data'), 4);

        $usia = (int) $usiaStr;
        $berat = (float) $beratStr;
        $tanggal_lahir = Carbon::now()->subYears($usia)->format('Y-m-d');

        $hewan->update([
            'nama' => $nama,
            'spesies' => $spesies,
            'tanggal_lahir' => $tanggal_lahir,
            'berat' => $berat,
            'pemilik_id' => $request->input('pemilik_id'),
        ]);

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hewan $hewan)
    {
        $hewan->delete();

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil dihapus.');
    }
}
