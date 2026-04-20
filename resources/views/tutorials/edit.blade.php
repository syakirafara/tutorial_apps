@extends('layouts.app')
@section('title', 'Edit Tutorial · TutorialApp')
@section('content')
<div class="container-lg">

    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="{{ route('tutorials.index') }}">Master Tutorial</a>
            <span class="mx-1">/</span>
            <span>Edit Tutorial</span>
        </div>
        <h1 class="page-title">Edit Tutorial</h1>
        <p class="page-subtitle">Ubah informasi tutorial — URL tidak akan berubah</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <form action="{{ route('tutorials.update', $tutorial) }}" method="POST">
                @csrf
                @method('PUT')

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
                                   class="form-input-custom"
                                   value="{{ old('judul', $tutorial->judul) }}"
                                   required>
                            @error('judul')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Mata Kuliah --}}
                        <div class="mb-2">
                            <label class="form-label-custom d-block mb-2">
                                Mata Kuliah <span style="color:var(--danger)">*</span>
                            </label>

                            @error('kdmk')
                                <div class="alert-custom alert-danger-custom mb-2">{{ $message }}</div>
                            @enderror

                            @if(empty($matkul))
                                {{-- Webservice gagal: pakai data lama dari DB --}}
                                <input type="hidden" name="kdmk" value="{{ $tutorial->kode_matkul }}">
                                <input type="hidden" name="nama" value="{{ $tutorial->nama_matkul }}">
                                <div class="matkul-card" style="max-width:300px;border-color:var(--brand);background:var(--brand-light)">
                                    <div class="matkul-kode">{{ $tutorial->kode_matkul }}</div>
                                    <div class="matkul-nama">{{ $tutorial->nama_matkul }}</div>
                                </div>
                                <div style="font-size:11px;color:var(--text3);margin-top:6px">
                                    Webservice tidak tersedia, menggunakan data tersimpan.
                                </div>
                            @else
                                <div class="row g-2">
                                    @foreach($matkul as $mk)
                                    <div class="col-md-6">
                                        <label class="matkul-option">
                                            <input type="radio"
                                                   name="kdmk"
                                                   value="{{ $mk['kdmk'] }}"
                                                   data-nama="{{ $mk['nama'] }}"
                                                   {{--
                                                       Bandingkan kdmk dari webservice
                                                       dengan kode_matkul yang tersimpan di DB
                                                   --}}
                                                   {{ old('kdmk', $tutorial->kode_matkul) == $mk['kdmk'] ? 'checked' : '' }}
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
                                <input type="hidden"
                                       name="nama"
                                       id="nama_matkul"
                                       value="{{ old('nama', $tutorial->nama_matkul) }}">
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
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('tutorials.index') }}" class="btn-outline-custom">Batal</a>
                </div>
            </form>
        </div>

        {{-- Sidebar Info URL --}}
        <div class="col-lg-4">
            <div class="app-card" style="position:sticky;top:20px">
                <div class="app-card-header">
                    <h2 class="app-card-title">URL Aktif</h2>
                </div>
                <div class="p-4">
                    <div class="mb-4">
                        <div class="form-label-custom mb-2">URL Presentation</div>
                        <a href="{{ route('presentation', $tutorial->url_presentation) }}"
                           target="_blank" class="url-display d-block"
                           style="word-break:break-all;text-decoration:none;font-size:12px">
                            /presentation/{{ $tutorial->url_presentation }}
                        </a>
                    </div>
                    <div class="mb-4">
                        <div class="form-label-custom mb-2">URL Finished</div>
                        <a href="{{ route('finished', $tutorial->url_finished) }}"
                           target="_blank" class="url-display d-block"
                           style="word-break:break-all;text-decoration:none;font-size:12px">
                            /finished/{{ $tutorial->url_finished }}
                        </a>
                    </div>
                    <div class="alert-custom alert-info-custom">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <span style="font-size:12px">
                            URL tidak berubah meski judul diedit — link yang sudah dibagikan tetap valid.
                        </span>
                    </div>
                </div>
                <div style="border-top:1px solid var(--border);padding:16px 20px">
                    <div class="form-label-custom mb-2">Statistik</div>
                    <div style="font-size:13px;color:var(--text2)">
                        {{ $tutorial->details()->count() }} langkah ·
                        {{ $tutorial->details()->where('status','show')->count() }} tampil ·
                        {{ $tutorial->details()->where('status','hide')->count() }} tersembunyi
                    </div>
                    <a href="{{ route('tutorials.details.index', $tutorial) }}"
                       class="btn-outline-custom mt-3 d-inline-flex" style="font-size:12px;padding:5px 12px">
                        Kelola Detail →
                    </a>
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
.matkul-card:hover { border-color: var(--border2); }
.matkul-kode { font-size:12px; font-weight:700; color:var(--brand); font-family:var(--mono); margin-bottom:2px; }
.matkul-nama { font-size:13px; font-weight:500; color:var(--text); }
.form-error  { font-size:12px; color:var(--danger); margin-top:4px; }
</style>

<script>
function selectMatkul(el) {
    document.getElementById('nama_matkul').value = el.dataset.nama;
}

// Init: pastikan hidden field terisi saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    const checked = document.querySelector('input[name="kdmk"]:checked');
    if (checked && document.getElementById('nama_matkul')) {
        // Kalau nama_matkul kosong, isi dari data-nama radio yang terpilih
        const namaField = document.getElementById('nama_matkul');
        if (!namaField.value) {
            namaField.value = checked.dataset.nama;
        }
    }
});
</script>
@endsection