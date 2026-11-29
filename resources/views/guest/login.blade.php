@include('guest.partials.navbar')

<style>
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100%;
        min-height: 100%;
    }

    body {
        font-family: Arial, sans-serif;
        background: #fff7fb;
    }

    .navelle-login-page,
    .navelle-login-page * {
        box-sizing: border-box;
    }

    .navelle-login-page {
        width: 100%;
        min-height: calc(100vh - 140px);
        padding: 35px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 10% 15%, #fbd4e8, transparent 35%),
            radial-gradient(circle at 90% 85%, #f8c1dc, transparent 35%),
            linear-gradient(135deg, #fff7fb, #fde6f1, #fff5fa);
    }

    .navelle-login-card {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 550px;
        padding: 40px;
        background: rgba(255, 255, 255, .97);
        border: 1px solid #f5b4d1;
        border-radius: 20px;
        box-shadow: 0 12px 35px rgba(219, 83, 148, .16);
    }

    .navelle-logo {
        text-align: center;
        color: #d95796;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 50px;
        font-weight: bold;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .navelle-divider {
        height: 2px;
        background: #f4b2d0;
        border: none;
        margin: 15px 0 25px;
    }

    .navelle-login-title {
        text-align: center;
        color: #253047;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 28px;
    }

    .navelle-login-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 13px;
    }

    .navelle-login-table td:first-child {
        width: 60px;
        min-width: 60px;
        text-align: center;
        color: #df5598;
        font-size: 23px;
        background: #fff0f7;
        border: 1px solid #e0e2e8;
        border-right: none;
        border-radius: 10px 0 0 10px;
    }

    .navelle-login-table td:last-child {
        border: 1px solid #e0e2e8;
        border-radius: 0 10px 10px 0;
        overflow: hidden;
    }

    .navelle-login-table input {
        display: block;
        width: 100%;
        height: 62px;
        padding: 0 18px;
        border: none;
        outline: none;
        font-size: 15px;
        color: #253047;
        background: #fff;
    }

    .navelle-login-table input:focus {
        box-shadow: inset 0 0 0 1px #df5598;
    }

    .navelle-login-table input:-webkit-autofill,
    .navelle-login-table input:-webkit-autofill:hover,
    .navelle-login-table input:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0 1000px #fff inset !important;
        -webkit-text-fill-color: #253047 !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    .navelle-login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin: 10px 0 25px;
        font-size: 14px;
    }

    .navelle-remember {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #30394b;
        cursor: pointer;
    }

    .navelle-remember input {
        accent-color: #df5598;
    }

    .navelle-login-options a,
    .navelle-register a {
        color: #df5598;
        font-weight: 600;
        text-decoration: none;
    }

    .navelle-login-options a:hover,
    .navelle-register a:hover {
        text-decoration: underline;
    }

    .navelle-login-button {
        width: 100%;
        height: 58px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(90deg, #e34e96, #d94d91);
        color: white;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
        transition: .3s;
    }

    .navelle-login-button:hover {
        background: #c93d80;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(217, 77, 145, .2);
    }

    .navelle-or {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 27px 0 20px;
        color: #7b8494;
        font-size: 14px;
        justify-content: center;
    }

    .navelle-or::before,
    .navelle-or::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e0e2e8;
    }

    .navelle-google-button {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 16px;
        text-align: center;
        border: 1px solid #dce0e8;
        border-radius: 11px;
        color: #253047;
        background: white;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
    }

    .navelle-google-button:hover {
        background: #fff4f9;
        border-color: #e18ab6;
        color: #d94d91;
    }

    .navelle-google-icon {
        font-size: 21px;
        font-weight: bold;
        color: #4285f4;
    }

    .navelle-register {
        text-align: center;
        margin: 28px 0 0;
        color: #697386;
        font-size: 14px;
    }

    .navelle-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border-radius: 8px;
        font-size: 14px;
    }

    @media (max-width: 576px) {
        .navelle-login-page {
            min-height: calc(100vh - 160px);
            padding: 30px 15px;
        }

        .navelle-login-card {
            padding: 28px 22px;
        }

        .navelle-logo {
            font-size: 42px;
        }

        .navelle-login-title {
            font-size: 26px;
        }

        .navelle-login-options {
            font-size: 12px;
        }
    }
</style>

<div class="navelle-login-page">
    <div class="navelle-login-card">

        <div class="navelle-logo">Navelle</div>

        <hr class="navelle-divider">

        <h2 class="navelle-login-title">Login</h2>

        @if (session('success'))
            <div class="alert alert-success navelle-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger navelle-alert">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <table class="navelle-login-table">
                <tr>
                    <td>✉</td>
                    <td>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            autocomplete="username"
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
                            autocomplete="current-password"
                            required
                        >
                    </td>
                </tr>
            </table>

            <div class="navelle-login-options">
                <label class="navelle-remember">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >
                    Ingat Saya
                </label>

                <a href="{{ route('password.request') }}">
                    Lupa Password?
                </a>
            </div>

            <button type="submit" class="navelle-login-button">
                Login
            </button>
        </form>

        <div class="navelle-or">
            atau login dengan
        </div>

        <a href="{{ route('redirect.google') }}"
           class="navelle-google-button">
            <span class="navelle-google-icon">G</span>
            Login dengan Google
        </a>

        <p class="navelle-register">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
        </p>

    </div>
</div>

@include('guest.partials.footer')
