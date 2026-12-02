
@php
    $user = auth()->user();

    $userName = $user->name ?? 'Pengguna';
    $userEmail = $user->email ?? '-';
    $initial = strtoupper(mb_substr($userName, 0, 1));

    $isAdmin = $user && $user->isAdmin();

    // Sapaan berdasarkan role pengguna
    $greetingName = $isAdmin
        ? 'Admin'
        : ($user->umkm ? "{$userName} ({$user->umkm->name})" : $userName);

    $roleLabel = $isAdmin
        ? __('Administrator')
        : __('Pelaku UMKM');

    $roleClass = $isAdmin
        ? 'role-admin'
        : 'role-umkm';
@endphp

<header class="top-navbar">

    {{-- BAGIAN KIRI --}}
    <div class="navbar-left">

        <button
            type="button"
            class="menu-toggle"
            id="sidebarToggle"
            aria-label="Buka atau tutup sidebar"
        >
            <i class="bi bi-list"></i>
        </button>

        <div class="navbar-greeting">
            <h5 class="mb-0">
                {{ __('Selamat Datang') }}, {{ $greetingName }}!
            </h5>

            <small>
                {{ $isAdmin
                    ? __('Pantau dan kelola seluruh aktivitas UMKMHub.')
                    : __('Kelola usaha dan kembangkan bisnismu.') }}
            </small>
        </div>

    </div>


    {{-- BAGIAN KANAN --}}
    <div class="navbar-right">

        {{-- TANGGAL --}}
        <div class="date-info d-none d-md-flex">
            <i class="bi bi-calendar3"></i>
            <span id="currentDate"></span>
        </div>


                <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('lang.switch', 'id') }}" class="btn {{ app()->getLocale() === 'id' ? 'btn-dark' : 'btn-outline-secondary' }}">ID</a>
            <a href="{{ route('lang.switch', 'en') }}" class="btn {{ app()->getLocale() === 'en' ? 'btn-dark' : 'btn-outline-secondary' }}">EN</a>
        </div>

        {{-- PROFIL PENGGUNA --}}
        <div class="dropdown">

            <button
                type="button"
                class="profile-button dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <div class="profile-avatar">
                    {{ $initial }}
                </div>

                <span class="profile-name d-none d-md-inline">
                    {{ $userName }}
                </span>
            </button>


            {{-- DROPDOWN MENU --}}
            <ul class="dropdown-menu dropdown-menu-end profile-dropdown">

                <li class="profile-dropdown-header">

                    <div class="profile-dropdown-user">
                        <div class="profile-avatar profile-avatar-large">
                            {{ $initial }}
                        </div>

                        <div class="profile-user-info">
                            <strong>{{ $userName }}</strong>
                            <small>{{ $userEmail }}</small>
                        </div>
                    </div>

                    <span class="role-badge {{ $roleClass }}">
                        {{ $roleLabel }}
                    </span>

                    @if (!$isAdmin && $user->umkm)
                        <div class="profile-business">
                            <i class="bi bi-shop me-1"></i>
                            {{ $user->umkm->name }}
                        </div>
                    @endif

                </li>


                <li>
                    <hr class="dropdown-divider">
                </li>


                                @if (!$isAdmin)
                    <li><hr class="dropdown-divider"></li>
                    <li class="px-3 py-1"><small class="text-muted fw-bold">DAFTAR USAHA UMKM</small></li>
                    @php
                        $allUmkms = $user->umkms->isNotEmpty() ? $user->umkms : ($user->umkm ? collect([$user->umkm]) : collect());
                    @endphp
                    @foreach($allUmkms as $uItem)
                        <li>
                            <form action="{{ route('umkm.switch', $uItem->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex justify-content-between align-items-center small">
                                    <span>{{ $uItem->name }}</span>
                                    @if($user->umkm_id === $uItem->id)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $uItem->status }}</span>
                                    @endif
                                </button>
                            </form>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('umkm.create') }}" class="dropdown-item small text-primary fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> {{ __('Tambah Usaha Baru') }}
                        </a>
                    </li>
                @endif

                {{-- LOGOUT --}}
                <li>
                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="m-0"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="dropdown-item logout-item"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            <span>{{ __('Keluar dari Akun') }}</span>
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

</header>


<style>
    .top-navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        width: 100%;
    }

    .navbar-left,
    .navbar-right {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .navbar-greeting h5 {
        color: #394b3d;
        font-size: 16px;
        font-weight: 700;
    }

    .navbar-greeting small {
        color: #92928a;
        font-size: 12px;
    }

    .menu-toggle {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 10px;
        background: #f0eee7;
        color: #536d52;
        font-size: 23px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: .2s ease;
    }

    .menu-toggle:hover {
        background: #e4e9df;
        color: #394b3d;
    }

    .date-info {
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        background: #f3f1eb;
        color: #746b5c;
        border-radius: 9px;
        font-size: 12px;
    }

    .profile-button {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #eeece6;
        border-radius: 30px;
        padding: 5px 12px 5px 5px;
        background: #fff;
        color: #394b3d;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .profile-button:hover {
        background: #f8f7f3;
        border-color: #dce3d8;
    }

    .profile-button::after {
        margin-left: 4px;
    }

    .profile-avatar {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 50%;
        background: #e6ede3;
        color: #4d704f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }

    .profile-dropdown {
        min-width: 255px;
        margin-top: 10px !important;
        padding: 8px;
        border: 1px solid #eeece6;
        border-radius: 13px;
        box-shadow: 0 8px 25px rgba(40, 50, 35, .10);
    }

    .profile-dropdown-header {
        padding: 12px;
    }

    .profile-dropdown-user {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .profile-avatar-large {
        width: 42px;
        height: 42px;
        min-width: 42px;
        font-size: 17px;
    }

    .profile-user-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .profile-user-info strong {
        color: #394b3d;
        font-size: 13px;
    }

    .profile-user-info small {
        color: #99988f;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .role-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .role-admin {
        background: #eeeae1;
        color: #786748;
    }

    .role-umkm {
        background: #e7f0e5;
        color: #4e7650;
    }

    .profile-business {
        color: #77776e;
        font-size: 11px;
        margin-top: 10px;
    }

    .logout-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 13px;
    }

    .logout-item:hover {
        background: #f9eeeb;
        color: #b65d50;
    }

    @media (max-width: 767px) {
        .navbar-left,
        .navbar-right {
            gap: 10px;
        }

        .navbar-greeting h5 {
            font-size: 14px;
        }

        .navbar-greeting small {
            font-size: 10px;
        }

        .menu-toggle {
            width: 36px;
            height: 36px;
        }
    }
</style>