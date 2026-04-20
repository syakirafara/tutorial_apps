<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · TutorialApp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="login-page">
    <div class="login-card">

        {{-- Logo --}}
        <div class="d-flex align-items-center gap-2 mb-4">
            <div class="brand-icon" style="width:38px;height:38px;border-radius:11px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
            </div>
            <span style="font-size:18px;font-weight:700;letter-spacing:-.3px">TutorialApp</span>
        </div>

        <h1 style="font-size:22px;font-weight:700;letter-spacing:-.4px;margin-bottom:4px">Selamat datang</h1>
        <p style="font-size:13px;color:var(--text2);margin-bottom:24px">Masuk menggunakan akun terdaftar</p>

        @if(session('error'))
        <div class="alert-custom alert-danger-custom mb-3">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
        @endif

        <div class="alert-custom alert-info-custom mb-4">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>Autentikasi dilakukan melalui webservice eksternal. Token akan disimpan di session.</span>
        </div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label-custom d-block mb-1">Email</label>
                <input type="email"
                       name="email"
                       class="form-input-custom"
                       value="{{ old('email') }}"
                       placeholder="masukkan email kamu"
                       required autofocus>
                @error('email')
                    <div style="font-size:12px;color:var(--danger);margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label-custom d-block mb-1">Password</label>
                <input type="password"
                       name="password"
                       class="form-input-custom"
                       placeholder="masukkan password"
                       required>
                @error('password')
                    <div style="font-size:12px;color:var(--danger);margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-brand w-100 justify-content-center"
                    style="padding:11px;font-size:14px">
                Masuk ke Aplikasi
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
            </button>
        </form>

    </div>
</div>
</body>
</html>