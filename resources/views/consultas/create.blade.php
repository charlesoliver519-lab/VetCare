<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>🗓️</span>
                    <h2>Solicitar Consulta</h2>
                </div>
                <a href="{{ route('dueno.consultas.index') }}" class="vet-back-link">← Volver</a>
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
            --border:       #e2d5c3;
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
        .vet-container { max-width: 40rem; margin: 0 auto; padding: 0 1.5rem; }

        .vet-alert-error {
            background: var(--danger-light); color: var(--danger);
            border: 1px solid #f5c2c2; border-left: 4px solid var(--danger);
            padding: 1rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.85rem; margin-bottom: 1.75rem;
        }
        .vet-alert-error ul { margin: 0; padding-left: 1.25rem; }
        .vet-alert-error li { margin-top: 0.25rem; }

        .vet-form-card {
            background: white; border-radius: 1.5rem;
            box-shadow: var(--card-shadow); overflow: hidden;
        }
        .form-section { padding: 1.5rem 2rem 0; }
        .form-section-label {
            display: flex; align-items: center; gap: 0.6rem;
            font-family: 'Fraunces', serif;
            font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 1.25rem;
        }
        .form-section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .form-section-icon {
            width: 28px; height: 28px; border-radius: 0.5rem;
            background: var(--golden-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
        }
        .form-footer { padding: 1.5rem 2rem 2rem; }

        .vet-field { margin-bottom: 1.2rem; }
        .vet-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.04em; text-transform: uppercase;
            color: var(--bark-mid); margin-bottom: 0.45rem;
        }

        .vet-input, .vet-select, .vet-textarea {
            width: 100%; padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--border); border-radius: 0.65rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.9rem; color: var(--text);
            background: white; transition: border-color 0.15s, box-shadow 0.15s;
            box-sizing: border-box;
        }
        .vet-input:focus, .vet-select:focus, .vet-textarea:focus {
            outline: none; border-color: var(--golden);
            box-shadow: 0 0 0 3px rgba(200,139,47,0.12);
        }
        .vet-select {
            appearance: none; cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%238a7360' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 0.75rem center;
            background-size: 1rem; padding-right: 2.5rem;
        }

        /* Vet card options */
        .vet-options { display: flex; flex-direction: column; gap: 0.5rem; }
        .vet-option input[type="radio"] { display: none; }
        .vet-option label {
            display: flex; align-items: center; gap: 0.9rem;
            padding: 0.85rem 1rem; border: 1.5px solid var(--border);
            border-radius: 0.75rem; cursor: pointer; transition: all 0.15s;
        }
        .vet-option label:hover { border-color: var(--warm-tan); background: #fdf8f2; }
        .vet-option input:checked + label {
            border-color: var(--golden); background: var(--golden-light);
        }
        .vet-option-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--leaf-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; flex-shrink: 0;
        }
        .vet-option-name { font-weight: 600; font-size: 0.9rem; color: var(--text); }
        .vet-option-spec {
            font-size: 0.75rem; color: var(--muted); margin-top: 0.1rem;
        }

        /* Pet card options */
        .pet-options { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 0.6rem; }
        .pet-option input[type="radio"] { display: none; }
        .pet-option label {
            display: flex; flex-direction: column; align-items: center;
            gap: 0.3rem; padding: 0.85rem 0.5rem;
            border: 1.5px solid var(--border); border-radius: 0.75rem;
            cursor: pointer; transition: all 0.15s; text-align: center;
        }
        .pet-option label:hover { border-color: var(--warm-tan); background: #fdf8f2; }
        .pet-option input:checked + label { border-color: var(--golden); background: var(--golden-light); }
        .pet-option-icon { font-size: 1.75rem; }
        .pet-option-name { font-size: 0.78rem; font-weight: 600; color: var(--text); }

        .vet-submit {
            width: 100%; padding: 0.85rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: var(--cream); border: none; border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.95rem; font-weight: 700;
            cursor: pointer; transition: opacity 0.15s;
        }
        .vet-submit:hover { opacity: 0.88; }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            @if($errors->any())
                <div class="vet-alert-error">
                    <strong>Corrige los siguientes errores:</strong>
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="vet-form-card">
                <form action="{{ route('dueno.consultas.store') }}" method="POST">
                    @csrf

                    {{-- Mascota --}}
                    <div class="form-section">
                        <div class="form-section-label">
                            <span class="form-section-icon">🐾</span>
                            ¿Para qué mascota?
                        </div>
                        <div class="vet-field">
                            @php $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦']; @endphp
                            <div class="pet-options">
                                @foreach($mascotas as $m)
                                    <div class="pet-option">
                                        <input type="radio" name="mascota_id" id="mascota_{{ $m->id }}"
                                               value="{{ $m->id }}"
                                               {{ old('mascota_id', $mascotas->first()?->id) == $m->id ? 'checked' : '' }}>
                                        <label for="mascota_{{ $m->id }}">
                                            <span class="pet-option-icon">{{ $emojis[$m->especie] ?? '🐾' }}</span>
                                            <span class="pet-option-name">{{ $m->nombre }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Veterinario --}}
                    <div class="form-section" style="margin-top:0.25rem">
                        <div class="form-section-label">
                            <span class="form-section-icon">🩺</span>
                            Selecciona veterinario
                        </div>
                        <div class="vet-field">
                            <div class="vet-options">
                                @foreach($veterinarios as $v)
                                    <div class="vet-option">
                                        <input type="radio" name="veterinario_id" id="vet_{{ $v->id }}"
                                               value="{{ $v->id }}"
                                               {{ old('veterinario_id', $veterinarios->first()?->id) == $v->id ? 'checked' : '' }}>
                                        <label for="vet_{{ $v->id }}">
                                            <div class="vet-option-avatar">🩺</div>
                                            <div>
                                                <div class="vet-option-name">{{ $v->user->name }}</div>
                                                <div class="vet-option-spec">{{ $v->especialidad }}</div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Fecha y motivo --}}
                    <div class="form-section" style="margin-top:0.25rem">
                        <div class="form-section-label">
                            <span class="form-section-icon">📅</span>
                            Detalle de la cita
                        </div>
                        <div class="vet-field">
                            <label class="vet-label">Fecha y hora</label>
                            <input type="datetime-local" name="fecha_hora"
                                   value="{{ old('fecha_hora') }}"
                                   class="vet-input" required>
                        </div>
                        <div class="vet-field">
                            <label class="vet-label">Motivo de consulta</label>
                            <input type="text" name="motivo" value="{{ old('motivo') }}"
                                   class="vet-input" placeholder="Ej: Revisión general, vacuna anual, malestar…" required>
                        </div>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="vet-submit">Solicitar consulta 🗓️</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>