@extends('layouts.app')

@section('title', 'Detail Tutorial · ' . $tutorial->judul)

@section('content')
<div class="container-lg">

    {{-- Header --}}
    <div class="page-header d-flex align-items-start justify-content-between flex-wrap gap-2">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('tutorials.index') }}">Master Tutorial</a>
                <span class="mx-1">/</span>
                <span>{{ Str::limit($tutorial->judul, 40) }}</span>
            </div>
            <h1 class="page-title">Manajemen Detail Tutorial</h1>
            <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                <span class="chip chip-matkul">{{ $tutorial->kode_matkul }}</span>
                <span class="page-subtitle">{{ $tutorial->nama_matkul }}</span>
            </div>
        </div>
        <a href="{{ route('tutorials.details.create', $tutorial) }}" class="btn-brand">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Detail
        </a>
    </div>

    {{-- Info bar tutorial --}}
    <div class="app-card mb-4">
        <div class="p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="stat-label">Judul Tutorial</div>
                    <div style="font-weight:600;font-size:14px;color:var(--text)">
                        {{ $tutorial->judul }}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-label">URL Presentation</div>
                    <a href="{{ route('presentation', $tutorial->url_presentation) }}"
                       target="_blank" class="url-display d-inline-block"
                       style="font-size:11px;max-width:100%;overflow:hidden;
                              text-overflow:ellipsis;white-space:nowrap">
                        /presentation/{{ $tutorial->url_presentation }}
                    </a>
                </div>
                <div class="col-md-4">
                    <div class="stat-label">URL Finished (PDF)</div>
                    <a href="{{ route('finished', $tutorial->url_finished) }}"
                       target="_blank" class="url-display d-inline-block"
                       style="font-size:11px;max-width:100%;overflow:hidden;
                              text-overflow:ellipsis;white-space:nowrap">
                        /finished/{{ $tutorial->url_finished }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Summary badge --}}
        <div style="border-top:1px solid var(--border);
                    padding:10px 20px;background:var(--surface2);
                    display:flex;gap:16px;flex-wrap:wrap">
            <span style="font-size:12px;color:var(--text2)">
                Total: <strong>{{ $details->count() }}</strong> langkah
            </span>
            <span style="font-size:12px;color:var(--success)">
                Show: <strong>{{ $details->where('status','show')->count() }}</strong>
            </span>
            <span style="font-size:12px;color:var(--text2)">
                Hide: <strong>{{ $details->where('status','hide')->count() }}</strong>
            </span>
            <span style="font-size:12px;color:var(--text3)">
                Drag baris untuk mengubah urutan
            </span>
        </div>
    </div>

    {{-- Tabel Detail --}}
    <div class="app-card">
        <div class="app-card-header">
            <h2 class="app-card-title">Daftar Langkah Detail</h2>
            <span style="font-size:12px;color:var(--text3)">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <polyline points="5 9 2 12 5 15"/>
                    <polyline points="19 9 22 12 19 15"/>
                    <line x1="2" y1="12" x2="22" y2="12"/>
                </svg>
                Drag baris untuk reorder
            </span>
        </div>

        @if($details->isEmpty())
            <div class="text-center py-5">
                <div style="color:var(--text3);font-size:13px;margin-bottom:12px">
                    Belum ada detail. Tambahkan langkah pertama!
                </div>
                <a href="{{ route('tutorials.details.create', $tutorial) }}"
                   class="btn-brand">
                    + Tambah Detail Pertama
                </a>
            </div>
        @else
        <div class="table-responsive">
            <table class="app-table w-100" id="detailTable">
                <thead>
                    <tr>
                        <th style="width:36px"></th>
                        <th style="width:60px">Urutan</th>
                        <th style="width:80px">Tipe</th>
                        <th>Konten</th>
                        <th style="width:100px">Status</th>
                        <th style="width:100px">Dibuat</th>
                        <th style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody id="sortableBody">
                    @foreach($details as $detail)
                    <tr data-id="{{ $detail->id }}" class="detail-row">

                        {{-- Handle drag --}}
                        <td style="cursor:grab;color:var(--text3);text-align:center"
                            class="drag-handle">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="5" r="1" fill="currentColor"/>
                                <circle cx="9" cy="12" r="1" fill="currentColor"/>
                                <circle cx="9" cy="19" r="1" fill="currentColor"/>
                                <circle cx="15" cy="5" r="1" fill="currentColor"/>
                                <circle cx="15" cy="12" r="1" fill="currentColor"/>
                                <circle cx="15" cy="19" r="1" fill="currentColor"/>
                            </svg>
                        </td>

                        {{-- Order number --}}
                        <td>
                            <span class="order-badge">{{ $detail->order }}</span>
                        </td>

                        {{-- Tipe --}}
                        <td>
                            @php
                                $tipe = 'text';
                                $tipeColor = 'var(--text2)';
                                $tipeBg = 'var(--surface3)';
                                if ($detail->code)   { $tipe = 'code';   $tipeColor = '#7C3AED'; $tipeBg = '#EDE9FE'; }
                                if ($detail->url)    { $tipe = 'url';    $tipeColor = '#0369A1'; $tipeBg = '#E0F2FE'; }
                                if ($detail->gambar) { $tipe = 'gambar'; $tipeColor = '#059669'; $tipeBg = '#ECFDF5'; }
                            @endphp
                            <span class="chip"
                                  style="background:{{ $tipeBg }};color:{{ $tipeColor }}">
                                {{ strtoupper($tipe) }}
                            </span>
                        </td>

                        {{-- Konten preview --}}
                        <td>
                            @if($detail->text)
                                <span style="font-size:13px;color:var(--text2)">
                                    {{ Str::limit($detail->text, 80) }}
                                </span>
                            @elseif($detail->code)
                                <code style="font-family:var(--mono);font-size:11px;
                                             color:#7C3AED;background:#EDE9FE;
                                             padding:2px 6px;border-radius:4px">
                                    {{ Str::limit($detail->code, 60) }}
                                </code>
                            @elseif($detail->url)
                                <a href="{{ $detail->url }}" target="_blank"
                                   style="font-size:12px;color:var(--brand);
                                          font-family:var(--mono)">
                                    {{ Str::limit($detail->url, 60) }}
                                </a>
                            @elseif($detail->gambar)
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ Storage::url($detail->gambar) }}"
                                         style="width:48px;height:32px;object-fit:cover;
                                                border-radius:4px;border:1px solid var(--border)"
                                         alt="preview">
                                    <span style="font-size:11px;color:var(--text3)">
                                        {{ basename($detail->gambar) }}
                                    </span>
                                </div>
                            @endif
                        </td>

                        {{-- Toggle Status --}}
                        <td>
                            <button class="toggle-status-btn"
                                    data-id="{{ $detail->id }}"
                                    data-tutorial="{{ $tutorial->id }}"
                                    data-status="{{ $detail->status }}"
                                    onclick="toggleStatus(this)">
                                <span class="chip {{ $detail->status === 'show' ? 'chip-show' : 'chip-hide' }}
                                              status-chip">
                                    {{ $detail->status === 'show' ? 'Show' : 'Hide' }}
                                </span>
                            </button>
                        </td>

                        <td style="font-size:11px;color:var(--text3)">
                            {{ $detail->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('tutorials.details.edit', [$tutorial, $detail]) }}"
                                   class="btn-edit">Edit</a>

                                <form action="{{ route('tutorials.details.destroy', [$tutorial, $detail]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus detail ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>

<style>
.order-badge {
    display:inline-flex;align-items:center;justify-content:center;
    width:28px;height:28px;border-radius:50%;
    background:var(--brand-light);color:var(--brand);
    font-size:12px;font-weight:700;
}
.toggle-status-btn {
    background:none;border:none;padding:0;cursor:pointer;
}
.detail-row.dragging { opacity:.4; }
.detail-row.drag-over { border-top:2px solid var(--brand); }
</style>

{{-- SortableJS CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<script>
// ── Drag & Drop Reorder ──────────────────────
const tbody = document.getElementById('sortableBody');
if (tbody) {
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'dragging',
        onEnd: function () {
            const rows  = tbody.querySelectorAll('tr[data-id]');
            const orders = [];
            rows.forEach((row, index) => {
                orders.push(row.dataset.id);
                // Update badge langsung
                const badge = row.querySelector('.order-badge');
                if (badge) badge.textContent = index + 1;
            });
            saveOrder(orders);
        }
    });
}

function saveOrder(orders) {
    fetch('{{ route("tutorials.details.reorder", $tutorial) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ orders }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) showToast('Urutan berhasil disimpan!', 'success');
    })
    .catch(() => showToast('Gagal menyimpan urutan.', 'error'));
}

// ── Toggle Status Show/Hide ──────────────────
function toggleStatus(btn) {
    const detailId   = btn.dataset.id;
    const tutorialId = btn.dataset.tutorial;
    const chip       = btn.querySelector('.status-chip');

    fetch(`/tutorials/${tutorialId}/details/${detailId}/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const isShow = data.status === 'show';
            btn.dataset.status = data.status;
            chip.textContent   = isShow ? 'Show' : 'Hide';
            chip.className     = 'chip status-chip ' + (isShow ? 'chip-show' : 'chip-hide');
            showToast('Status diubah ke ' + data.status + '!', 'success');
        }
    })
    .catch(() => showToast('Gagal mengubah status.', 'error'));
}

// ── Toast Notification ───────────────────────
function showToast(msg, type) {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position:fixed;bottom:24px;right:24px;z-index:9999;
        padding:12px 20px;border-radius:10px;font-size:13px;
        font-weight:500;font-family:var(--font);
        box-shadow:0 4px 20px rgba(0,0,0,.12);
        animation:slideIn .2s ease;
        background:${type === 'success' ? 'var(--success)' : 'var(--danger)'};
        color:white;
    `;
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}
</script>

@endsection