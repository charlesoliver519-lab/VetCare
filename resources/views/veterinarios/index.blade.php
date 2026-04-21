<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>👨‍⚕️</span>
                    <h2>Veterinarios</h2>
                </div>
                <a href="{{ route('veterinarios.create') }}" class="vet-header-btn">
                    + Registrar veterinario
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --bg:           #f4f8f7;
            --bark:         #1d4035;
            --bark-mid:     #2d6055;
            --leaf:         #2d7a5e;
            --leaf-light:   #e5f4ee;
            --leaf-mid:     #3ea07a;
            --golden:       #c88b2f;
            --golden-light: #fdf3e3;
            --sky:          #2e5c7a;
            --sky-light:    #e8f2f9;
            --danger:       #b84040;
            --danger-light: #fdeaea;
            --text:         #12261f;
            --muted:        #5a7a6e;
            --border:       #cde3d9;
            --warm-tan:     #b8d4ca;
            --card-shadow:  0 4px 24px rgba(29,64,53,0.09);
            --card-hover:   0 8px 36px rgba(29,64,53,0.18);
        }

        body { background: var(--bg); font-family: 'DM Sans', sans-serif; }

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
        .vet-header-title span { font-size: 1.5rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem; font-weight: 700;
            color: #e8f4ef; margin: 0;
        }
        .vet-header-btn {
            background: var(--leaf-mid); color: white;
            font-size: 0.82rem; font-weight: 700;
            padding: 0.5rem 1.25rem; border-radius: 999px;
            text-decoration: none; letter-spacing: 0.02em;
            transition: opacity 0.15s;
        }
        .vet-header-btn:hover { opacity: 0.85; }

        .vet-page { padding: 3rem 0; background: var(--bg); min-height: 100vh; }
        .vet-container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }

        /* Alert */
        .vet-alert-success {
            display: flex; align-items: center; gap: 0.75rem;
            background: var(--leaf-light); color: var(--leaf);
            border: 1px solid #b2deca; border-left: 4px solid var(--leaf);
            padding: 0.9rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.875rem; font-weight: 500; margin-bottom: 2rem;
        }

        /* Section title */
        .vet-section-title {
            font-family: 'Fraunces', serif;
            font-size: 0.72rem; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--muted);
            margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 0.75rem;
        }
        .vet-section-title::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* Grid */
        .vet-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media(min-width:640px)  { .vet-grid { grid-template-columns: repeat(2,1fr); } }
        @media(min-width:1024px) { .vet-grid { grid-template-columns: repeat(3,1fr); } }

        /* Doctor Card */
        .doc-card {
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow); overflow: hidden;
            display: flex; flex-direction: column;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            border-top: 4px solid var(--leaf);
        }
        .doc-card:hover { transform: translateY(-4px); box-shadow: var(--card-hover); }

        .doc-card-body { padding: 1.5rem 1.5rem 1rem; flex: 1; }

        .doc-avatar-row {
            display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;
        }
        .doc-avatar {
            width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, var(--leaf-light), #c8e8dc);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            border: 2px solid var(--border);
        }
        .doc-name {
            font-family: 'Fraunces', serif;
            font-size: 1.15rem; font-weight: 700;
            color: var(--text); margin: 0 0 0.2rem;
        }
        .doc-specialty {
            display: inline-flex; align-items: center; gap: 0.35rem;
            background: var(--leaf-light); color: var(--leaf);
            font-size: 0.72rem; font-weight: 600;
            letter-spacing: 0.05em; text-transform: uppercase;
            padding: 0.2rem 0.65rem; border-radius: 999px;
        }

        .doc-meta { margin-top: 0.9rem; display: flex; flex-direction: column; gap: 0.45rem; }
        .doc-meta-item {
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.82rem; color: var(--muted);
        }
        .doc-meta-item span { font-size: 1rem; }

        .doc-description {
            margin-top: 0.85rem;
            font-size: 0.82rem; color: var(--muted);
            line-height: 1.55;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }

        .doc-card-footer {
            padding: 0.9rem 1.5rem;
            border-top: 1px solid #edf5f2;
            display: flex; gap: 0.6rem;
        }
        .doc-btn {
            flex: 1; display: inline-flex; align-items: center;
            justify-content: center; gap: 0.3rem;
            font-size: 0.78rem; font-weight: 600;
            padding: 0.5rem 0.75rem; border-radius: 0.6rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: opacity 0.15s;
        }
        .doc-btn:hover { opacity: 0.8; }
        .btn-edit   { background: var(--golden-light); color: var(--golden); }
        .btn-delete { background: var(--danger-light); color: var(--danger); }

        /* Empty state */
        .vet-empty {
            text-align: center; padding: 4rem 2rem;
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow);
            grid-column: 1 / -1;
        }
        .vet-empty-icon { font-size: 4rem; margin-bottom: 1rem; }
        .vet-empty-title {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem; color: var(--text); margin-bottom: 0.5rem;
        }
        .vet-empty-text { font-size: 0.9rem; color: var(--muted); margin-bottom: 1.5rem; }
        .vet-empty-btn {
            background: var(--bark); color: #e8f4ef;
            font-size: 0.85rem; font-weight: 600;
            padding: 0.65rem 1.5rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s; display: inline-block;
        }
        .vet-empty-btn:hover { opacity: 0.85; }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            @if(session('success'))
                <div class="vet-alert-success">✅ {{ session('success') }}</div>
            @endif

            <p class="vet-section-title">Equipo registrado</p>

            <div class="vet-grid">
                @forelse($veterinarios as $veterinario)
                    <div class="doc-card">
                        <div class="doc-card-body">
                            <div class="doc-avatar-row">
                                <div class="doc-avatar">🩺</div>
                                <div>
                                    <h3 class="doc-name">{{ $veterinario->user->name }}</h3>
                                    <span class="doc-specialty">{{ $veterinario->especialidad }}</span>
                                </div>
                            </div>

                            <div class="doc-meta">
                                @if($veterinario->telefono)
                                <div class="doc-meta-item">
                                    <span>📞</span> {{ $veterinario->telefono }}
                                </div>
                                @endif
                                <div class="doc-meta-item">
                                    <span>✉️</span> {{ $veterinario->user->email }}
                                </div>
                            </div>

                            @if($veterinario->descripcion)
                                <p class="doc-description">{{ $veterinario->descripcion }}</p>
                            @endif
                        </div>

                        <div class="doc-card-footer">
                            <a href="{{ route('veterinarios.edit', $veterinario) }}" class="doc-btn btn-edit">
                                ✏️ Editar
                            </a>
                            <form action="{{ route('veterinarios.destroy', $veterinario) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar al Dr. {{ $veterinario->user->name }}?')"
                                  style="flex:1; display:flex;">
                                @csrf @method('DELETE')
                                <button type="submit" class="doc-btn btn-delete" style="width:100%">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="vet-empty">
                        <div class="vet-empty-icon">👨‍⚕️</div>
                        <h3 class="vet-empty-title">No hay veterinarios registrados</h3>
                        <p class="vet-empty-text">Agrega al equipo médico para comenzar a gestionar consultas.</p>
                        <a href="{{ route('veterinarios.create') }}" class="vet-empty-btn">
                            + Registrar primer veterinario
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>