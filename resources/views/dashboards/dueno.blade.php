<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span class="vet-paw-icon">🐾</span>
                    <h2>Mi Panel</h2>
                </div>
                <span class="vet-role-badge dueno-badge">Dueño</span>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --cream:    #faf6f0;
            --warm-tan: #e8d9c4;
            --bark:     #5c3d2e;
            --bark-mid: #7a5240;
            --leaf:     #3d7a5c;
            --leaf-light: #edf7f2;
            --golden:   #c88b2f;
            --golden-light: #fdf3e3;
            --sky:      #2e5c7a;
            --sky-light: #e8f2f9;
            --text:     #2c2417;
            --muted:    #8a7360;
            --card-shadow: 0 4px 24px rgba(92,61,46,0.10);
            --card-hover:  0 8px 36px rgba(92,61,46,0.18);
        }

        body { background: var(--cream); font-family: 'DM Sans', sans-serif; }

        /* Header */
        .vet-header-bar {
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            border-bottom: 3px solid var(--golden);
        }
        .vet-header-inner {
            max-width: 80rem;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .vet-header-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .vet-paw-icon { font-size: 1.5rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--cream);
            margin: 0;
            letter-spacing: -0.01em;
        }
        .vet-role-badge {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.3rem 0.9rem;
            border-radius: 999px;
        }
        .dueno-badge { background: var(--golden); color: var(--bark); }

        /* Page wrapper */
        .vet-page { padding: 3rem 0; background: var(--cream); min-height: 100vh; }
        .vet-container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }

        /* Welcome */
        .vet-welcome {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 2.5rem;
            padding: 1.5rem 2rem;
            background: white;
            border-radius: 1.25rem;
            border-left: 5px solid var(--golden);
            box-shadow: var(--card-shadow);
        }
        .vet-welcome-avatar {
            width: 52px; height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--golden-light), var(--warm-tan));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; flex-shrink: 0;
        }
        .vet-welcome-text p {
            margin: 0;
            font-size: 0.85rem;
            color: var(--muted);
            letter-spacing: 0.02em;
        }
        .vet-welcome-text strong {
            font-family: 'Fraunces', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text);
            display: block;
            margin-top: 0.15rem;
        }

        /* Cards grid */
        .vet-cards { display: grid; grid-template-columns: repeat(1,1fr); gap: 1.5rem; }
        @media(min-width:768px){ .vet-cards { grid-template-columns: repeat(3,1fr); } }

        .vet-card {
            background: white;
            border-radius: 1.25rem;
            padding: 2rem 1.75rem;
            box-shadow: var(--card-shadow);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            cursor: default;
        }
        .vet-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover);
        }
        .vet-card-accent {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            border-radius: 1.25rem 1.25rem 0 0;
        }
        .accent-sky   { background: linear-gradient(90deg, var(--sky), #5ba3cc); }
        .accent-leaf  { background: linear-gradient(90deg, var(--leaf), #5daa87); }
        .accent-golden{ background: linear-gradient(90deg, var(--golden), #e5a94a); }

        .vet-card-icon {
            width: 52px; height: 52px;
            border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }
        .icon-sky    { background: var(--sky-light);    color: var(--sky); }
        .icon-leaf   { background: var(--leaf-light);   color: var(--leaf); }
        .icon-golden { background: var(--golden-light); color: var(--golden); }

        .vet-card-number {
            font-family: 'Fraunces', serif;
            font-size: 3rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.4rem;
        }
        .num-sky    { color: var(--sky); }
        .num-leaf   { color: var(--leaf); }
        .num-golden { color: var(--golden); }

        .vet-card-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }

        .vet-card-link {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.45rem 1.1rem;
            border-radius: 999px;
            text-decoration: none;
            transition: opacity 0.15s ease;
        }
        .vet-card-link:hover { opacity: 0.8; }
        .link-sky    { background: var(--sky-light);    color: var(--sky); }
        .link-leaf   { background: var(--leaf-light);   color: var(--leaf); }

        /* Decorative dots */
        .vet-card::after {
            content: '···';
            position: absolute;
            bottom: 0.6rem; right: 1rem;
            font-size: 1.2rem;
            letter-spacing: 3px;
            opacity: 0.08;
            color: var(--bark);
        }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            <div class="vet-welcome">
                <div class="vet-welcome-avatar">🐶</div>
                <div class="vet-welcome-text">
                    <p>Bienvenido de vuelta</p>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
            </div>

            <div class="vet-cards">

                {{-- Mascotas --}}
                <div class="vet-card">
                    <div class="vet-card-accent accent-sky"></div>
                    <div class="vet-card-icon icon-sky">🐾</div>
                    <p class="vet-card-number num-sky">{{ $misMascotas }}</p>
                    <p class="vet-card-label">Mascotas registradas</p>
                    <a href="{{ route('dueno.mascotas.index') }}" class="vet-card-link link-sky">
                        Ver mis mascotas →
                    </a>
                </div>

                {{-- Consultas --}}
                <div class="vet-card">
                    <div class="vet-card-accent accent-leaf"></div>
                    <div class="vet-card-icon icon-leaf">📋</div>
                    <p class="vet-card-number num-leaf">{{ $misConsultas }}</p>
                    <p class="vet-card-label">Consultas realizadas</p>
                    <a href="{{ route('dueno.consultas.index') }}" class="vet-card-link link-leaf">
                        Ver mis consultas →
                    </a>
                </div>

                {{-- Pendientes --}}
                <div class="vet-card">
                    <div class="vet-card-accent accent-golden"></div>
                    <div class="vet-card-icon icon-golden">⏳</div>
                    <p class="vet-card-number num-golden">{{ $pendientes }}</p>
                    <p class="vet-card-label">Consultas pendientes</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>