@extends('layouts.app')
@section('title', 'Tambah Tutorial · TutorialApp')
@section('content')
<div class="container-lg">

    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="{{ route('tutorials.index') }}">Master Tutorial</a>
            <span class="mx-1">/</span>
            <span>Tambah Tutorial</span>
        </div>
        <h1 class="page-title">Tambah Tutorial Baru</h1>
        <p class="page-subtitle">Isi data di bawah untuk membuat tutorial baru</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <form action="{{ route('tutorials.store') }}" method="POST">
                @csrf

                <div class="app-card mb-4">
                    <div class="app-card-header">
                        <h2 class="app-card-title">Informasi Tutorial</h2>
                    </div>
                    <div class="p-4">

                        {{-- Judul --}}
                        <div class="mb-4">
                            <label class="form-label-custom d-block mb-1">
                                Judul Tutorial <span style="color:var(--danger)">*</span>
                            </label>
                            <input type="text"
                                   name="judul"
                                   class="form-input-custom {{ $errors->has('judul') ? 'border-danger' : '' }}"
                                   value="{{ old('judul') }}"
                                   placeholder="cth: Hello World dengan PHP"
                                   oninput="previewSlug(this.value)"
                                   required>
                            @error('judul')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                            <div style="font-size:12px;color:var(--text3);margin-top:5px">
                                Judul otomatis menjadi bagian URL presentation & finished.
                            </div>
                        </div>

                        {{-- Mata Kuliah --}}
                        <div class="mb-2">
                            <label class="form-label-custom d-block mb-2">
                                Mata Kuliah <span style="color:var(--danger)">*</span>
                            </label>

                            @error('kdmk')
                                <div class="alert-custom alert-danger-custom mb-3">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if(empty($matkul))
                                <div class="alert-custom alert-danger-custom mb-3">
                                    Gagal mengambil data mata kuliah. Coba refresh halaman.
                                </div>
                            @else
                                <div class="row g-2">
                                    @foreach($matkul as $mk)
                                    {{-- Field dari webservice: kdmk dan nama --}}
                                    <div class="col-md-6">
                                        <label class="matkul-option">
                                            <input type="radio"
                                                   name="kdmk"
                                                   value="{{ $mk['kdmk'] }}"
                                                   data-nama="{{ $mk['nama'] }}"
                                                   {{ old('kdmk') == $mk['kdmk'] ? 'checked' : '' }}
                                                   onchange="selectMatkul(this)"
                                                   required>
                                            <div class="matkul-card">
                                                <div class="matkul-kode">{{ $mk['kdmk'] }}</div>
                                                <div class="matkul-nama">{{ $mk['nama'] }}</div>
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                {{-- Hidden field untuk nama matkul --}}
                                <input type="hidden"
                                       name="nama"
                                       id="nama_matkul"
                                       value="{{ old('nama') }}">
                            @endif
                        </div>

                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-brand">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17,21 17,13 7,13 7,21"/>
                            <polyline points="7,3 7,8 15,8"/>
                        </svg>
                        Simpan Tutorial
                    </button>
                    <a href="{{ route('tutorials.index') }}" class="btn-outline-custom">Batal</a>
                </div>
            </form>
        </div>

        {{-- Sidebar Preview URL --}}
        <div class="col-lg-4">
            <div class="app-card" style="position:sticky;top:20px">
                <div class="app-card-header">
                    <h2 class="app-card-title">Preview URL</h2>
                </div>
                <div class="p-4">
                    <div class="mb-4">
                        <div class="form-label-custom mb-2">URL Presentation</div>
                        <div class="url-display" id="preview-presentation" style="word-break:break-all;font-size:12px">
                            /presentation/<span style="color:var(--text2)">[judul-tutorial]</span>-xxxxxxxxxx
                        </div>
                        <div style="font-size:11px;color:var(--text3);margin-top:6px">
                            Bisa diakses publik (hanya status Show)
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="form-label-custom mb-2">URL Finished</div>
                        <div class="url-display" id="preview-finished" style="word-break:break-all;font-size:12px">
                            /finished/<span style="color:var(--text2)">[judul-tutorial]</span>-xxxxxxxxxx
                        </div>
                        <div style="font-size:11px;color:var(--text3);margin-top:6px">
                            Bisa diakses publik (semua detail, format PDF)
                        </div>
                    </div>
                    <div class="alert-custom alert-info-custom">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <span style="font-size:12px">
                            URL dibuat otomatis dari judul + angka acak unik. Tidak bisa diubah setelah disimpan.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.matkul-option { display:block; cursor:pointer; margin:0; }
.matkul-option input[type="radio"] { display:none; }
.matkul-card {
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 12px 14px;
    transition: all .15s;
    background: var(--surface);
}
.matkul-option input:checked + .matkul-card {
    border-color: var(--brand);
    background: var(--brand-light);
}
.matkul-card:hover { border-color: var(--border2); background: var(--surface2); }
.matkul-kode { font-size:12px; font-weight:700; color:var(--brand); font-family:var(--mono); margin-bottom:2px; }
.matkul-nama { font-size:13px; font-weight:500; color:var(--text); }
.form-error  { font-size:12px; color:var(--danger); margin-top:4px; }
</style>

<script>
function slugify(text) {
    return text.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

function previewSlug(judul) {
    const slug = slugify(judul) || '[judul-tutorial]';
    document.getElementById('preview-presentation').innerHTML =
        '/presentation/<strong>' + slug + '</strong>-xxxxxxxxxx';
    document.getElementById('preview-finished').innerHTML =
        '/finished/<strong>' + slug + '</strong>-xxxxxxxxxx';
}

// Saat pilih matkul, isi hidden field nama
function selectMatkul(el) {
    document.getElementById('nama_matkul').value = el.dataset.nama;
}

// Init: kalau ada old() value, isi hidden field
document.addEventListener('DOMContentLoaded', function() {
    const checked = document.querySelector('input[name="kdmk"]:checked');
    if (checked) {
        document.getElementById('nama_matkul').value = checked.dataset.nama;
        const judul = document.querySelector('input[name="judul"]').value;
        if (judul) previewSlug(judul);
    }
});
</script>
@endsection