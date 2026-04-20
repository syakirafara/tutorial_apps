@extends('layouts.app')

@section('title', 'Master Tutorial · TutorialApp')

@section('content')
<div class="container-lg">

    {{-- Page Header --}}
    <div class="page-header d-flex align-items-start justify-content-between flex-wrap gap-2">
        <div>
            <h1 class="page-title">Manajemen Master Tutorial</h1>
            <p class="page-subtitle">Kelola data tutorial per mata kuliah</p>
        </div>
        <a href="{{ route('tutorials.create') }}" class="btn-brand">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Tutorial
        </a>
    </div>

    {{-- Tabel --}}
    <div class="app-card mb-4">
        <div class="app-card-header">
            <h2 class="app-card-title">
                Daftar Tutorial
                <span style="font-weight:400;color:var(--text3)">({{ $tutorials->count() }} data)</span>
            </h2>
        </div>

        <div class="table-responsive">
            <table id="tutorialTable" class="app-table w-100">
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Judul</th>
                        <th>Mata Kuliah</th>
                        <th>URL Presentation</th>
                        <th>URL Finished</th>
                        <th>Detail</th>
                        <th>Dibuat</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tutorials as $i => $tutorial)
                    <tr>
                        <td style="color:var(--text3);font-weight:500">{{ $i + 1 }}</td>

                        <td>
                            <div style="font-weight:600;color:var(--text)">
                                {{ $tutorial->judul }}
                            </div>
                            <div style="font-size:11px;color:var(--text2);margin-top:2px">
                                {{ $tutorial->creator_email }}
                            </div>
                        </td>

                        <td>
                            <span class="chip chip-matkul">{{ $tutorial->kode_matkul }}</span>
                            <div style="font-size:11px;color:var(--text2);margin-top:3px">
                                {{ $tutorial->nama_matkul }}
                            </div>
                        </td>

                        <td>
                            <a href="{{ route('presentation', $tutorial->url_presentation) }}"
                               target="_blank"
                               class="url-display d-block"
                               style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
                               title="/presentation/{{ $tutorial->url_presentation }}">
                                /{{ $tutorial->url_presentation }}
                            </a>
                        </td>

                        <td>
                            <a href="{{ route('finished', $tutorial->url_finished) }}"
                               target="_blank"
                               class="url-display d-block"
                               style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
                               title="/finished/{{ $tutorial->url_finished }}">
                                /{{ $tutorial->url_finished }}
                            </a>
                        </td>

                        <td>
                            <a href="{{ route('tutorials.details.index', $tutorial) }}"
                               style="color:var(--brand);font-weight:600;font-size:13px;text-decoration:none">
                                {{ $tutorial->details_count }} langkah
                            </a>
                        </td>

                        <td style="font-size:12px;color:var(--text2)">
                            {{ $tutorial->created_at->format('d M Y') }}<br>
                            <span style="color:var(--text3)">
                                {{ $tutorial->created_at->format('H:i') }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                {{-- Tombol Detail --}}
                                <a href="{{ route('tutorials.details.index', $tutorial) }}"
                                   class="btn-secondary-sm">
                                    Detail
                                </a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('tutorials.edit', $tutorial) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('tutorials.destroy', $tutorial) }}"
                                      method="POST"
                                      onsubmit="return confirmDelete('{{ $tutorial->judul }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div style="color:var(--text3);font-size:13px">
                                Belum ada tutorial. Yuk buat yang pertama!
                            </div>
                            <a href="{{ route('tutorials.create') }}"
                               class="btn-brand mt-3 d-inline-flex">
                                + Buat Tutorial Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- DataTables --}}
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<style>
/* Override DataTables agar sesuai design */
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid var(--border) !important;
    border-radius: 9px !important;
    padding: 6px 10px !important;
    font-size: 13px !important;
    font-family: var(--font) !important;
    color: var(--text) !important;
    background: var(--surface) !important;
    outline: none !important;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: var(--brand) !important;
}
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    padding: 12px 20px !important;
    font-size: 13px !important;
    color: var(--text2) !important;
    font-family: var(--font) !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: var(--brand) !important;
    border-color: var(--brand) !important;
    color: white !important;
    border-radius: 7px !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--surface3) !important;
    border-color: var(--border) !important;
    color: var(--text) !important;
    border-radius: 7px !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 7px !important;
    font-size: 13px !important;
    font-family: var(--font) !important;
}
</style>

<script>
$(document).ready(function () {
    $('#tutorialTable').DataTable({
        language: {
            search:         "Cari:",
            lengthMenu:     "Tampilkan _MENU_ data",
            info:           "Menampilkan _START_–_END_ dari _TOTAL_ data",
            infoEmpty:      "Tidak ada data",
            infoFiltered:   "(difilter dari _MAX_ total data)",
            zeroRecords:    "Tidak ada data yang cocok",
            paginate: {
                first:    "«",
                last:     "»",
                next:     "›",
                previous: "‹",
            },
        },
        pageLength: 10,
        order: [[6, 'desc']], // Sort by tanggal terbaru
        columnDefs: [
            { orderable: false, targets: [7] }, // Kolom aksi tidak bisa di-sort
        ],
    });
});

function confirmDelete(judul) {
    return confirm('Yakin hapus tutorial "' + judul + '"?\nSemua detail tutorial juga akan ikut terhapus!');
}
</script>

@endsection