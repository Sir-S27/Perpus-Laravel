<x-guest-layout>
    <div class="auth-title">Selamat Datang Kembali!</div>
    <div class="auth-sub">Masuk ke akun perpustakaan kamu</div>

    <x-auth-session-status class="alert-info mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="email@example.com" required autofocus
                   class="{{ $errors->get('email') ? 'is-invalid' : '' }}">
            @foreach($errors->get('email') as $error)
                <div class="text-danger mt-1">{{ $error }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required
                   class="{{ $errors->get('password') ? 'is-invalid' : '' }}">
            @foreach($errors->get('password') as $error)
                <div class="text-danger mt-1">{{ $error }}</div>
            @endforeach
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <label class="d-flex align-items-center gap-2 mb-0" style="cursor:pointer;">
                <input type="checkbox" name="remember">
                <span style="font-size:12px;color:#64748b;">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn-auth">
            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
        </button>

        <hr class="auth-divider">

        <div class="text-center">
            <span style="font-size:12px;color:#475569;">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="ms-1 fw-600">Daftar sekarang</a>
        </div>
    </form>
</x-guest-layout>