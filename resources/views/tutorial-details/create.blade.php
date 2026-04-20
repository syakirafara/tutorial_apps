@extends('layouts.app')

@section('title', 'Tambah Detail · TutorialApp')

@section('content')
<div class="container-lg">

    <div class="page-header">
        <div class="breadcrumb-custom">
            <a href="{{ route('tutorials.index') }}">Master Tutorial</a>
            <span class="mx-1">/</span>
            <a href="{{ route('tutorials.details.index', $tutorial) }}">
                {{ Str::limit($tutorial->judul, 30) }}
            </a>
            <span class="mx-1">/</span>
            <span>Tambah Detail</span>
        </div>
        <h1 class="page-title">Tambah Detail Tutorial</h1>
        <p class="page-subtitle">Pilih tipe konten lalu isi datanya</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <form action="{{ route('tutorials.details.store', $tutorial) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="detailForm">
                @csrf

                {{-- Tipe Konten --}}
                <div class="app-card mb-4">
                    <div class="app-card-header">
                        <h2 class="app-card-title">Tipe Konten</h2>
                    </div>
                    <div class="p-4">
                        <div class="row g-2">
                            @foreach([
                                ['text',   'Text',   '#475569', '#F8FAFC', 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M16 13H8 M16 17H8 M10 9H8'],
                                ['gambar', 'Gambar', '#059669', '#ECFDF5', 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z M8.5 10a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z M21 15l-5-5L5 21'],
                                ['code',   'Code',   '#7C3AED', '#EDE9FE', 'M10 20l4-16 M14 8l4 4-4 4 M6 12L2 8l4-4'],
                                ['url',    'URL',    '#0369A1', '#E0F2FE',  'M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71 M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71'],
                            ] as [$val, $label, $color, $bg, $icon])
                            <div class="col-6 col-md-3">
                                <label class="tipe-option">
                                    <input type="radio" name="tipe" value="{{ $val }}"
                                           {{ old('tipe', 'text') == $val ? 'checked' : '' }}
                                           onchange="switchTipe('{{ $val }}')">
                                    <div class="tipe-card"
                                         style="--tc:{{ $color }};--tbg:{{ $bg }}">
                                        <svg width="22" height="22" viewBox="0 0 24 24"
                                             fill="none" stroke="{{ $color }}" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            @foreach(explode(' M', $icon) as $i => $d)
                                                <path d="{{ ($i > 0 ? 'M' : '') . $d }}"/>
                                            @endforeach
                                        </svg>
                                        <span>{{ $label }}</span>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('tipe')
                            <div class="form-error mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Konten Dinamis --}}
                <div class="app-card mb-4">
                    <div class="app-card-header">
                        <h2 class="app-card-title" id="kontenTitle">Isi Konten</h2>
                    </div>
                    <div class="p-4">

                        {{-- TEXT --}}
                        <div id="field-text" class="tipe-field">
                            <label class="form-label-custom d-block mb-1">Teks Konten</label>
                            <textarea name="text" rows="6" class="form-input-custom"
                                      style="resize:vertical;line-height:1.7"
                                      placeholder="Tulis penjelasan, deskripsi, atau langkah-langkah di sini...">{{ old('text') }}</textarea>
                            @error('text')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- GAMBAR --}}
                        <div id="field-gambar" class="tipe-field d-none">
                            <label class="form-label-custom d-block mb-1">Upload Gambar</label>
                            <div class="upload-area" id="uploadArea"
                                 onclick="document.getElementById('gambarInput').click()">
                                <div id="uploadPlaceholder">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                         stroke="var(--text3)" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21,15 16,10 5,21"/>
                                    </svg>
                                    <div style="font-size:13px;font-weight:500;
                                                color:var(--text2);margin-top:10px">
                                        Klik untuk upload gambar
                                    </div>
                                    <div style="font-size:11px;color:var(--text3);margin-top:4px">
                                        JPG, PNG, GIF, WEBP · Maks 2MB
                                    </div>
                                </div>
                                <img id="imagePreview" src="" alt=""
                                     style="display:none;max-width:100%;
                                            max-height:200px;border-radius:8px;
                                            object-fit:contain">
                            </div>
                            <input type="file" id="gambarInput" name="gambar"
                                   accept="image/*" class="d-none"
                                   onchange="previewImage(this)">
                            @error('gambar')
                                <div class="form-error mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- CODE --}}
                        <div id="field-code" class="tipe-field d-none">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label-custom">Source Code</label>
                                <select id="langSelect"
                                        class="form-input-custom form-select-custom"
                                        style="width:auto;font-size:12px;padding:4px 28px 4px 10px"
                                        onchange="updateHighlight()">
                                    <option value="php">PHP</option>
                                    <option value="html">HTML</option>
                                    <option value="javascript">JavaScript</option>
                                    <option value="css">CSS</option>
                                    <option value="python">Python</option>
                                    <option value="sql">SQL</option>
                                    <option value="bash">Bash</option>
                                    <option value="json">JSON</option>
                                </select>
                            </div>
                            <textarea name="code" id="codeInput" rows="8"
                                      class="form-input-custom"
                                      style="resize:vertical;font-family:var(--mono);
                                             font-size:13px;line-height:1.7"
                                      placeholder="Tulis kode di sini..."
                                      oninput="updateHighlight()">{{ old('code') }}</textarea>
                            @error('code')
                                <div class="form-error">{{ $message }}</div>
                            @enderror

                            {{-- Live Preview --}}
                            <div style="margin-top:12px">
                                <div class="form-label-custom mb-1">Preview Syntax Highlight</div>
                                <div class="code-block-wrap">
                                    <div class="code-block-header">
                                        <div class="dot" style="background:#FF5F57"></div>
                                        <div class="dot" style="background:#FFBD2E"></div>
                                        <div class="dot" style="background:#28C840"></div>
                                        <span style="margin-left:8px" id="langLabel">PHP</span>
                                    </div>
                                    <pre><code id="codePreview" class="language-php"></code></pre>
                                </div>
                            </div>
                        </div>

                        {{-- URL --}}
                        <div id="field-url" class="tipe-field d-none">
                            <label class="form-label-custom d-block mb-1">URL / Link</label>
                            <input type="url" name="url" class="form-input-custom"
                                   value="{{ old('url') }}"
                                   placeholder="https://contoh.com/link-referensi"
                                   style="font-family:var(--mono)">
                            @error('url')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                            <div style="font-size:11px;color:var(--text3);margin-top:5px">
                                Harus diawali https:// atau http://
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Order & Status --}}
                <div class="app-card mb-4">
                    <div class="app-card-header">
                        <h2 class="app-card-title">Pengaturan</h2>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom d-block mb-1">
                                    Urutan (Order) <span style="color:var(--danger)">*</span>
                                </label>
                                <input type="number" name="order"
                                       class="form-input-custom"
                                       value="{{ old('order', $nextOrder) }}"
                                       min="1" required>
                                @error('order')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom d-block mb-2">Status</label>
                                <div class="status-toggle">
                                    <label class="status-option">
                                        <input type="radio" name="status" value="show"
                                               {{ old('status', 'show') == 'show' ? 'checked' : '' }}>
                                        <span class="status-label show-label">
                                            <svg width="12" height="12" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            Show
                                        </span>
                                    </label>
                                    <label class="status-option">
                                        <input type="radio" name="status" value="hide"
                                               {{ old('status') == 'hide' ? 'checked' : '' }}>
                                        <span class="status-label hide-label">
                                            <svg width="12" height="12" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                                <line x1="1" y1="1" x2="23" y2="23"/>
                                            </svg>
                                            Hide
                                        </span>
                                    </label>
                                </div>
                                <div style="font-size:11px;color:var(--text3);margin-top:6px">
                                    Show = tampil di URL Presentation
                                </div>
                            </div>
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
                        Simpan Detail
                    </button>
                    <a href="{{ route('tutorials.details.index', $tutorial) }}"
                       class="btn-outline-custom">Batal</a>
                </div>
            </form>
        </div>

        {{-- Sidebar Info --}}
        <div class="col-lg-4">
            <div class="app-card" style="position:sticky;top:20px">
                <div class="app-card-header">
                    <h2 class="app-card-title">Tutorial</h2>
                </div>
                <div class="p-4">
                    <div class="stat-label mb-1">Judul</div>
                    <div style="font-weight:600;font-size:13px;margin-bottom:12px">
                        {{ $tutorial->judul }}
                    </div>
                    <div class="stat-label mb-1">Mata Kuliah</div>
                    <span class="chip chip-matkul mb-3 d-inline-block">
                        {{ $tutorial->kode_matkul }}
                    </span>
                    <div class="stat-label mb-1">Total Detail Saat Ini</div>
                    <div style="font-size:20px;font-weight:700;color:var(--brand)">
                        {{ $tutorial->details()->count() }} langkah
                    </div>
                    <div style="font-size:11px;color:var(--text3);margin-top:2px">
                        Detail baru akan menjadi urutan #{{ $nextOrder }}
                    </div>
                </div>

                <div style="border-top:1px solid var(--border);padding:14px 20px">
                    <div class="stat-label mb-2">Panduan Tipe Konten</div>
                    <div style="font-size:12px;color:var(--text2);line-height:1.8">
                        <div><strong style="color:var(--text)">Text</strong> — penjelasan, instruksi</div>
                        <div><strong style="color:#7C3AED">Code</strong> — source code dengan highlight</div>
                        <div><strong style="color:#059669">Gambar</strong> — screenshot, diagram</div>
                        <div><strong style="color:#0369A1">URL</strong> — link referensi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.tipe-option { display:block;cursor:pointer;margin:0; }
.tipe-option input { display:none; }
.tipe-card {
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 14px 10px;
    text-align: center;
    transition: all .15s;
    background: var(--surface);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text2);
}
.tipe-option input:checked + .tipe-card {
    border-color: var(--tc);
    background: var(--tbg);
    color: var(--tc);
}
.tipe-card:hover { border-color: var(--border2);background:var(--surface2); }

.status-toggle { display:flex;border:1px solid var(--border);border-radius:9px;overflow:hidden; }
.status-option { flex:1;margin:0; }
.status-option input { display:none; }
.status-label {
    display: flex; align-items: center; justify-content: center;
    gap: 5px; padding: 8px 0; font-size: 13px;
    font-weight: 600; cursor: pointer; transition: all .15s;
    color: var(--text2); background: var(--surface);
}
.status-option input:checked + .show-label {
    background: var(--success-bg);
    color: var(--success);
}
.status-option input:checked + .hide-label {
    background: var(--surface3);
    color: var(--text2);
}

.upload-area {
    border: 2px dashed var(--border2);
    border-radius: 10px;
    padding: 32px 20px;
    text-align: center;
    cursor: pointer;
    transition: all .15s;
    background: var(--surface2);
}
.upload-area:hover { border-color: var(--brand);background: var(--brand-light); }
.form-error { font-size:12px;color:var(--danger);margin-top:4px; }
</style>

{{-- Highlight.js --}}
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

<script>
const tipeLabels = {
    text: 'Isi Konten · Text',
    gambar: 'Isi Konten · Gambar',
    code: 'Isi Konten · Code',
    url: 'Isi Konten · URL',
};

function switchTipe(tipe) {
    document.querySelectorAll('.tipe-field').forEach(el => el.classList.add('d-none'));
    document.getElementById('field-' + tipe).classList.remove('d-none');
    document.getElementById('kontenTitle').textContent = tipeLabels[tipe];
    if (tipe === 'code') updateHighlight();
}

function updateHighlight() {
    const code = document.getElementById('codeInput').value;
    const lang = document.getElementById('langSelect').value;
    const pre  = document.getElementById('codePreview');
    pre.className = 'language-' + lang;
    pre.textContent = code;
    hljs.highlightElement(pre);
    document.getElementById('langLabel').textContent =
        document.getElementById('langSelect').options[
            document.getElementById('langSelect').selectedIndex
        ].text;
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('uploadPlaceholder').style.display = 'none';
            const img = document.getElementById('imagePreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Init sesuai old() value
document.addEventListener('DOMContentLoaded', () => {
    const checked = document.querySelector('input[name="tipe"]:checked');
    if (checked) switchTipe(checked.value);
});
</script>

@endsection