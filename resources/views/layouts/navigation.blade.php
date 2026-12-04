<header class="topbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-mark">E</span>
        <span>EduFlow</span>
    </a>

    <div class="topbar-actions">
        <a href="{{ route('dashboard') }}" class="topbar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <button type="button" class="topbar-btn"
            x-data="{ theme: document.documentElement.dataset.theme }"
            :title="theme === 'dark' ? 'Ganti ke tema terang' : 'Ganti ke tema gelap'"
            @click="
                theme = theme === 'dark' ? 'light' : 'dark';
                document.documentElement.dataset.theme = theme;
                try { localStorage.setItem('eduflow-theme', theme) } catch (e) {}
            ">
            <span x-text="theme === 'dark' ? '☀' : '☾'"></span>
        </button>

        <div class="user-menu" x-data="{ open: false }" @click.outside="open = false">
            <button type="button" class="user-chip" @click="open = !open">
                <span class="avatar">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                <span class="user-chip-name">{{ Auth::user()->name }}</span>
            </button>

            <div class="user-dropdown" x-show="open" x-transition style="display: none;">
                <p class="menu-email">{{ Auth::user()->email }}</p>

                <a href="{{ route('profile.edit') }}" class="menu-link">Profil</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="menu-link">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</header>