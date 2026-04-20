<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use App\Models\TutorialDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TutorialDetailController extends Controller
{
    // ─────────────────────────────────────────
    // INDEX — daftar detail satu tutorial
    // ─────────────────────────────────────────
    public function index(Tutorial $tutorial)
    {
        $details = $tutorial->details()->orderBy('order')->get();
        return view('tutorial-details.index', compact('tutorial', 'details'));
    }

    // ─────────────────────────────────────────
    // CREATE — form tambah detail
    // ─────────────────────────────────────────
    public function create(Tutorial $tutorial)
    {
        // Order berikutnya = max order + 1
        $nextOrder = $tutorial->details()->max('order') + 1;
        return view('tutorial-details.create', compact('tutorial', 'nextOrder'));
    }

    // ─────────────────────────────────────────
    // STORE — simpan detail baru
    // ─────────────────────────────────────────
    public function store(Request $request, Tutorial $tutorial)
    {
        $request->validate([
            'tipe'   => 'required|in:text,gambar,code,url',
            'order'  => 'required|integer|min:1',
            'status' => 'required|in:show,hide',
            'text'   => 'nullable|string',
            'code'   => 'nullable|string',
            'url'    => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'tipe.required'   => 'Tipe konten wajib dipilih.',
            'order.required'  => 'Urutan wajib diisi.',
            'url.url'         => 'Format URL tidak valid. Harus diawali https:// atau http://',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.max'      => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = [
            'tutorial_id' => $tutorial->id,
            'order'       => $request->order,
            'status'      => $request->status,
            'text'        => null,
            'gambar'      => null,
            'code'        => null,
            'url'         => null,
        ];

        // Isi field sesuai tipe yang dipilih
        switch ($request->tipe) {
            case 'text':
                $data['text'] = $request->text;
                break;
            case 'code':
                $data['code'] = $request->code;
                break;
            case 'url':
                $data['url'] = $request->url;
                break;
            case 'gambar':
                if ($request->hasFile('gambar')) {
                    $data['gambar'] = $request->file('gambar')
                        ->store('tutorial-images', 'public');
                }
                break;
        }

        $tutorial->details()->create($data);

        return redirect()
            ->route('tutorials.details.index', $tutorial)
            ->with('success', 'Detail berhasil ditambahkan!');
    }

    // ─────────────────────────────────────────
    // EDIT — form edit detail
    // ─────────────────────────────────────────
    public function edit(Tutorial $tutorial, TutorialDetail $detail)
    {
        // Tentukan tipe dari field yang terisi
        $tipe = 'text';
        if ($detail->code)   $tipe = 'code';
        if ($detail->url)    $tipe = 'url';
        if ($detail->gambar) $tipe = 'gambar';

        return view('tutorial-details.edit', compact('tutorial', 'detail', 'tipe'));
    }

    // ─────────────────────────────────────────
    // UPDATE — simpan perubahan detail
    // ─────────────────────────────────────────
    public function update(Request $request, Tutorial $tutorial, TutorialDetail $detail)
    {
        $request->validate([
            'tipe'   => 'required|in:text,gambar,code,url',
            'order'  => 'required|integer|min:1',
            'status' => 'required|in:show,hide',
            'text'   => 'nullable|string',
            'code'   => 'nullable|string',
            'url'    => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $data = [
            'order'  => $request->order,
            'status' => $request->status,
            'text'   => null,
            'code'   => null,
            'url'    => null,
        ];

        switch ($request->tipe) {
            case 'text':
                $data['text'] = $request->text;
                break;
            case 'code':
                $data['code'] = $request->code;
                break;
            case 'url':
                $data['url'] = $request->url;
                break;
            case 'gambar':
                if ($request->hasFile('gambar')) {
                    // Hapus gambar lama
                    if ($detail->gambar) {
                        Storage::disk('public')->delete($detail->gambar);
                    }
                    $data['gambar'] = $request->file('gambar')
                        ->store('tutorial-images', 'public');
                } else {
                    // Pertahankan gambar lama
                    $data['gambar'] = $detail->gambar;
                }
                break;
        }

        $detail->update($data);

        return redirect()
            ->route('tutorials.details.index', $tutorial)
            ->with('success', 'Detail berhasil diperbarui!');
    }

    // ─────────────────────────────────────────
    // DESTROY — hapus detail
    // ─────────────────────────────────────────
    public function destroy(Tutorial $tutorial, TutorialDetail $detail)
    {
        // Hapus file gambar jika ada
        if ($detail->gambar) {
            Storage::disk('public')->delete($detail->gambar);
        }

        $detail->delete();

        return redirect()
            ->route('tutorials.details.index', $tutorial)
            ->with('success', 'Detail berhasil dihapus.');
    }

    // ─────────────────────────────────────────
    // REORDER — drag & drop urutan (AJAX)
    // ─────────────────────────────────────────
    public function reorder(Request $request, Tutorial $tutorial)
    {
        $request->validate([
            'orders'   => 'required|array',
            'orders.*' => 'integer',
        ]);

        foreach ($request->orders as $order => $detailId) {
            TutorialDetail::where('id', $detailId)
                ->where('tutorial_id', $tutorial->id)
                ->update(['order' => $order + 1]);
        }

        return response()->json(['success' => true]);
    }

    // ─────────────────────────────────────────
    // TOGGLE STATUS — show/hide (AJAX)
    // ─────────────────────────────────────────
    public function toggleStatus(Tutorial $tutorial, TutorialDetail $detail)
    {
        $detail->update([
            'status' => $detail->status === 'show' ? 'hide' : 'show',
        ]);

        return response()->json([
            'success' => true,
            'status'  => $detail->status,
        ]);
    }
}