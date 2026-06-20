<x-guest-layout>
    <div class="auth-title">Buat Akun Baru</div>
    <div class="auth-sub">Daftarkan diri kamu ke perpustakaan</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Nama lengkap kamu..." required
                   class="{{ $errors->get('name') ? 'is-invalid' : '' }}">
            @foreach($errors->get('name') as $error)
                <div class="text-danger mt-1">{{ $error }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="email@example.com" required
                   class="{{ $errors->get('email') ? 'is-invalid' : '' }}">
            @foreach($errors->get('email') as $error)
                <div class="text-danger mt-1">{{ $error }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" placeholder="Min 8 karakter" required
                   class="{{ $errors->get('password') ? 'is-invalid' : '' }}">
            @foreach($errors->get('password') as $error)
                <div class="text-danger mt-1">{{ $error }}</div>
            @endforeach
        </div>

        <div class="mb-4">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn-auth">
            <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
        </button>

        <hr class="auth-divider">

        <div class="text-center">
            <span style="font-size:12px;color:#475569;">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="ms-1 fw-600">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>