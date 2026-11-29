@include('guest.partials.navbar')

<link rel="stylesheet" href="{{ asset('assets-guest/css/navelle-auth.css') }}">

<div class="navelle-auth-page">
    <div class="navelle-auth-card">

        <div class="navelle-auth-logo">Navelle</div>
        <hr class="navelle-auth-divider">

        <h2 class="navelle-auth-title">Lupa Password?</h2>

        <p class="navelle-auth-description">
            Masukkan email akun Navelle untuk mendapatkan link reset password.
        </p>

        @if (session('success'))
            <div class="alert alert-success navelle-auth-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger navelle-auth-alert">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <table class="navelle-auth-table">
                <tr>
                    <td>✉</td>
                    <td>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email Terdaftar"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                    </td>
                </tr>
            </table>

            <button type="submit" class="navelle-auth-button">
                Kirim Link Reset Password
            </button>
        </form>

        <p class="navelle-auth-link">
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </p>

    </div>
</div>

@include('guest.partials.footer')
