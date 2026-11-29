@include('guest.partials.navbar')

<link rel="stylesheet" href="{{ asset('assets-guest/css/navelle-auth.css') }}">

<div class="navelle-auth-page">
    <div class="navelle-auth-card">

        <div class="navelle-auth-logo">Navelle</div>
        <hr class="navelle-auth-divider">

        <h2 class="navelle-auth-title">Reset Password</h2>

        <p class="navelle-auth-description">
            Silakan masukkan password baru untuk akun Navelle.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger navelle-auth-alert">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <table class="navelle-auth-table">
                <tr>
                    <td>🔒</td>
                    <td>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password Baru"
                            autocomplete="new-password"
                            required
                        >
                    </td>
                </tr>

                <tr>
                    <td>🔐</td>
                    <td>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Konfirmasi Password Baru"
                            autocomplete="new-password"
                            required
                        >
                    </td>
                </tr>
            </table>

            <button type="submit" class="navelle-auth-button">
                Simpan Password Baru
            </button>
        </form>

        <p class="navelle-auth-link">
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </p>

    </div>
</div>

@include('guest.partials.footer')
