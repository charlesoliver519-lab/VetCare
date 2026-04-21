<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>🐾</span>
                    <h2>Mis Mascotas</h2>
                </div>
                <a href="{{ route('dueno.mascotas.create') }}" class="vet-header-btn">
                    + Registrar mascota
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
            --golden:       #c88b2f;
            --golden-light: #fdf3e3;
            --sky:          #2e5c7a;
            --sky-light:    #e8f2f9;
            --danger:       #b84040;
            --danger-light: #fdeaea;
            --text:         #2c2417;
            --muted:        #8a7360;
            --card-shadow:  0 4px 24px rgba(92,61,46,0.10);
            --card-hover:   0 8px 36px rgba(92,61,46,0.18);
        }

        body { background: var(--cream); font-family: 'DM Sans', sans-serif; }

        /* Header */
        .vet-header-bar {
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            border-bottom: 3px solid var(--golden);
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
            color: #faf6f0; margin: 0;
        }
        .vet-header-btn {
            background: var(--golden); color: var(--bark);
            font-size: 0.82rem; font-weight: 700;
            padding: 0.5rem 1.25rem; border-radius: 999px;
            text-decoration: none; letter-spacing: 0.02em;
            transition: opacity 0.15s;
        }
        .vet-header-btn:hover { opacity: 0.85; }

        /* Page */
        .vet-page { padding: 3rem 0; background: var(--cream); min-height: 100vh; }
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
            content: ''; flex: 1; height: 1px; background: var(--warm-tan);
        }

        /* Grid */
        .vet-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media(min-width:640px)  { .vet-grid { grid-template-columns: repeat(2,1fr); } }
        @media(min-width:1024px) { .vet-grid { grid-template-columns: repeat(3,1fr); } }

        /* Pet Card */
        .pet-card {
            background: white; border-radius: 1.25rem;
            overflow: hidden; box-shadow: var(--card-shadow);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            display: flex; flex-direction: column;
        }
        .pet-card:hover { transform: translateY(-4px); box-shadow: var(--card-hover); }

        .pet-card-img {
            width: 100%; height: 180px; object-fit: cover;
            display: block; background: var(--warm-tan);
        }
        .pet-card-no-img {
            width: 100%; height: 180px;
            background: linear-gradient(135deg, var(--warm-tan), #f0e4d0);
            display: flex; align-items: center; justify-content: center;
            font-size: 4rem;
        }

        .pet-card-body { padding: 1.25rem 1.25rem 1rem; flex: 1; }

        .pet-card-name {
            font-family: 'Fraunces', serif;
            font-size: 1.3rem; font-weight: 700;
            color: var(--text); margin: 0 0 0.35rem;
        }
        .pet-card-species {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: var(--golden-light);
            color: var(--golden);
            font-size: 0.72rem; font-weight: 600;
            letter-spacing: 0.06em; text-transform: uppercase;
            padding: 0.2rem 0.65rem; border-radius: 999px;
            margin-bottom: 0.75rem;
        }
        .pet-card-meta {
            display: flex; gap: 1rem; flex-wrap: wrap;
        }
        .pet-meta-item {
            font-size: 0.8rem; color: var(--muted);
            display: flex; align-items: center; gap: 0.3rem;
        }
        .pet-meta-item span { font-size: 0.95rem; }

        .pet-card-footer {
            padding: 0.9rem 1.25rem;
            border-top: 1px solid #f3ece3;
            display: flex; gap: 0.6rem;
        }
        .pet-btn {
            flex: 1; display: inline-flex; align-items: center;
            justify-content: center; gap: 0.3rem;
            font-size: 0.78rem; font-weight: 600;
            padding: 0.5rem 0.75rem; border-radius: 0.6rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: opacity 0.15s;
        }
        .pet-btn:hover { opacity: 0.8; }
        .btn-edit    { background: var(--golden-light); color: var(--golden); }
        .btn-delete  { background: var(--danger-light); color: var(--danger); }

        /* Empty state */
        .vet-empty {
            text-align: center; padding: 4rem 2rem;
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow);
        }
        .vet-empty-icon { font-size: 4rem; margin-bottom: 1rem; }
        .vet-empty-title {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem; color: var(--text); margin-bottom: 0.5rem;
        }
        .vet-empty-text { font-size: 0.9rem; color: var(--muted); margin-bottom: 1.5rem; }
        .vet-empty-btn {
            background: var(--bark); color: var(--cream);
            font-size: 0.85rem; font-weight: 600;
            padding: 0.65rem 1.5rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s;
        }
        .vet-empty-btn:hover { opacity: 0.85; }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            @if(session('success'))
                <div class="vet-alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <p class="vet-section-title">Tus compañeros registrados</p>

            <div class="vet-grid">
                @forelse($mascotas as $mascota)
                    <div class="pet-card">

                        @if($mascota->foto)
                            <img src="{{ asset('storage/'.$mascota->foto) }}"
                                 alt="{{ $mascota->nombre }}" class="pet-card-img">
                        @else
                            <div class="pet-card-no-img">
                                @php
                                    $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦'];
                                    echo $emojis[$mascota->especie] ?? '🐾';
                                @endphp
                            </div>
                        @endif

                        <div class="pet-card-body">
                            <h3 class="pet-card-name">{{ $mascota->nombre }}</h3>
                            <div class="pet-card-species">
                                {{ ucfirst($mascota->especie) }} · {{ $mascota->raza }}
                            </div>
                            <div class="pet-card-meta">
                                <span class="pet-meta-item">
                                    <span>🎂</span> {{ $mascota->edad }} {{ $mascota->edad == 1 ? 'año' : 'años' }}
                                </span>
                                <span class="pet-meta-item">
                                    <span>{{ $mascota->sexo == 'macho' ? '♂️' : '♀️' }}</span>
                                    {{ ucfirst($mascota->sexo) }}
                                </span>
                            </div>
                        </div>

                        <div class="pet-card-footer">
                            <a href="{{ route('dueno.mascotas.edit', $mascota) }}" class="pet-btn btn-edit">
                                ✏️ Editar
                            </a>
                            <form action="{{ route('dueno.mascotas.destroy', $mascota) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar a {{ $mascota->nombre }}?')"
                                  style="flex:1; display:flex;">
                                @csrf @method('DELETE')
                                <button type="submit" class="pet-btn btn-delete" style="width:100%">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="vet-empty" style="grid-column: 1/-1">
                        <div class="vet-empty-icon">🐾</div>
                        <h3 class="vet-empty-title">Aún no tienes mascotas registradas</h3>
                        <p class="vet-empty-text">Registra a tu compañero para llevar el control de sus consultas.</p>
                        <a href="{{ route('dueno.mascotas.create') }}" class="vet-empty-btn">
                            + Registrar mi primera mascota
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>