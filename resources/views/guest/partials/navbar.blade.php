<nav class="navelle-navbar">
    <a href="/" class="navelle-brand">Navelle</a>

    <div class="navelle-nav-links">
        <a href="/">Home</a>
        <a href="/contact">Contact Us</a>

        @auth
            <span class="navelle-user">
                {{ auth()->user()->name }}
                ({{ ucfirst(auth()->user()->role) }})
            </span>
            <a href="{{ route('profile.edit') }}">Profil Saya</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="navelle-logout">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>

<style>
    .navelle-navbar,
    .navelle-navbar * {
        box-sizing: border-box;
    }

    .navelle-navbar {
        width: 100%;
        min-height: 70px;
        padding: 12px 6%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        border-bottom: 2px solid #f8c5dc;
        box-shadow: 0 2px 10px rgba(200, 100, 145, .07);
        font-family: Arial, sans-serif;
    }

    .navelle-brand {
        color: #d95796;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 30px;
        font-weight: bold;
        text-decoration: none;
        letter-spacing: 1px;
    }

    .navelle-nav-links {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .navelle-nav-links a,
    .navelle-logout {
        color: #30394b;
        font-size: 14px;
        text-decoration: none;
        transition: .3s;
    }

    .navelle-nav-links a:hover,
    .navelle-logout:hover {
        color: #d95796;
    }

    .navelle-user {
        color: #d95796;
        font-size: 14px;
        font-weight: 600;
    }

    .navelle-nav-links form {
        margin: 0;
    }

    .navelle-logout {
        padding: 0;
        border: none;
        background: transparent;
        cursor: pointer;
    }

    @media (max-width: 576px) {
        .navelle-navbar {
            flex-direction: column;
            gap: 12px;
            padding: 15px 20px;
        }

        .navelle-nav-links {
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }
    }
</style>
