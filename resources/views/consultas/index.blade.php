<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>📋</span>
                    <h2>Consultas</h2>
                </div>
                @if(auth()->user()->role === 'dueno')
                    <a href="{{ route('dueno.consultas.create') }}" class="vet-header-btn">
                        + Solicitar consulta
                    </a>
                @endif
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
            --card-hover:   0 8px 36px rgba(92,61,46,0.16);
        }

        /* Tema según rol */
        body[data-role="veterinario"] {
            --bark:     #1d4035;
            --bark-mid: #2d6055;
            --leaf-mid: #3ea07a;
            --muted:    #5a7a6e;
            --border:   #cde3d9;
            --warm-tan: #b8d4ca;
        }
        body[data-role="admin"] {
            --bark:     #16202a;
            --bark-mid: #1e2d3d;
            --leaf-mid: #4da6dc;
            --muted:    #6b8ba4;
            --border:   #2e4258;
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
        .vet-header-title span { font-size: 1.5rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif; font-size: 1.4rem; font-weight: 700;
            color: #faf6f0; margin: 0;
        }
        .vet-header-btn {
            background: var(--golden); color: var(--bark);
            font-size: 0.82rem; font-weight: 700;
            padding: 0.5rem 1.25rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s;
        }
        .vet-header-btn:hover { opacity: 0.85; }

        .vet-page { padding: 3rem 0; min-height: 100vh; }
        .vet-container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }

        .vet-alert-success {
            display: flex; align-items: center; gap: 0.75rem;
            background: var(--leaf-light); color: var(--leaf);
            border: 1px solid #b2deca; border-left: 4px solid var(--leaf);
            padding: 0.9rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.875rem; font-weight: 500; margin-bottom: 2rem;
        }

        .vet-section-title {
            font-family: 'Fraunces', serif;
            font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 0.75rem;
        }
        .vet-section-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        /* Table card */
        .table-card {
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow); overflow: hidden;
        }
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }
        thead tr {
            background: linear-gradient(to right, #fdf8f3, white);
            border-bottom: 2px solid var(--border);
        }
        th {
            padding: 0.85rem 1.25rem;
            font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.08em; text-transform: uppercase;
            color: var(--muted); text-align: left; white-space: nowrap;
        }
        tbody tr {
            border-bottom: 1px solid #f5ede4;
            transition: background 0.15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fffcf8; }
        td { padding: 1rem 1.25rem; font-size: 0.88rem; color: var(--text); vertical-align: middle; }

        /* Pet name */
        .td-pet { display: flex; align-items: center; gap: 0.6rem; }
        .td-pet-avatar {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            background: var(--golden-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }
        .td-pet-name { font-weight: 600; color: var(--text); }

        /* Vet name */
        .td-vet { color: var(--muted); font-size: 0.85rem; }

        /* Date */
        .td-date { white-space: nowrap; }
        .td-date-day { font-weight: 600; }
        .td-date-time { font-size: 0.75rem; color: var(--muted); display: block; }

        /* Status badge */
        .status-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.04em; text-transform: uppercase;
            padding: 0.28rem 0.7rem; border-radius: 999px;
            white-space: nowrap;
        }
        .status-dot { width: 6px; height: 6px; border-radius: 50%; }

        .status-pendiente   { background: var(--golden-light); color: var(--golden); }
        .status-pendiente .status-dot { background: var(--golden); }
        .status-en_curso    { background: var(--sky-light);    color: var(--sky); }
        .status-en_curso .status-dot  { background: var(--sky); }
        .status-completada  { background: var(--leaf-light);   color: var(--leaf); }
        .status-completada .status-dot { background: var(--leaf); }
        .status-cancelada   { background: var(--danger-light); color: var(--danger); }
        .status-cancelada .status-dot  { background: var(--danger); }

        /* Actions */
        .td-actions { display: flex; align-items: center; gap: 0.5rem; }
        .action-btn {
            display: inline-flex; align-items: center; gap: 0.25rem;
            font-size: 0.75rem; font-weight: 600;
            padding: 0.38rem 0.8rem; border-radius: 0.5rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: opacity 0.15s; white-space: nowrap;
        }
        .action-btn:hover { opacity: 0.8; }
        .btn-view   { background: var(--sky-light);    color: var(--sky); }
        .btn-cancel { background: var(--danger-light); color: var(--danger); }

        /* Empty row */
        .empty-row td {
            text-align: center; padding: 4rem 2rem;
        }
        .empty-icon { font-size: 3rem; margin-bottom: 0.75rem; }
        .empty-title {
            font-family: 'Fraunces', serif;
            font-size: 1.2rem; color: var(--text); margin-bottom: 0.35rem;
        }
        .empty-text { font-size: 0.85rem; color: var(--muted); }
    </style>

    {{-- Inyecta rol al body para theming --}}
    <script>document.body.setAttribute('data-role', '{{ auth()->user()->role }}')</script>

    <div class="vet-page">
        <div class="vet-container">

            @if(session('success'))
                <div class="vet-alert-success">✅ {{ session('success') }}</div>
            @endif

            <p class="vet-section-title">Registro de consultas</p>

            <div class="table-card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Mascota</th>
                                <th>Veterinario</th>
                                <th>Fecha y hora</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($consultas as $consulta)
                                @php
                                    $fecha = \Carbon\Carbon::parse($consulta->fecha_hora);
                                    $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦'];
                                    $emoji = $emojis[$consulta->mascota->especie ?? ''] ?? '🐾';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="td-pet">
                                            <div class="td-pet-avatar">{{ $emoji }}</div>
                                            <span class="td-pet-name">{{ $consulta->mascota->nombre }}</span>
                                        </div>
                                    </td>
                                    <td class="td-vet">
                                        {{ $consulta->veterinario->user->name ?? '—' }}
                                    </td>
                                    <td class="td-date">
                                        <span class="td-date-day">{{ $fecha->format('d M Y') }}</span>
                                        <span class="td-date-time">{{ $fecha->format('H:i') }} h</span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $consulta->estado }}">
                                            <span class="status-dot"></span>
                                            {{ ucfirst(str_replace('_', ' ', $consulta->estado)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="td-actions">
                                            <a href="{{ route(auth()->user()->role.'.consultas.show', $consulta) }}"
                                               class="action-btn btn-view">
                                                👁 Ver
                                            </a>
                                            @if(auth()->user()->role !== 'veterinario')
                                                <form action="{{ route(auth()->user()->role.'.consultas.destroy', $consulta) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('¿Cancelar la consulta de {{ $consulta->mascota->nombre }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="action-btn btn-cancel">
                                                        ✕ Cancelar
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="5">
                                        <div class="empty-icon">📋</div>
                                        <p class="empty-title">No hay consultas registradas</p>
                                        <p class="empty-text">
                                            @if(auth()->user()->role === 'dueno')
                                                Solicita tu primera consulta usando el botón de arriba.
                                            @else
                                                Aún no se han registrado consultas en el sistema.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>