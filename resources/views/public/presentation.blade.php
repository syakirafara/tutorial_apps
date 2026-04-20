<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tutorial->judul }} · TutorialApp</title>

    {{-- Auto refresh setiap 5 detik --}}
    <meta http-equiv="refresh" content="5">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand:      #2563EB;
            --brand-light:#EFF6FF;
            --brand-dark: #1D4ED8;
            --surface:    #ffffff;
            --surface2:   #F8FAFC;
            --surface3:   #F1F5F9;
            --border:     #E2E8F0;
            --text:       #0F172A;
            --text2:      #475569;
            --text3:      #94A3B8;
            --success:    #059669;
            --success-bg: #ECFDF5;
            --font:       'Plus Jakarta Sans', sans-serif;
            --mono:       'DM Mono', monospace;
        }

        body {
            font-family: var(--font);
            background: var(--surface2);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Auto Refresh Bar ── */
        .refresh-bar {
            background: var(--brand-light);
            border-bottom: 1px solid #BFDBFE;
            padding: 9px 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #1E40AF;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .pulse {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--success);
            flex-shrink: 0;
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.4; transform: scale(0.85); }
        }
        .countdown-bar {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .progress-track {
            width: 80px; height: 3px;
            background: #BFDBFE;
            border-radius: 2px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: var(--brand);
            border-radius: 2px;
            animation: countdown 5s linear infinite;
        }
        @keyframes countdown {
            from { width: 100%; }
            to   { width: 0%; }
        }

        /* ── Top Bar ── */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 20px 24px;
        }
        .topbar-inner {
            max-width: 860px;
            margin: 0 auto;
        }
        .matkul-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--brand-light);
            color: var(--brand-dark);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.3px;
            margin-bottom: 10px;
        }
        .tutorial-title {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.6px;
            color: var(--text);
            line-height: 1.3;
            margin-bottom: 8px;
        }
        .tutorial-meta {
            font-size: 13px;
            color: var(--text2);
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .step-counter {
            background: var(--success-bg);
            color: var(--success);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* ── Main Content ── */
        .main {
            max-width: 860px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* ── Step Card ── */
        .step-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 20px;
            animation: fadeUp 0.3s ease both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .step-header {
            padding: 12px 20px;
            border-bottom: 1px solid var(--border);
            background: var(--surface2);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .step-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--brand);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .step-type {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text3);
        }
        .step-body {
            padding: 20px 22px;
            font-size: 15px;
            line-height: 1.8;
            color: var(--text);
        }

        /* ── Tipe: Text ── */
        .step-text p { margin-bottom: 12px; }
        .step-text p:last-child { margin-bottom: 0; }

        /* ── Tipe: Code ── */
        .code-wrap {
            background: #1a1a2e;
            border-radius: 0 0 14px 14px;
            overflow: hidden;
        }
        .code-topbar {
            background: #16213e;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .dot { width: 10px; height: 10px; border-radius: 50%; }
        .copy-btn {
            margin-left: auto;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            color: rgba(255,255,255,.6);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-family: var(--font);
            transition: all .15s;
        }
        .copy-btn:hover { background: rgba(255,255,255,.15); color: white; }
        .step-body.code-body { padding: 0; }
        pre.hljs {
            margin: 0; padding: 18px 20px;
            background: transparent !important;
            font-family: var(--mono);
            font-size: 14px;
            line-height: 1.75;
            overflow-x: auto;
        }

        /* ── Tipe: Gambar ── */
        .step-image {
            padding: 16px 22px 20px;
        }
        .step-image img {
            width: 100%;
            max-height: 480px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        /* ── Tipe: URL ── */
        .url-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            text-decoration: none;
            transition: all .15s;
        }
        .url-card:hover {
            border-color: var(--brand);
            background: var(--brand-light);
        }
        .url-icon {
            width: 38px; height: 38px;
            background: var(--brand-light);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .url-text { overflow: hidden; }
        .url-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 2px;
        }
        .url-href {
            font-size: 12px;
            color: var(--brand);
            font-family: var(--mono);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ── Empty State ── */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }
        .empty-icon {
            width: 64px; height: 64px;
            background: var(--surface3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        /* ── Footer ── */
        .pres-footer {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 24px 40px;
            text-align: center;
            font-size: 12px;
            color: var(--text3);
        }
    </style>
</head>
<body>

{{-- Auto Refresh Bar --}}
<div class="refresh-bar">
    <div class="pulse"></div>
    <span>Halaman ini <strong>auto-refresh</strong> setiap 5 detik untuk menampilkan langkah terbaru</span>
    <div class="countdown-bar">
        <span id="countdownText">5s</span>
        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>
    </div>
</div>

{{-- Tutorial Header --}}
<div class="topbar">
    <div class="topbar-inner">
        <div class="matkul-badge">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
            {{ $tutorial->kode_matkul }} · {{ $tutorial->nama_matkul }}
        </div>

        <h1 class="tutorial-title">{{ $tutorial->judul }}</h1>

        <div class="tutorial-meta">
            <div class="meta-item">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                {{ $tutorial->creator_email }}
            </div>
            <div class="meta-item">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                {{ $tutorial->created_at->format('d M Y') }}
            </div>
            <span class="step-counter">
                {{ $details->count() }} langkah ditampilkan
            </span>
        </div>
    </div>
</div>

{{-- Content --}}
<div class="main">

    @if($details->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none"
                     stroke="var(--text3)" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div style="font-size:16px;font-weight:600;color:var(--text2);margin-bottom:6px">
                Belum ada langkah yang ditampilkan
            </div>
            <div style="font-size:13px;color:var(--text3)">
                Tunggu instruktur mengaktifkan langkah tutorial
            </div>
        </div>

    @else
        @foreach($details as $detail)
        <div class="step-card" style="animation-delay: {{ $loop->index * 0.05 }}s">

            {{-- Step Header --}}
            <div class="step-header">
                <div class="step-num">{{ $detail->order }}</div>
                @php
                    $tipeLabel = 'Text';
                    $tipeColor = 'var(--text3)';
                    if ($detail->code)   { $tipeLabel = 'Code';   $tipeColor = '#7C3AED'; }
                    if ($detail->url)    { $tipeLabel = 'URL';    $tipeColor = '#0369A1'; }
                    if ($detail->gambar) { $tipeLabel = 'Gambar'; $tipeColor = '#059669'; }
                @endphp
                <span class="step-type" style="color:{{ $tipeColor }}">{{ $tipeLabel }}</span>
            </div>

            {{-- TEXT --}}
            @if($detail->text)
                <div class="step-body step-text">
                    {!! nl2br(e($detail->text)) !!}
                </div>

            {{-- CODE --}}
            @elseif($detail->code)
                <div class="step-body code-body">
                    <div class="code-wrap">
                        <div class="code-topbar">
                            <div class="dot" style="background:#FF5F57"></div>
                            <div class="dot" style="background:#FFBD2E"></div>
                            <div class="dot" style="background:#28C840"></div>
                            <button class="copy-btn"
                                    onclick="copyCode(this, `{{ addslashes($detail->code) }}`)">
                                Salin
                            </button>
                        </div>
                        <pre><code class="hljs">{{ $detail->code }}</code></pre>
                    </div>
                </div>

            {{-- GAMBAR --}}
            @elseif($detail->gambar)
                <div class="step-image">
                    <img src="{{ asset('storage/' . $detail->gambar) }}"
                         alt="Langkah {{ $detail->order }}"
                         loading="lazy">
                </div>

            {{-- URL --}}
            @elseif($detail->url)
                <div class="step-body">
                    <a href="{{ $detail->url }}" target="_blank"
                       rel="noopener noreferrer" class="url-card">
                        <div class="url-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                 stroke="var(--brand)" stroke-width="2">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                            </svg>
                        </div>
                        <div class="url-text">
                            <div class="url-label">Buka Referensi</div>
                            <div class="url-href">{{ $detail->url }}</div>
                        </div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                             stroke="var(--text3)" stroke-width="2" style="flex-shrink:0">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15,3 21,3 21,9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                    </a>
                </div>
            @endif

        </div>
        @endforeach
    @endif

</div>

{{-- Footer --}}
<div class="pres-footer">
    <div style="margin-bottom:6px">
        TutorialApp · {{ $tutorial->judul }}
    </div>
    <div>
        Halaman ini auto-refresh · Diakses pukul
        <span id="currentTime"></span>
    </div>
</div>

<script>
// Syntax Highlight semua blok code
document.querySelectorAll('pre code.hljs').forEach(el => {
    hljs.highlightElement(el);
});

// Tombol salin code
function copyCode(btn, code) {
    navigator.clipboard.writeText(code).then(() => {
        btn.textContent = 'Tersalin!';
        btn.style.background = 'rgba(5, 150, 105, .25)';
        btn.style.color = '#34D399';
        setTimeout(() => {
            btn.textContent = 'Salin';
            btn.style.background = '';
            btn.style.color = '';
        }, 2000);
    });
}

// Countdown timer
let seconds = 5;
const countdownEl = document.getElementById('countdownText');
setInterval(() => {
    seconds--;
    if (seconds <= 0) seconds = 5;
    if (countdownEl) countdownEl.textContent = seconds + 's';
}, 1000);

// Jam saat ini
function updateTime() {
    const now = new Date();
    const timeEl = document.getElementById('currentTime');
    if (timeEl) {
        timeEl.textContent = now.toLocaleTimeString('id-ID', {
            hour: '2-digit', minute: '2-digit', second: '2-digit'
        });
    }
}
updateTime();
setInterval(updateTime, 1000);
</script>

</body>
</html>