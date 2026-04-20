<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $tutorial->judul }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            color: #1e293b;
            line-height: 1.6;
            background: #ffffff;
        }

        /* ── Cover Header ── */
        .cover {
            background: #1e40af;
            color: white;
            padding: 32px 36px 28px;
            margin-bottom: 0;
        }
        .cover-kode {
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 10px;
        }
        .cover-title {
            font-size: 22pt;
            font-weight: bold;
            line-height: 1.25;
            margin-bottom: 16px;
            letter-spacing: -0.3px;
        }
        .cover-meta {
            font-size: 9pt;
            color: #bfdbfe;
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 14px;
            display: flex;
            justify-content: space-between;
        }

        /* ── Info Bar ── */
        .info-bar {
            background: #f1f5f9;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px 36px;
            display: flex;
            gap: 32px;
            font-size: 9pt;
            color: #475569;
        }
        .info-item strong { color: #1e293b; }

        /* ── Content ── */
        .content {
            padding: 24px 36px;
        }

        /* ── Step Card ── */
        .step {
            border: 1pt solid #e2e8f0;
            border-radius: 8pt;
            margin-bottom: 18pt;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .step-header {
            background: #f8fafc;
            border-bottom: 1pt solid #e2e8f0;
            padding: 8pt 14pt;
            display: flex;
            align-items: center;
            gap: 10pt;
        }
        .step-num {
            width: 22pt; height: 22pt;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9pt;
            font-weight: bold;
            flex-shrink: 0;
        }
        .step-label {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
        }
        .step-status {
            margin-left: auto;
            font-size: 8pt;
            font-weight: bold;
            padding: 2pt 7pt;
            border-radius: 10pt;
        }
        .status-show {
            background: #dcfce7;
            color: #15803d;
        }
        .status-hide {
            background: #f1f5f9;
            color: #64748b;
        }

        /* ── Step Body ── */
        .step-body {
            padding: 12pt 14pt;
            font-size: 10.5pt;
            line-height: 1.7;
        }

        /* ── Code Block ── */
        .code-block {
            background: #0f172a;
            color: #e2e8f0;
            padding: 12pt 14pt;
            font-family: 'DejaVu Sans Mono', 'Courier New', monospace;
            font-size: 9pt;
            line-height: 1.65;
            white-space: pre-wrap;
            word-break: break-all;
            border-radius: 0 0 6pt 6pt;
        }
        .code-header {
            background: #1e293b;
            padding: 7pt 14pt;
            display: flex;
            align-items: center;
            gap: 5pt;
        }
        .dot-r { width: 7pt; height: 7pt; border-radius: 50%; background: #ff5f57; display: inline-block; }
        .dot-y { width: 7pt; height: 7pt; border-radius: 50%; background: #ffbd2e; display: inline-block; }
        .dot-g { width: 7pt; height: 7pt; border-radius: 50%; background: #28c840; display: inline-block; }

        /* ── Image ── */
        .step-image {
            padding: 10pt 14pt 12pt;
            text-align: center;
        }
        .step-image img {
            max-width: 100%;
            max-height: 280pt;
            object-fit: contain;
            border: 1pt solid #e2e8f0;
            border-radius: 5pt;
        }

        /* ── URL ── */
        .url-box {
            background: #eff6ff;
            border: 1pt solid #bfdbfe;
            border-radius: 6pt;
            padding: 10pt 12pt;
        }
        .url-box a {
            color: #2563eb;
            font-size: 9.5pt;
            word-break: break-all;
        }

        /* ── Footer ── */
        .pdf-footer {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: #f8fafc;
            border-top: 1pt solid #e2e8f0;
            padding: 8pt 36pt;
            font-size: 8pt;
            color: #94a3b8;
            display: flex;
            justify-content: space-between;
        }

        /* ── Page break ── */
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

{{-- Cover Header --}}
<div class="cover">
    <div class="cover-kode">
        {{ $tutorial->kode_matkul }} · {{ $tutorial->nama_matkul }}
    </div>
    <div class="cover-title">{{ $tutorial->judul }}</div>
    <div class="cover-meta">
        <span>Oleh: {{ $tutorial->creator_email }}</span>
        <span>{{ $tutorial->created_at->format('d M Y') }}</span>
        <span>{{ $details->count() }} langkah · Full PDF</span>
    </div>
</div>

{{-- Info bar --}}
<div class="info-bar">
    <div><strong>URL Presentation:</strong> /presentation/{{ $tutorial->url_presentation }}</div>
    <div><strong>Dicetak:</strong> {{ now()->format('d M Y H:i') }}</div>
</div>

{{-- Steps --}}
<div class="content">
    @foreach($details as $detail)
    <div class="step">

        {{-- Step Header --}}
        <div class="step-header">
            <div class="step-num">{{ $detail->order }}</div>
            @php
                $tipeLabel = 'Text';
                if ($detail->code)   $tipeLabel = 'Code';
                if ($detail->url)    $tipeLabel = 'URL';
                if ($detail->gambar) $tipeLabel = 'Gambar';
            @endphp
            <span class="step-label">{{ $tipeLabel }}</span>
            <span class="step-status {{ $detail->status === 'show' ? 'status-show' : 'status-hide' }}">
                {{ strtoupper($detail->status) }}
            </span>
        </div>

        {{-- TEXT --}}
        @if($detail->text)
            <div class="step-body">
                {!! nl2br(e($detail->text)) !!}
            </div>

        {{-- CODE --}}
        @elseif($detail->code)
            <div class="code-header">
                <span class="dot-r"></span>
                <span class="dot-y"></span>
                <span class="dot-g"></span>
            </div>
            <div class="code-block">{{ $detail->code }}</div>

        {{-- GAMBAR --}}
        @elseif($detail->gambar)
            <div class="step-image">
                <img src="{{ storage_path('app/public/' . $detail->gambar) }}"
                     alt="Langkah {{ $detail->order }}">
            </div>

        {{-- URL --}}
        @elseif($detail->url)
            <div class="step-body">
                <div class="url-box">
                    <div style="font-size:8.5pt;font-weight:bold;color:#1e40af;margin-bottom:4pt">
                        Referensi / Link
                    </div>
                    <a href="{{ $detail->url }}">{{ $detail->url }}</a>
                </div>
            </div>
        @endif

    </div>
    @endforeach
</div>

{{-- Footer --}}
<div class="pdf-footer">
    <span>TutorialApp · {{ $tutorial->judul }}</span>
    <span>Halaman ini berisi semua langkah (Show &amp; Hide)</span>
</div>

</body>
</html>