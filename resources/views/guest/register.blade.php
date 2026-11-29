@include('guest.partials.navbar')

<link rel="stylesheet" href="{{ asset('assets-guest/css/navelle-auth.css') }}">

<div class="navelle-auth-page">
    <div class="navelle-auth-card">

        <div class="navelle-auth-logo">Navelle</div>
        <hr class="navelle-auth-divider">

        <h2 class="navelle-auth-title">Daftar Akun</h2>

        <p class="navelle-auth-description">
            Buat akun untuk mulai berbelanja di Navelle.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger navelle-auth-alert">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <table class="navelle-auth-table">
                <tr>
                    <td>👤</td>
                    <td>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Nama Lengkap"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                        >
                    </td>
                </tr>

                <tr>
                    <td>✉</td>
                    <td>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                    </td>
                </tr>

                <tr>
                    <td>🔒</td>
                    <td>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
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
                            placeholder="Konfirmasi Password"
                            autocomplete="new-password"
                            required
                        >
                    </td>
                </tr>
            </table>

            <button type="submit" class="navelle-auth-button">
                Daftar
            </button>
        </form>

        <p class="navelle-auth-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>

    </div>
</div>

@include('guest.partials.footer')
