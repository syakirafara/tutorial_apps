@extends('layouts.app')

@section('title', 'Edit Detail · TutorialApp')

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
            <span>Edit Detail #{{ $detail->order }}</span>
        </div>
        <h1 class="page-title">Edit Detail Tutorial</h1>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <form action="{{ route('tutorials.details.update', [$tutorial, $detail]) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Tipe Konten --}}
                <div class="app-card mb-4">
                    <div class="app-card-header">
                        <h2 class="app-card-title">Tipe Konten</h2>
                    </div>
                    <div class="p-4">
                        <div class="row g-2">
                            @foreach([
                                ['text',   'Text',   '#475569', '#F8FAFC'],
                                ['gambar', 'Gambar', '#059669', '#ECFDF5'],
                                ['code',   'Code',   '#7C3AED', '#EDE9FE'],
                                ['url',    'URL',    '#0369A1', '#E0F2FE'],
                            ] as [$val, $label, $color, $bg])
                            <div class="col-6 col-md-3">
                                <label class="tipe-option">
                                    <input type="radio" name="tipe" value="{{ $val }}"
                                           {{ old('tipe', $tipe) == $val ? 'checked' : '' }}
                                           onchange="switchTipe('{{ $val }}')">
                                    <div class="tipe-card"
                                         style="--tc:{{ $color }};--tbg:{{ $bg }}">
                                        <span>{{ $label }}</span>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Field Konten --}}
                <div class="app-card mb-4">
                    <div class="app-card-header">
                        <h2 class="app-card-title" id="kontenTitle">Isi Konten</h2>
                    </div>
                    <div class="p-4">

                        {{-- TEXT --}}
                        <div id="field-text" class="tipe-field">
                            <label class="form-label-custom d-block mb-1">Teks Konten</label>
                            <textarea name="text" rows="6"
                                      class="form-input-custom"
                                      style="resize:vertical;line-height:1.7"
                                      placeholder="Tulis teks di sini...">{{ old('text', $detail->text) }}</textarea>
                        </div>

                        {{-- GAMBAR --}}
                        <div id="field-gambar" class="tipe-field d-none">
                            <label class="form-label-custom d-block mb-1">Upload Gambar</label>
                            @if($detail->gambar)
                                <div class="mb-3">
                                    <div class="stat-label mb-2">Gambar Saat Ini</div>
                                    <img src="{{ Storage::url($detail->gambar) }}"
                                         style="max-width:100%;max-height:200px;
                                                border-radius:8px;border:1px solid var(--border)"
                                         alt="current">
                                    <div style="font-size:11px;color:var(--text3);margin-top:6px">
                                        Upload gambar baru untuk mengganti
                                    </div>
                                </div>
                            @endif
                            <div class="upload-area"
                                 onclick="document.getElementById('gambarInput').click()">
                                <div id="uploadPlaceholder">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none"
                                         stroke="var(--text3)" stroke-width="1.5">
                                        <polyline points="16,16 12,12 8,16"/>
                                        <line x1="12" y1="12" x2="12" y2="21"/>
                                        <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
                                    </svg>
                                    <div style="font-size:13px;color:var(--text2);margin-top:8px;font-weight:500">
                                        Klik untuk ganti gambar
                                    </div>
                                </div>
                                <img id="imagePreview" src="" style="display:none;
                                     max-width:100%;max-height:180px;border-radius:8px">
                            </div>
                            <input type="file" id="gambarInput" name="gambar"
                                   accept="image/*" class="d-none"
                                   onchange="previewImage(this)">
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
                                      oninput="updateHighlight()">{{ old('code', $detail->code) }}</textarea>
                            <div style="margin-top:12px">
                                <div class="form-label-custom mb-1">Preview</div>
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
                                   value="{{ old('url', $detail->url) }}"
                                   placeholder="https://contoh.com"
                                   style="font-family:var(--mono)">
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
                                <label class="form-label-custom d-block mb-1">Urutan</label>
                                <input type="number" name="order"
                                       class="form-input-custom"
                                       value="{{ old('order', $detail->order) }}"
                                       min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom d-block mb-2">Status</label>
                                <div class="status-toggle">
                                    <label class="status-option">
                                        <input type="radio" name="status" value="show"
                                               {{ old('status', $detail->status) == 'show' ? 'checked' : '' }}>
                                        <span class="status-label show-label">Show</span>
                                    </label>
                                    <label class="status-option">
                                        <input type="radio" name="status" value="hide"
                                               {{ old('status', $detail->status) == 'hide' ? 'checked' : '' }}>
                                        <span class="status-label hide-label">Hide</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-brand">Simpan Perubahan</button>
                    <a href="{{ route('tutorials.details.index', $tutorial) }}"
                       class="btn-outline-custom">Batal</a>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="app-card" style="position:sticky;top:20px">
                <div class="app-card-header">
                    <h2 class="app-card-title">Info Detail</h2>
                </div>
                <div class="p-4">
                    <div class="stat-label mb-1">Tutorial</div>
                    <div style="font-weight:600;font-size:13px;margin-bottom:12px">
                        {{ $tutorial->judul }}
                    </div>
                    <div class="stat-label mb-1">Urutan Saat Ini</div>
                    <div style="font-size:24px;font-weight:700;color:var(--brand);margin-bottom:12px">
                        #{{ $detail->order }}
                    </div>
                    <div class="stat-label mb-1">Status Saat Ini</div>
                    <span class="chip {{ $detail->status === 'show' ? 'chip-show' : 'chip-hide' }}">
                        {{ ucfirst($detail->status) }}
                    </span>
                    <div style="border-top:1px solid var(--border);
                                margin-top:16px;padding-top:14px;
                                font-size:11px;color:var(--text3)">
                        Dibuat: {{ $detail->created_at->format('d M Y H:i') }}<br>
                        Diperbarui: {{ $detail->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.tipe-option{display:block;cursor:pointer;margin:0}
.tipe-option input{display:none}
.tipe-card{border:1.5px solid var(--border);border-radius:10px;padding:12px;
           text-align:center;transition:all .15s;background:var(--surface);
           font-size:13px;font-weight:600;color:var(--text2)}
.tipe-option input:checked + .tipe-card{border-color:var(--tc);background:var(--tbg);color:var(--tc)}
.status-toggle{display:flex;border:1px solid var(--border);border-radius:9px;overflow:hidden}
.status-option{flex:1;margin:0}
.status-option input{display:none}
.status-label{display:flex;align-items:center;justify-content:center;gap:5px;
              padding:8px 0;font-size:13px;font-weight:600;cursor:pointer;
              color:var(--text2);background:var(--surface);transition:all .15s}
.status-option input:checked + .show-label{background:var(--success-bg);color:var(--success)}
.status-option input:checked + .hide-label{background:var(--surface3);color:var(--text2)}
.upload-area{border:2px dashed var(--border2);border-radius:10px;padding:24px;
             text-align:center;cursor:pointer;transition:all .15s;background:var(--surface2)}
.upload-area:hover{border-color:var(--brand);background:var(--brand-light)}
.form-error{font-size:12px;color:var(--danger);margin-top:4px}
</style>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

<script>
function switchTipe(tipe) {
    document.querySelectorAll('.tipe-field').forEach(el => el.classList.add('d-none'));
    document.getElementById('field-' + tipe).classList.remove('d-none');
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
document.addEventListener('DOMContentLoaded', () => {
    const checked = document.querySelector('input[name="tipe"]:checked');
    if (checked) switchTipe(checked.value);
});
</script>

@endsection