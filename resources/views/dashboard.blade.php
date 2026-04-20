@extends('layouts.app')

@section('title', 'Dashboard · TutorialApp')

@section('content')
<div class="container-lg">

    {{-- Page Header --}}
    <div class="page-header d-flex align-items-start justify-content-between">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang, {{ session('user_email') }}</p>
        </div>
        <a href="{{ route('tutorials.create') }}" class="btn-brand">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Tutorial
        </a>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Tutorial</div>
                <div class="stat-value">{{ $totalTutorial }}</div>
                <div class="stat-meta">Tutorial yang sudah dibuat</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Detail</div>
                <div class="stat-value">{{ $totalDetail }}</div>
                <div class="stat-meta">Langkah tutorial keseluruhan</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Akun Aktif</div>
                <div class="stat-value" style="font-size:18px;padding-top:4px">{{ session('user_email') }}</div>
                <div class="stat-meta" style="color:var(--text3)">Terautentikasi via webservice</div>
            </div>
        </div>
    </div>

    {{-- Recent Tutorials --}}
    <div class="app-card">
        <div class="app-card-header">
            <h2 class="app-card-title">Tutorial Terbaru</h2>
            <a href="{{ route('tutorials.index') }}" class="btn-outline-custom" style="font-size:12px;padding:5px 12px">
                Lihat Semua →
            </a>
        </div>

        @if($recentTutorials->isEmpty())
            <div class="text-center py-5">
                <div style="color:var(--text3);font-size:13px">
                    Belum ada tutorial. Yuk buat yang pertama!
                </div>
                <a href="{{ route('tutorials.create') }}" class="btn-brand mt-3">
                    + Buat Tutorial
                </a>
            </div>
        @else
            <table class="app-table w-100">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Mata Kuliah</th>
                        <th>Detail</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentTutorials as $tutorial)
                    <tr>
                        <td>
                            <div style="font-weight:600">{{ $tutorial->judul }}</div>
                            <div style="font-size:11px;color:var(--text2)">{{ $tutorial->creator_email }}</div>
                        </td>
                        <td>
                            <span class="chip chip-matkul">{{ $tutorial->kode_matkul }}</span>
                            <div style="font-size:11px;color:var(--text2);margin-top:2px">{{ $tutorial->nama_matkul }}</div>
                        </td>
                        <td style="color:var(--text2)">{{ $tutorial->details->count() }} langkah</td>
                        <td style="color:var(--text2);font-size:12px">
                            {{ $tutorial->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('tutorials.edit', $tutorial) }}" class="btn-edit">Edit</a>
                                <a href="{{ route('tutorials.details.index', $tutorial) }}" class="btn-secondary-sm">Detail</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>
@endsection