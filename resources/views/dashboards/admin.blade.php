<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span class="vet-paw-icon">⚙️</span>
                    <h2>Administración</h2>
                </div>
                <span class="vet-role-badge admin-badge">Admin</span>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --bg:          #16202a;
            --surface:     #1e2d3d;
            --surface-alt: #243447;
            --border:      #2e4258;
            --sky:         #4da6dc;
            --sky-glow:    rgba(77,166,220,0.15);
            --leaf:        #42c48e;
            --leaf-glow:   rgba(66,196,142,0.15);
            --golden:      #f0a940;
            --golden-glow: rgba(240,169,64,0.15);
            --text:        #dce8f5;
            --muted:       #6b8ba4;
            --card-shadow: 0 4px 24px rgba(0,0,0,0.35);
            --card-hover:  0 8px 40px rgba(0,0,0,0.5);
        }

        body { background: var(--bg); font-family: 'DM Sans', sans-serif; }

        .vet-header-bar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }
        .vet-header-inner {
            max-width: 80rem; margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .vet-header-title { display: flex; align-items: center; gap: 0.75rem; }
        .vet-paw-icon { font-size: 1.4rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem; font-weight: 700;
            color: var(--text); margin: 0;
        }
        .vet-role-badge {
            font-size: 0.7rem; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.3rem 0.9rem; border-radius: 999px;
        }
        .admin-badge { background: var(--sky-glow); color: var(--sky); border: 1px solid var(--sky); }

        .vet-page { padding: 3rem 0; min-height: 100vh; background: var(--bg); }
        .vet-container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }

        /* Welcome */
        .vet-welcome {
            display: flex; align-items: center; gap: 1.25rem;
            margin-bottom: 2.5rem;
            padding: 1.5rem 2rem;
            background: var(--surface);
            border-radius: 1.25rem;
            border: 1px solid var(--border);
            border-left: 4px solid var(--sky);
            box-shadow: var(--card-shadow);
        }
        .vet-welcome-avatar {
            width: 52px; height: 52px; border-radius: 50%;
            background: var(--sky-glow);
            border: 1px solid var(--sky);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; flex-shrink: 0;
        }
        .vet-welcome-text p { margin: 0; font-size: 0.85rem; color: var(--muted); }
        .vet-welcome-text strong {
            font-family: 'Fraunces', serif;
            font-size: 1.25rem; font-weight: 700;
            color: var(--text); display: block; margin-top: 0.15rem;
        }

        /* Cards */
        .vet-cards { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media(min-width:768px){ .vet-cards { grid-template-columns: repeat(3,1fr); } }

        .vet-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            padding: 2rem 1.75rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .vet-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover);
        }
        .vet-card.card-sky:hover   { border-color: var(--sky); }
        .vet-card.card-leaf:hover  { border-color: var(--leaf); }
        .vet-card.card-golden:hover{ border-color: var(--golden); }

        /* Glow blob */
        .vet-card-glow {
            position: absolute;
            top: -30px; right: -30px;
            width: 120px; height: 120px;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.6;
        }
        .glow-sky    { background: var(--sky); }
        .glow-leaf   { background: var(--leaf); }
        .glow-golden { background: var(--golden); }

        .vet-card-icon {
            width: 52px; height: 52px; border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin: 0 auto 1rem;
            position: relative; z-index: 1;
        }
        .icon-sky    { background: var(--sky-glow);    border: 1px solid var(--sky); }
        .icon-leaf   { background: var(--leaf-glow);   border: 1px solid var(--leaf); }
        .icon-golden { background: var(--golden-glow); border: 1px solid var(--golden); }

        .vet-card-number {
            font-family: 'Fraunces', serif;
            font-size: 3rem; font-weight: 700; line-height: 1;
            margin-bottom: 0.4rem;
            position: relative; z-index: 1;
        }
        .num-sky    { color: var(--sky); }
        .num-leaf   { color: var(--leaf); }
        .num-golden { color: var(--golden); }

        .vet-card-label {
            font-size: 0.8rem; font-weight: 500; color: var(--muted);
            letter-spacing: 0.05em; text-transform: uppercase;
            margin-bottom: 1.25rem;
            position: relative; z-index: 1;
        }

        .vet-card-link {
            display: inline-flex; align-items: center; gap: 0.35rem;
            font-size: 0.8rem; font-weight: 600;
            padding: 0.45rem 1.1rem; border-radius: 999px;
            text-decoration: none; border: 1px solid;
            transition: background 0.15s ease;
            position: relative; z-index: 1;
        }
        .link-sky    { border-color: var(--sky);  color: var(--sky);  background: transparent; }
        .link-sky:hover  { background: var(--sky-glow); }
        .link-leaf   { border-color: var(--leaf); color: var(--leaf); background: transparent; }
        .link-leaf:hover { background: var(--leaf-glow); }

        /* Divider line */
        .vet-section-title {
            font-family: 'Fraunces', serif;
            font-size: 0.75rem; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--muted);
            margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 0.75rem;
        }
        .vet-section-title::after {
            content: ''; flex: 1;
            height: 1px; background: var(--border);
        }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            <div class="vet-welcome">
                <div class="vet-welcome-avatar">⚙️</div>
                <div class="vet-welcome-text">
                    <p>Panel de administración</p>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
            </div>

            <p class="vet-section-title">Resumen general</p>

            <div class="vet-cards">

                {{-- Veterinarios --}}
                <div class="vet-card card-sky">
                    <div class="vet-card-glow glow-sky"></div>
                    <div class="vet-card-icon icon-sky">👨‍⚕️</div>
                    <p class="vet-card-number num-sky">{{ $totalVeterinarios }}</p>
                    <p class="vet-card-label">Veterinarios registrados</p>
                    <a href="{{ route('veterinarios.index') }}" class="vet-card-link link-sky">
                        Ver todos →
                    </a>
                </div>

                {{-- Consultas totales --}}
                <div class="vet-card card-leaf">
                    <div class="vet-card-glow glow-leaf"></div>
                    <div class="vet-card-icon icon-leaf">📂</div>
                    <p class="vet-card-number num-leaf">{{ $totalConsultas }}</p>
                    <p class="vet-card-label">Consultas totales</p>
                    <a href="{{ route('admin.consultas.index') }}" class="vet-card-link link-leaf">
                        Ver todas →
                    </a>
                </div>

                {{-- Pendientes --}}
                <div class="vet-card card-golden">
                    <div class="vet-card-glow glow-golden"></div>
                    <div class="vet-card-icon icon-golden">🔔</div>
                    <p class="vet-card-number num-golden">{{ $consultasPendientes }}</p>
                    <p class="vet-card-label">Consultas pendientes</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>