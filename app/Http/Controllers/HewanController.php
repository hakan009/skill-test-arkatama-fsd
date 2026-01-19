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
                function ($attribute, $value, $fail) {
                    $parts = explode(' ', $value, 4);
                    if (count($parts) !== 4) {
                        $fail('Format input hewan harus: NAMA[spasi]JENIS[spasi]USIA[spasi]BERAT');
                        return;
                    }
                    if (!preg_match('/^\d+(th|thn|tahun)$/i', $parts[2])) {
                        $fail('Format usia salah. Contoh: 2th, 3thn, 4tahun (case-insensitive)');
                    }
                    if (!preg_match('/^[\d,\.]+(kg)$/i', $parts[3])) {
                        $fail('Format berat salah. Contoh: 4.5kg, 5,5KG (case-insensitive)');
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

        // Mengolah data sesuai aturan
        $nama_hewan = strtoupper($nama);
        $spesies_hewan = strtoupper($spesies);
        $usia = (int) $usiaStr; // "2thn" akan menjadi 2
        $berat_cleaned = str_replace(',', '.', $beratStr); // ganti koma jadi titik
        $berat = (float) $berat_cleaned; // "4.5kg" akan menjadi 4.5

        $tanggal_lahir = Carbon::now()->subYears($usia)->format('Y-m-d');

        $hewan = Hewan::create([
            'nama' => $nama_hewan,
            'spesies' => $spesies_hewan,
            'ras' => 'N/A', // 'ras' tidak ada di input, diisi default
            'tanggal_lahir' => $tanggal_lahir,
            'berat' => $berat,
            'pemilik_id' => $request->input('pemilik_id'),
        ]);

        // Generate dan simpan kode hewan
        $hhmm = $hewan->created_at->format('Hi');
        $owner_id_padded = str_pad($hewan->pemilik_id, 4, '0', STR_PAD_LEFT);
        $hewan_id_padded = str_pad($hewan->id, 4, '0', STR_PAD_LEFT);
        $hewan->kode_hewan = "{$hhmm}{$owner_id_padded}{$hewan_id_padded}";
        $hewan->save();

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
        $berat_formatted = str_replace('.', ',', $hewan->berat); // Tampilkan dengan koma
        $hewan_data = "{$hewan->nama} {$hewan->spesies} {$usia}th {$berat_formatted}kg";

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
                        $fail('Format input hewan harus: NAMA[spasi]JENIS[spasi]USIA[spasi]BERAT');
                        return;
                    }
                    if (!preg_match('/^\d+(th|thn|tahun)$/i', $parts[2])) {
                        $fail('Format usia salah. Contoh: 2th, 3thn, 4tahun (case-insensitive)');
                    }
                    if (!preg_match('/^[\d,\.]+(kg)$/i', $parts[3])) {
                        $fail('Format berat salah. Contoh: 4.5kg, 5,5KG (case-insensitive)');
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

        // Mengolah data sesuai aturan
        $nama_hewan = strtoupper($nama);
        $spesies_hewan = strtoupper($spesies);
        $usia = (int) $usiaStr; // "2thn" akan menjadi 2
        $berat_cleaned = str_replace(',', '.', $beratStr); // ganti koma jadi titik
        $berat = (float) $berat_cleaned; // "4.5kg" akan menjadi 4.5
        
        $tanggal_lahir = Carbon::now()->subYears($usia)->format('Y-m-d');

        $hewan->update([
            'nama' => $nama_hewan,
            'spesies' => $spesies_hewan,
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
