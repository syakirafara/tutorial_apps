<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;

class ApiController extends Controller
{
    // GET /api/all
    public function getAllTutorials()
    {
        $tutorials = Tutorial::select(
                'judul', 'kode_matkul', 'nama_matkul',
                'url_presentation', 'url_finished',
                'creator_email', 'created_at', 'updated_at'
            )
            ->orderBy('kode_matkul')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($t) {
                $t->url_presentation_full = url('/presentation/' . $t->url_presentation);
                $t->url_finished_full     = url('/finished/' . $t->url_finished);
                return $t;
            });

        return response()->json([
            'results' => $tutorials,
            'total'   => $tutorials->count(),
            'status'  => ['code' => 200, 'description' => 'OK'],
        ]);
    }

    // GET /api/{kode_matkul}
    public function getTutorialByMatkul(string $kode_matkul)
    {
        $tutorials = Tutorial::where('kode_matkul', $kode_matkul)
            ->select(
                'judul', 'kode_matkul', 'nama_matkul',
                'url_presentation', 'url_finished',
                'creator_email', 'created_at', 'updated_at'
            )
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($t) {
                $t->url_presentation_full = url('/presentation/' . $t->url_presentation);
                $t->url_finished_full     = url('/finished/' . $t->url_finished);
                return $t;
            });

        if ($tutorials->isEmpty()) {
            return response()->json([
                'results' => [],
                'status'  => ['code' => 404, 'description' => 'Tidak ada tutorial untuk mata kuliah ' . $kode_matkul],
            ], 404);
        }

        return response()->json([
            'results' => $tutorials,
            'status'  => ['code' => 200, 'description' => 'OK'],
        ]);
    }
}