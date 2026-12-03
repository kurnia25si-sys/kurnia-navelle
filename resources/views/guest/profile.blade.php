@include('guest.partials.navbar')

<style>
    .profile-page {
        background: #fff8fb;
        min-height: 75vh;
        padding: 65px 20px;
        font-family: Arial, sans-serif;
    }

    .profile-card {
        max-width: 650px;
        margin: auto;
        background: #fff;
        border-radius: 18px;
        padding: 40px;
        box-shadow: 0 8px 30px rgba(180, 100, 140, 0.10);
        border: 1px solid #f8e4ed;
    }

    .profile-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-heading h2 {
        color: #30394b;
        font-family: Georgia, serif;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .profile-heading p {
        color: #999;
        font-size: 14px;
    }

    .profile-avatar {
        width: 155px;
        height: 155px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fce5ef;
        padding: 3px;
    }

    .profile-placeholder {
        width: 155px;
        height: 155px;
        border-radius: 50%;
        background: #fff0f6;
        color: #d95796;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        font-size: 14px;
        border: 5px solid #fce5ef;
    }

    .profile-name {
        color: #30394b;
        font-size: 21px;
        font-weight: bold;
        margin-top: 18px;
        margin-bottom: 5px;
    }

    .profile-email {
        color: #999;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .profile-divider {
        border-top: 1px solid #f2e6ec;
        margin: 25px 0;
    }

    .profile-label {
        color: #30394b;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .profile-input {
        border: 1px solid #eadce3;
        border-radius: 9px;
        padding: 12px;
        width: 100%;
        background: #fffafd;
        font-size: 14px;
    }

    .profile-input:focus {
        outline: none;
        border-color: #d95796;
        box-shadow: 0 0 0 3px rgba(217, 87, 150, .10);
    }

    .profile-hint {
        display: block;
        color: #999;
        font-size: 12px;
        margin-top: 9px;
    }

    .profile-button {
        width: 100%;
        margin-top: 25px;
        padding: 13px;
        border: none;
        border-radius: 9px;
        background: #d95796;
        color: white;
        font-size: 15px;
        font-weight: 600;
        transition: .3s;
    }

    .profile-button:hover {
        background: #c74382;
        transform: translateY(-2px);
    }

    .profile-alert {
        border-radius: 9px;
        font-size: 14px;
        padding: 12px 15px;
        margin-bottom: 20px;
    }

    @media (max-width: 576px) {
        .profile-page {
            padding: 35px 15px;
        }

        .profile-card {
            padding: 25px 20px;
        }
    }
</style>

<section class="profile-page">
    <div class="profile-card">

        <div class="profile-heading">
            <h2>My Profile</h2>
            <p>Kelola informasi dan foto profil akun Navelle kamu.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success profile-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger profile-alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="text-center">

            @if ($user->profile_picture)
                <img
                    src="{{ asset('storage/' . $user->profile_picture) }}"
                    alt="Foto Profil"
                    class="profile-avatar"

            @else
                <div class="profile-placeholder">
                    Belum ada foto
                </div>
            @endif

            <h4 class="profile-name">{{ $user->name }}</h4>
            <p class="profile-email">{{ $user->email }}</p>

        </div>

        <div class="profile-divider"></div>

        <form action="{{ route('profile.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div>
                <label for="profile_picture" class="profile-label">
                    Ganti Foto Profil
                </label>

                <input
                    type="file"
                    name="profile_picture"
                    id="profile_picture"
                    class="profile-input"
                    accept="image/jpeg,image/png"
                    required
                >

                <small class="profile-hint">
                    Pilih gambar JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.
                </small>
            </div>

            <button type="submit" class="profile-button">
                Simpan Perubahan
            </button>

        </form>

    </div>
</section>

@include('guest.partials.footer')
