<nav x-data="{ open: false }" class="vet-nav">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700&family=DM+Sans:wght@400;500;600&display=swap');

        :root {
            --cream:        #faf6f0;
            --warm-tan:     #e8d9c4;
            --bark:         #5c3d2e;
            --bark-mid:     #7a5240;
            --leaf:         #3d7a5c;
            --leaf-light:   #edf7f2;
            --leaf-mid:     #4a9a76;
            --golden:       #c88b2f;
            --golden-light: #fdf3e3;
            --text:         #2c2417;
            --muted:        #8a7360;
        }

        /* ── NAV SHELL ── */
        .vet-nav {
            background: var(--bark);
            border-bottom: 3px solid var(--golden);
            position: relative; z-index: 40;
            font-family: 'DM Sans', sans-serif;
        }

        .vet-nav-inner {
            max-width: 80rem; margin: 0 auto;
            padding: 0 1.5rem;
            display: flex; align-items: center;
            justify-content: space-between;
            height: 60px;
        }

        /* ── LEFT: BRAND + LINKS ── */
        .vet-nav-left { display: flex; align-items: center; gap: 0; }

        .vet-brand {
            display: flex; align-items: center; gap: 0.6rem;
            text-decoration: none; margin-right: 2rem; flex-shrink: 0;
        }
        .vet-brand-icon {
            width: 32px; height: 32px; border-radius: 0.5rem;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center; font-size: 1rem;
        }
        .vet-brand-name {
            font-family: 'Fraunces', serif;
            font-size: 1.15rem; font-weight: 700;
            color: var(--cream); letter-spacing: -0.01em;
        }

        /* Desktop nav links */
        .vet-nav-links {
            display: none; align-items: center; gap: 0.25rem;
        }
        @media(min-width: 640px) { .vet-nav-links { display: flex; } }

        .vet-nav-link {
            font-size: 0.82rem; font-weight: 500;
            color: rgba(250,246,240,0.65);
            text-decoration: none; padding: 0.45rem 0.85rem; border-radius: 0.5rem;
            transition: all 0.15s; white-space: nowrap;
            display: flex; align-items: center; gap: 0.4rem;
        }
        .vet-nav-link:hover {
            color: var(--cream); background: rgba(255,255,255,0.1);
        }
        .vet-nav-link.active {
            color: var(--cream); background: rgba(255,255,255,0.15);
            font-weight: 600;
        }
        .vet-nav-link.active::after {
            content: '';
            position: absolute; bottom: -3px; left: 0; right: 0;
            height: 3px; background: var(--golden); border-radius: 2px 2px 0 0;
        }
        /* Wrapper for each link to allow ::after positioning */
        .vet-nav-link-wrap { position: relative; }

        /* ── RIGHT: USER DROPDOWN ── */
        .vet-nav-right {
            display: none; align-items: center;
        }
        @media(min-width: 640px) { .vet-nav-right { display: flex; } }

        /* Role badge */
        .vet-role-badge {
            font-size: 0.62rem; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; padding: 0.2rem 0.55rem; border-radius: 999px;
            margin-right: 0.75rem; flex-shrink: 0;
        }
        .badge-dueno    { background: rgba(200,139,47,0.2);  color: #f0c060; }
        .badge-vet      { background: rgba(74,154,118,0.2);  color: #6dcea4; }
        .badge-admin    { background: rgba(77,166,220,0.2);  color: #7dc8f0; }

        /* Dropdown trigger */
        .vet-user-btn {
            display: flex; align-items: center; gap: 0.55rem;
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18);
            border-radius: 999px; padding: 0.35rem 0.85rem 0.35rem 0.45rem;
            cursor: pointer; transition: background 0.15s;
        }
        .vet-user-btn:hover { background: rgba(255,255,255,0.18); }
        .vet-user-avatar {
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--golden-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 700; color: var(--bark); flex-shrink: 0;
        }
        .vet-user-name {
            font-size: 0.82rem; font-weight: 600;
            color: var(--cream); max-width: 130px;
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .vet-user-chevron {
            color: rgba(250,246,240,0.5);
            transition: transform 0.2s;
        }
        [x-data] .vet-user-btn svg { transition: transform 0.2s; }

        /* Dropdown menu */
        .vet-dropdown {
            position: absolute; top: calc(100% + 0.5rem); right: 0;
            width: 200px; background: white; border-radius: 0.9rem;
            box-shadow: 0 8px 32px rgba(92,61,46,0.18);
            border: 1px solid var(--warm-tan);
            overflow: hidden; z-index: 50;
        }
        .vet-dropdown-header {
            padding: 0.85rem 1rem;
            background: var(--golden-light);
            border-bottom: 1px solid var(--warm-tan);
        }
        .vet-dropdown-name {
            font-weight: 700; font-size: 0.85rem; color: var(--text);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .vet-dropdown-email {
            font-size: 0.72rem; color: var(--muted);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 0.1rem;
        }
        .vet-dropdown-item {
            display: flex; align-items: center; gap: 0.6rem;
            padding: 0.7rem 1rem; font-size: 0.85rem; font-weight: 500;
            color: var(--text); text-decoration: none;
            transition: background 0.12s; cursor: pointer;
            border: none; background: none; width: 100%; text-align: left;
            font-family: 'DM Sans', sans-serif;
        }
        .vet-dropdown-item:hover { background: var(--cream); }
        .vet-dropdown-divider { height: 1px; background: var(--warm-tan); margin: 0.25rem 0; }
        .vet-dropdown-item.danger { color: #b84040; }
        .vet-dropdown-item.danger:hover { background: #fdeaea; }

        /* ── HAMBURGER ── */
        .vet-hamburger {
            display: flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 0.5rem;
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
            cursor: pointer; transition: background 0.15s;
        }
        .vet-hamburger:hover { background: rgba(255,255,255,0.18); }
        @media(min-width: 640px) { .vet-hamburger { display: none; } }

        /* ── MOBILE MENU ── */
        .vet-mobile-menu {
            background: var(--bark-mid);
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        @media(min-width: 640px) { .vet-mobile-menu { display: none !important; } }

        .vet-mobile-links { padding: 0.75rem 1rem; display: flex; flex-direction: column; gap: 0.2rem; }

        .vet-mobile-link {
            display: flex; align-items: center; gap: 0.6rem;
            font-size: 0.9rem; font-weight: 500;
            color: rgba(250,246,240,0.75); text-decoration: none;
            padding: 0.65rem 0.85rem; border-radius: 0.6rem; transition: all 0.15s;
        }
        .vet-mobile-link:hover { color: var(--cream); background: rgba(255,255,255,0.1); }
        .vet-mobile-link.active { color: var(--cream); background: rgba(255,255,255,0.15); font-weight: 600; }

        .vet-mobile-user {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 1rem;
        }
        .vet-mobile-user-info {
            display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;
        }
        .vet-mobile-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--golden-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; font-weight: 700; color: var(--bark); flex-shrink: 0;
        }
        .vet-mobile-username { font-size: 0.9rem; font-weight: 600; color: var(--cream); }
        .vet-mobile-email { font-size: 0.75rem; color: rgba(250,246,240,0.55); }
        .vet-mobile-actions { display: flex; flex-direction: column; gap: 0.2rem; }
        .vet-mobile-action {
            display: flex; align-items: center; gap: 0.55rem;
            font-size: 0.85rem; font-weight: 500; color: rgba(250,246,240,0.7);
            text-decoration: none; padding: 0.55rem 0.85rem; border-radius: 0.6rem;
            transition: all 0.15s; background: none; border: none; cursor: pointer;
            font-family: 'DM Sans', sans-serif; width: 100%; text-align: left;
        }
        .vet-mobile-action:hover { color: var(--cream); background: rgba(255,255,255,0.1); }
        .vet-mobile-action.danger { color: rgba(248,130,130,0.85); }
        .vet-mobile-action.danger:hover { background: rgba(184,64,64,0.2); color: #f88282; }
    </style>

    @php
        $role      = auth()->user()->role;
        $initials  = strtoupper(substr(auth()->user()->name, 0, 1));
        $badgeClass = match($role) {
            'admin'       => 'badge-admin',
            'veterinario' => 'badge-vet',
            default       => 'badge-dueno',
        };
        $badgeLabel = match($role) {
            'admin'       => 'Admin',
            'veterinario' => 'Vet',
            default       => 'Dueño',
        };
        $navLinks = match($role) {
            'admin' => [
                ['href' => route('admin.dashboard'),        'label' => '🏠 Dashboard',    'pattern' => 'admin.dashboard'],
                ['href' => route('veterinarios.index'),     'label' => '👨‍⚕️ Veterinarios', 'pattern' => 'veterinarios*'],
                ['href' => route('admin.consultas.index'),  'label' => '📋 Consultas',     'pattern' => 'admin.consultas*'],
            ],
            'veterinario' => [
                ['href' => route('veterinario.dashboard'),          'label' => '🏠 Dashboard',    'pattern' => 'veterinario.dashboard'],
                ['href' => route('veterinario.consultas.index'),    'label' => '📋 Mis Consultas','pattern' => 'veterinario.consultas*'],
            ],
            default => [
                ['href' => route('dueno.dashboard'),        'label' => '🏠 Dashboard',     'pattern' => 'dueno.dashboard'],
                ['href' => route('dueno.mascotas.index'),   'label' => '🐾 Mis Mascotas',  'pattern' => 'dueno.mascotas*'],
                ['href' => route('dueno.consultas.index'),  'label' => '📋 Mis Consultas', 'pattern' => 'dueno.consultas*'],
            ],
        };
    @endphp

    {{-- ── DESKTOP ── --}}
    <div class="vet-nav-inner">

        {{-- Left: Brand + Links --}}
        <div class="vet-nav-left">
            <a href="{{ route('dashboard') }}" class="vet-brand">
                <div class="vet-brand-icon">🐾</div>
                <span class="vet-brand-name">VetCare</span>
            </a>
            <div class="vet-nav-links">
                @foreach($navLinks as $link)
                    <div class="vet-nav-link-wrap">
                        <a href="{{ $link['href'] }}"
                           class="vet-nav-link {{ request()->routeIs($link['pattern']) ? 'active' : '' }}">
                            {{ $link['label'] }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Right: Role badge + User dropdown --}}
        <div class="vet-nav-right">
            <span class="vet-role-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>

            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="vet-user-btn">
                    <div class="vet-user-avatar">{{ $initials }}</div>
                    <span class="vet-user-name">{{ Auth::user()->name }}</span>
                    <svg class="vet-user-chevron" :style="open ? 'transform:rotate(180deg)' : ''"
                         width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div x-show="open" x-cloak
                     @click.outside="open = false"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="vet-dropdown" style="transform-origin: top right;">

                    <div class="vet-dropdown-header">
                        <div class="vet-dropdown-name">{{ Auth::user()->name }}</div>
                        <div class="vet-dropdown-email">{{ Auth::user()->email }}</div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="vet-dropdown-item">
                        👤 Mi perfil
                    </a>

                    <div class="vet-dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="vet-dropdown-item danger"
                                onclick="event.preventDefault(); this.closest('form').submit()">
                            🚪 Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Hamburger --}}
        <button @click="open = !open" class="vet-hamburger">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(250,246,240,0.85)" stroke-width="2" stroke-linecap="round">
                <path :class="{'hidden': open, 'block': !open}" class="block" d="M4 6h16M4 12h16M4 18h16"/>
                <path :class="{'hidden': !open, 'block': open}" class="hidden" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- ── MOBILE MENU ── --}}
    <div :class="{'block': open, 'hidden': !open}" class="vet-mobile-menu hidden">

        <div class="vet-mobile-links">
            @foreach($navLinks as $link)
                <a href="{{ $link['href'] }}"
                   class="vet-mobile-link {{ request()->routeIs($link['pattern']) ? 'active' : '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="vet-mobile-user">
            <div class="vet-mobile-user-info">
                <div class="vet-mobile-avatar">{{ $initials }}</div>
                <div>
                    <div class="vet-mobile-username">{{ Auth::user()->name }}</div>
                    <div class="vet-mobile-email">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="vet-mobile-actions">
                <a href="{{ route('profile.edit') }}" class="vet-mobile-action">
                    👤 Mi perfil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="vet-mobile-action danger"
                            onclick="event.preventDefault(); this.closest('form').submit()">
                        🚪 Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>