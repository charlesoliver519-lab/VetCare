<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>📋</span>
                    <h2>Detalle de Consulta</h2>
                </div>
                <a href="{{ route(auth()->user()->role.'.consultas.index') }}" class="vet-back-link">
                    ← Volver
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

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
            --sky:          #2e5c7a;
            --sky-light:    #e8f2f9;
            --danger:       #b84040;
            --danger-light: #fdeaea;
            --text:         #2c2417;
            --muted:        #8a7360;
            --border:       #e8ddd0;
            --card-shadow:  0 4px 24px rgba(92,61,46,0.10);
        }

        body { background: var(--cream); font-family: 'DM Sans', sans-serif; }

        .vet-header-bar {
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            border-bottom: 3px solid var(--golden);
        }
        .vet-header-inner {
            max-width: 80rem; margin: 0 auto; padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .vet-header-title { display: flex; align-items: center; gap: 0.75rem; }
        .vet-header-title span { font-size: 1.5rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif; font-size: 1.4rem; font-weight: 700;
            color: #faf6f0; margin: 0;
        }
        .vet-back-link {
            font-size: 0.82rem; font-weight: 600;
            color: rgba(250,246,240,0.7); text-decoration: none; transition: color 0.15s;
        }
        .vet-back-link:hover { color: #faf6f0; }

        .vet-page { padding: 3rem 0; background: var(--cream); min-height: 100vh; }
        .vet-container { max-width: 42rem; margin: 0 auto; padding: 0 1.5rem; }

        /* Hero banner */
        .consult-hero {
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow);
            padding: 1.75rem; margin-bottom: 1.5rem;
            display: flex; gap: 1.25rem; align-items: flex-start;
            border-top: 4px solid var(--golden);
        }
        .consult-hero-icon {
            width: 56px; height: 56px; border-radius: 50%; flex-shrink: 0;
            background: var(--golden-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem;
        }
        .consult-hero-meta { flex: 1; }
        .consult-hero-pet {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem; font-weight: 700; color: var(--text);
            margin: 0 0 0.4rem;
        }
        .consult-hero-row { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; }

        .status-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.04em;
            text-transform: uppercase; padding: 0.28rem 0.7rem; border-radius: 999px;
        }
        .status-dot { width: 6px; height: 6px; border-radius: 50%; }
        .status-pendiente  { background: var(--golden-light); color: var(--golden); }
        .status-pendiente .status-dot { background: var(--golden); }
        .status-en_curso   { background: var(--sky-light);    color: var(--sky); }
        .status-en_curso .status-dot  { background: var(--sky); }
        .status-completada { background: var(--leaf-light);   color: var(--leaf); }
        .status-completada .status-dot { background: var(--leaf); }
        .status-cancelada  { background: var(--danger-light); color: var(--danger); }
        .status-cancelada .status-dot  { background: var(--danger); }

        .consult-hero-date {
            font-size: 0.8rem; color: var(--muted);
            display: flex; align-items: center; gap: 0.3rem;
        }

        /* Info card */
        .info-card {
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow); padding: 1.5rem; margin-bottom: 1.25rem;
        }
        .info-card-title {
            font-family: 'Fraunces', serif;
            font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 1.1rem;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .info-card-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .info-row {
            display: flex; align-items: flex-start; gap: 0.9rem;
            padding: 0.65rem 0; border-bottom: 1px solid #f5ede4;
        }
        .info-row:last-child { border-bottom: none; padding-bottom: 0; }
        .info-row-icon {
            width: 32px; height: 32px; border-radius: 0.5rem; flex-shrink: 0;
            background: var(--golden-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem; margin-top: 0.05rem;
        }
        .info-row-label {
            font-size: 0.72rem; font-weight: 600; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 0.15rem;
        }
        .info-row-value { font-size: 0.9rem; color: var(--text); line-height: 1.5; }

        /* Receta card */
        .receta-card {
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow); padding: 1.5rem; margin-bottom: 1.25rem;
            border-left: 4px solid var(--leaf);
        }
        .receta-card-title {
            font-family: 'Fraunces', serif;
            font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--leaf); margin-bottom: 1.1rem;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .receta-card-title::after { content: ''; flex: 1; height: 1px; background: var(--leaf-light); }

        .receta-empty {
            text-align: center; padding: 1.5rem 0 0.5rem;
            color: var(--muted); font-size: 0.88rem;
        }
        .receta-empty-icon { font-size: 2.25rem; margin-bottom: 0.5rem; }

        /* Buttons */
        .action-row { display: flex; gap: 0.75rem; flex-wrap: wrap; margin-top: 0.5rem; }
        .cta-btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.85rem; font-weight: 700;
            padding: 0.6rem 1.25rem; border-radius: 0.7rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: opacity 0.15s;
        }
        .cta-btn:hover { opacity: 0.85; }
        .btn-edit   { background: var(--golden-light); color: var(--golden); }
        .btn-receta { background: var(--leaf-light);   color: var(--leaf); border: 1.5px solid #a8d9c0; }
    </style>

    @php
        $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦'];
        $emoji  = $emojis[$consulta->mascota->especie ?? ''] ?? '🐾';
        $fecha  = \Carbon\Carbon::parse($consulta->fecha_hora);
    @endphp

    <div class="vet-page">
        <div class="vet-container">

            {{-- Hero --}}
            <div class="consult-hero">
                <div class="consult-hero-icon">{{ $emoji }}</div>
                <div class="consult-hero-meta">
                    <h2 class="consult-hero-pet">{{ $consulta->mascota->nombre }}</h2>
                    <div class="consult-hero-row">
                        <span class="status-badge status-{{ $consulta->estado }}">
                            <span class="status-dot"></span>
                            {{ ucfirst(str_replace('_', ' ', $consulta->estado)) }}
                        </span>
                        <span class="consult-hero-date">
                            📅 {{ $fecha->format('d M Y') }} · {{ $fecha->format('H:i') }} h
                        </span>
                    </div>
                </div>
                @if(auth()->user()->role === 'veterinario')
                    <a href="{{ route('veterinario.consultas.edit', $consulta) }}" class="cta-btn btn-edit">
                        ✏️ Actualizar
                    </a>
                @endif
            </div>

            {{-- Info --}}
            <div class="info-card">
                <div class="info-card-title">Información de la consulta</div>

                <div class="info-row">
                    <div class="info-row-icon">🩺</div>
                    <div>
                        <div class="info-row-label">Veterinario</div>
                        <div class="info-row-value">{{ $consulta->veterinario->user->name }}</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-row-icon">💬</div>
                    <div>
                        <div class="info-row-label">Motivo</div>
                        <div class="info-row-value">{{ $consulta->motivo }}</div>
                    </div>
                </div>

                @if($consulta->notas)
                    <div class="info-row">
                        <div class="info-row-icon">📝</div>
                        <div>
                            <div class="info-row-label">Notas del veterinario</div>
                            <div class="info-row-value">{{ $consulta->notas }}</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Receta --}}
            <div class="receta-card">
                <div class="receta-card-title">💊 Receta médica</div>

                @if($consulta->receta)
                    <div class="info-row" style="border-color: var(--leaf-light)">
                        <div class="info-row-icon" style="background:var(--leaf-light)">💊</div>
                        <div>
                            <div class="info-row-label">Medicamentos</div>
                            <div class="info-row-value">{{ $consulta->receta->medicamentos }}</div>
                        </div>
                    </div>
                    <div class="info-row" style="border-color: var(--leaf-light)">
                        <div class="info-row-icon" style="background:var(--leaf-light)">📋</div>
                        <div>
                            <div class="info-row-label">Instrucciones</div>
                            <div class="info-row-value">{{ $consulta->receta->instrucciones }}</div>
                        </div>
                    </div>
                    <div class="info-row" style="border-bottom:none; border-color: var(--leaf-light)">
                        <div class="info-row-icon" style="background:var(--leaf-light)">📅</div>
                        <div>
                            <div class="info-row-label">Fecha de receta</div>
                            <div class="info-row-value">
                                {{ \Carbon\Carbon::parse($consulta->receta->fecha)->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="receta-empty">
                        <div class="receta-empty-icon">💊</div>
                        <p>Aún no hay receta para esta consulta.</p>
                        @if(auth()->user()->role === 'veterinario')
                            <div class="action-row" style="justify-content:center; margin-top:1rem">
                                <a href="{{ route('recetas.create', $consulta) }}" class="cta-btn btn-receta">
                                    + Crear receta
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>