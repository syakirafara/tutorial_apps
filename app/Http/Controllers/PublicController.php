<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Barryvdh\DomPDF\Facade\Pdf;

class PublicController extends Controller
{
    // ─────────────────────────────────────────
    // VIEW PRESENTATION
    // Publik, hanya detail status "show"
    // Auto-refresh setiap 5 detik
    // ─────────────────────────────────────────
    public function presentation($slug)
    {
        $tutorial = Tutorial::where('url_presentation', $slug)
            ->firstOrFail();

        $details = $tutorial->details()
            ->where('status', 'show')
            ->orderBy('order')
            ->get();

        return view('public.presentation', compact('tutorial', 'details'));
    }

    // ─────────────────────────────────────────
    // VIEW FINISHED — Export PDF
    // Publik, semua detail (show + hide)
    // ─────────────────────────────────────────
    public function finished($slug)
    {
        $tutorial = Tutorial::where('url_finished', $slug)
            ->firstOrFail();

        $details = $tutorial->details()
            ->orderBy('order')
            ->get();

        $pdf = Pdf::loadView('public.pdf', compact('tutorial', 'details'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'     => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'dpi'             => 150,
            ]);

        // stream = tampil di browser, bisa download
        return $pdf->stream(
            \Str::slug($tutorial->judul) . '.pdf'
        );
    }
}