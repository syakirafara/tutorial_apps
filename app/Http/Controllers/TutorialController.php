<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TutorialController extends Controller
{
    // ─────────────────────────────────────────
    // Ambil matkul dari webservice
    // Field dari webservice: kdmk, nama
    // ─────────────────────────────────────────
    private function getMatkul(): array
    {
        try {
            $response = Http::timeout(15)
                ->withoutVerifying()
                ->withHeaders([
                    'Authorization' => 'Bearer ' . session('refreshToken'),
                    'Accept'        => 'application/json',
                ])
                ->get('https://jwt-auth-eight-neon.vercel.app/getMakul');

            if ($response->successful()) {
                $data = $response->json();

                // Coba berbagai kemungkinan struktur response
                if (isset($data['results'])) return $data['results'];
                if (isset($data['data']))    return $data['data'];
                if (is_array($data) && isset($data[0])) return $data;
            }
        } catch (\Exception $e) {
            \Log::error('getMatkul error: ' . $e->getMessage());
        }

        // Fallback jika webservice gagal
        return [
            ['kdmk' => 'A11.64404', 'nama' => 'Pemrograman Web Lanjut'],
            ['kdmk' => 'A11.54314', 'nama' => 'Pemrograman Berbasis Web'],
        ];
    }

    // ─────────────────────────────────────────
    // INDEX
    // ─────────────────────────────────────────
    public function index()
    {
        $tutorials = Tutorial::withCount('details')->latest()->get();
        return view('tutorials.index', compact('tutorials'));
    }

    // ─────────────────────────────────────────
    // CREATE
    // ─────────────────────────────────────────
    public function create()
    {
        $matkul = $this->getMatkul();
        return view('tutorials.create', compact('matkul'));
    }

    // ─────────────────────────────────────────
    // STORE
    // Input dari form: kdmk, nama (sesuai webservice)
    // Simpan ke DB: kode_matkul, nama_matkul
    // ─────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kdmk'  => 'required|string',
            'nama'  => 'required|string',
        ], [
            'judul.required' => 'Judul tutorial wajib diisi.',
            'kdmk.required'  => 'Mata kuliah wajib dipilih.',
            'nama.required'  => 'Nama mata kuliah wajib ada.',
        ]);

        // Generate URL presentation unik
        do {
            $slug = Str::slug($request->judul) . '-' . mt_rand(1000000000, 9999999999);
        } while (Tutorial::where('url_presentation', $slug)->exists());

        // Generate URL finished unik dan berbeda dari presentation
        do {
            $slugFinished = Str::slug($request->judul) . '-' . mt_rand(1000000000, 9999999999);
        } while (
            Tutorial::where('url_finished', $slugFinished)->exists() ||
            $slugFinished === $slug
        );

        Tutorial::create([
            'judul'            => $request->judul,
            'kode_matkul'      => $request->kdmk,   // kdmk → kode_matkul di DB
            'nama_matkul'      => $request->nama,    // nama  → nama_matkul di DB
            'url_presentation' => $slug,
            'url_finished'     => $slugFinished,
            'creator_email'    => session('user_email'),
        ]);

        return redirect()->route('tutorials.index')
            ->with('success', 'Tutorial "' . $request->judul . '" berhasil ditambahkan!');
    }

    // ─────────────────────────────────────────
    // SHOW → redirect ke detail
    // ─────────────────────────────────────────
    public function show(Tutorial $tutorial)
    {
        return redirect()->route('tutorials.details.index', $tutorial);
    }

    // ─────────────────────────────────────────
    // EDIT
    // ─────────────────────────────────────────
    public function edit(Tutorial $tutorial)
    {
        $matkul = $this->getMatkul();
        return view('tutorials.edit', compact('tutorial', 'matkul'));
    }

    // ─────────────────────────────────────────
    // UPDATE
    // ─────────────────────────────────────────
    public function update(Request $request, Tutorial $tutorial)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kdmk'  => 'required|string',
            'nama'  => 'required|string',
        ], [
            'judul.required' => 'Judul tutorial wajib diisi.',
            'kdmk.required'  => 'Mata kuliah wajib dipilih.',
        ]);

        $tutorial->update([
            'judul'       => $request->judul,
            'kode_matkul' => $request->kdmk,  // kdmk → kode_matkul di DB
            'nama_matkul' => $request->nama,   // nama  → nama_matkul di DB
            // url_presentation & url_finished TIDAK diubah
        ]);

        return redirect()->route('tutorials.index')
            ->with('success', 'Tutorial berhasil diperbarui!');
    }

    // ─────────────────────────────────────────
    // DESTROY
    // ─────────────────────────────────────────
    public function destroy(Tutorial $tutorial)
    {
        $judul = $tutorial->judul;
        $tutorial->delete();

        return redirect()->route('tutorials.index')
            ->with('success', 'Tutorial "' . $judul . '" berhasil dihapus.');
    }
}