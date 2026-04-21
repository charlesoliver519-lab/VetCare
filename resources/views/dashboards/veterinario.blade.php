<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span class="vet-paw-icon">🩺</span>
                    <h2>Panel Veterinario</h2>
                </div>
                <span class="vet-role-badge vet-badge">Veterinario</span>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --cream:    #f4f8f7;
            --bark:     #1d4035;
            --bark-mid: #2d6055;
            --leaf:     #2d7a5e;
            --leaf-light: #e5f4ee;
            --leaf-mid:  #3ea07a;
            --golden:   #c88b2f;
            --golden-light: #fdf3e3;
            --sky:      #2e5c7a;
            --sky-light: #e8f2f9;
            --danger:   #b84040;
            --danger-light: #fdeaea;
            --text:     #12261f;
            --muted:    #5a7a6e;
            --card-shadow: 0 4px 24px rgba(29,64,53,0.09);
            --card-hover:  0 8px 36px rgba(29,64,53,0.18);
        }

        body { background: var(--cream); font-family: 'DM Sans', sans-serif; }

        .vet-header-bar {
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            border-bottom: 3px solid var(--leaf-mid);
        }
        .vet-header-inner {
            max-width: 80rem; margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .vet-header-title { display: flex; align-items: center; gap: 0.75rem; }
        .vet-paw-icon { font-size: 1.5rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem; font-weight: 700;
            color: #e8f4ef; margin: 0;
        }
        .vet-role-badge {
            font-size: 0.7rem; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.3rem 0.9rem; border-radius: 999px;
        }
        .vet-badge { background: var(--leaf-mid); color: white; }

        .vet-page { padding: 3rem 0; min-height: 100vh; background: var(--cream); }
        .vet-container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }

        /* Welcome strip */
        .vet-welcome {
            display: flex; align-items: center; gap: 1.25rem;
            margin-bottom: 2.5rem;
            padding: 1.5rem 2rem;
            background: white;
            border-radius: 1.25rem;
            border-left: 5px solid var(--leaf);
            box-shadow: var(--card-shadow);
        }
        .vet-welcome-avatar {
            width: 52px; height: 52px; border-radius: 50%;
            background: linear-gradient(135deg, var(--leaf-light), #c8e8dc);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; flex-shrink: 0;
        }
        .vet-welcome-text p { margin: 0; font-size: 0.85rem; color: var(--muted); }
        .vet-welcome-text strong {
            font-family: 'Fraunces', serif;
            font-size: 1.25rem; font-weight: 700; color: var(--text);
            display: block; margin-top: 0.15rem;
        }

        /* Stats cards */
        .vet-cards { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media(min-width:768px){ .vet-cards { grid-template-columns: repeat(3,1fr); } }

        .vet-card {
            background: white; border-radius: 1.25rem;
            padding: 2rem 1.75rem; box-shadow: var(--card-shadow);
            text-align: center; position: relative; overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .vet-card:hover { transform: translateY(-4px); box-shadow: var(--card-hover); }

        .vet-card-accent {
            position: absolute; top: 0; left: 0; right: 0;
            height: 4px; border-radius: 1.25rem 1.25rem 0 0;
        }
        .accent-sky    { background: linear-gradient(90deg, var(--sky), #5ba3cc); }
        .accent-golden { background: linear-gradient(90deg, var(--golden), #e5a94a); }
        .accent-leaf   { background: linear-gradient(90deg, var(--leaf), #5daa87); }

        .vet-card-icon {
            width: 52px; height: 52px; border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin: 0 auto 1rem;
        }
        .icon-sky    { background: var(--sky-light); }
        .icon-golden { background: var(--golden-light); }
        .icon-leaf   { background: var(--leaf-light); }

        .vet-card-number {
            font-family: 'Fraunces', serif;
            font-size: 3rem; font-weight: 700;
            line-height: 1; margin-bottom: 0.4rem;
        }
        .num-sky    { color: var(--sky); }
        .num-golden { color: var(--golden); }
        .num-leaf   { color: var(--leaf); }

        .vet-card-label {
            font-size: 0.8rem; font-weight: 500; color: var(--muted);
            letter-spacing: 0.04em; text-transform: uppercase; margin-bottom: 1.25rem;
        }

        .vet-card-link {
            display: inline-flex; align-items: center; gap: 0.35rem;
            font-size: 0.8rem; font-weight: 600;
            padding: 0.45rem 1.1rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s ease;
        }
        .vet-card-link:hover { opacity: 0.8; }
        .link-sky  { background: var(--sky-light);  color: var(--sky); }

        /* Progress bar for pending/total */
        .vet-progress { margin-top: 0.6rem; }
        .vet-progress-bar {
            height: 5px; background: #e8f0ea; border-radius: 999px; overflow: hidden;
        }
        .vet-progress-fill {
            height: 100%; border-radius: 999px;
            background: linear-gradient(90deg, var(--leaf), var(--leaf-mid));
            transition: width 0.8s ease;
        }
        .vet-progress-text {
            font-size: 0.72rem; color: var(--muted);
            margin-top: 0.4rem; text-align: right;
        }

        .vet-card::after {
            content: '···'; position: absolute;
            bottom: 0.6rem; right: 1rem;
            font-size: 1.2rem; letter-spacing: 3px;
            opacity: 0.07; color: var(--bark);
        }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            <div class="vet-welcome">
                <div class="vet-welcome-avatar">🩺</div>
                <div class="vet-welcome-text">
                    <p>Bienvenido de vuelta, Dr./Dra.</p>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
            </div>

            <div class="vet-cards">

                {{-- Total consultas --}}
                <div class="vet-card">
                    <div class="vet-card-accent accent-sky"></div>
                    <div class="vet-card-icon icon-sky">📋</div>
                    <p class="vet-card-number num-sky">{{ $misConsultas }}</p>
                    <p class="vet-card-label">Mis consultas totales</p>
                    <a href="{{ route('veterinario.consultas.index') }}" class="vet-card-link link-sky">
                        Ver todas →
                    </a>
                </div>

                {{-- Pendientes --}}
                <div class="vet-card">
                    <div class="vet-card-accent accent-golden"></div>
                    <div class="vet-card-icon icon-golden">⏳</div>
                    <p class="vet-card-number num-golden">{{ $pendientes }}</p>
                    <p class="vet-card-label">Pendientes de atender</p>
                    @if($misConsultas > 0)
                    <div class="vet-progress">
                        <div class="vet-progress-bar">
                            <div class="vet-progress-fill"
                                 style="width: {{ round(($pendientes / $misConsultas) * 100) }}%;
                                        background: linear-gradient(90deg, #c88b2f, #e5a94a)">
                            </div>
                        </div>
                        <p class="vet-progress-text">
                            {{ round(($pendientes / $misConsultas) * 100) }}% del total
                        </p>
                    </div>
                    @endif
                </div>

                {{-- Completadas --}}
                <div class="vet-card">
                    <div class="vet-card-accent accent-leaf"></div>
                    <div class="vet-card-icon icon-leaf">✅</div>
                    <p class="vet-card-number num-leaf">{{ $completadas }}</p>
                    <p class="vet-card-label">Consultas completadas</p>
                    @if($misConsultas > 0)
                    <div class="vet-progress">
                        <div class="vet-progress-bar">
                            <div class="vet-progress-fill"
                                 style="width: {{ round(($completadas / $misConsultas) * 100) }}%">
                            </div>
                        </div>
                        <p class="vet-progress-text">
                            {{ round(($completadas / $misConsultas) * 100) }}% completadas
                        </p>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>