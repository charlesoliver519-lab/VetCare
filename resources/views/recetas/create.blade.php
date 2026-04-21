<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>💊</span>
                    <h2>Crear Receta</h2>
                </div>
                <a href="{{ route('veterinario.consultas.show', $consulta) }}" class="vet-back-link">
                    ← Volver a la consulta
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
            --card-shadow:  0 4px 24px rgba(29,64,53,0.09);
        }

        body { background: var(--bg); font-family: 'DM Sans', sans-serif; }

        .vet-header-bar {
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            border-bottom: 3px solid var(--leaf-mid);
        }
        .vet-header-inner {
            max-width: 80rem; margin: 0 auto; padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .vet-header-title { display: flex; align-items: center; gap: 0.75rem; }
        .vet-header-title span { font-size: 1.5rem; }
        .vet-header-title h2 {
            font-family: 'Fraunces', serif; font-size: 1.4rem; font-weight: 700;
            color: #e8f4ef; margin: 0;
        }
        .vet-back-link {
            font-size: 0.82rem; font-weight: 600;
            color: rgba(232,244,239,0.7); text-decoration: none; transition: color 0.15s;
        }
        .vet-back-link:hover { color: #e8f4ef; }

        .vet-page { padding: 3rem 0; background: var(--bg); min-height: 100vh; }
        .vet-container { max-width: 40rem; margin: 0 auto; padding: 0 1.5rem; }

        /* Error alert */
        .vet-alert-error {
            background: var(--danger-light); color: var(--danger);
            border: 1px solid #f5c2c2; border-left: 4px solid var(--danger);
            padding: 1rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.85rem; margin-bottom: 1.75rem;
        }
        .vet-alert-error ul { margin: 0; padding-left: 1.25rem; }
        .vet-alert-error li { margin-top: 0.25rem; }

        /* Context banner */
        .consult-banner {
            display: flex; align-items: center; gap: 1rem;
            background: white; border-radius: 1.25rem;
            padding: 1.25rem 1.5rem; margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--leaf-mid);
        }
        .consult-banner-icon {
            width: 44px; height: 44px; border-radius: 50%; flex-shrink: 0;
            background: var(--leaf-light); border: 2px solid var(--border);
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
        }
        .consult-banner-info p { margin: 0; font-size: 0.8rem; color: var(--muted); }
        .consult-banner-info strong {
            font-family: 'Fraunces', serif;
            font-size: 1.1rem; font-weight: 700; color: var(--text); display: block;
        }
        .consult-banner-date {
            margin-left: auto; flex-shrink: 0;
            font-size: 0.78rem; color: var(--muted);
            background: var(--leaf-light); padding: 0.3rem 0.8rem; border-radius: 999px;
        }

        /* Form card */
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
            background: var(--leaf-light);
            display: flex; align-items: center; justify-content: center; font-size: 0.9rem;
        }
        .form-footer { padding: 1.5rem 2rem 2rem; }

        .vet-field { margin-bottom: 1.2rem; }
        .vet-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.04em; text-transform: uppercase;
            color: var(--bark-mid); margin-bottom: 0.45rem;
        }
        .vet-hint { font-size: 0.72rem; color: var(--muted); margin-top: 0.35rem; }

        .vet-input, .vet-textarea {
            width: 100%; padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--border); border-radius: 0.65rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.9rem; color: var(--text);
            background: white; transition: border-color 0.15s, box-shadow 0.15s;
            box-sizing: border-box;
        }
        .vet-input:focus, .vet-textarea:focus {
            outline: none; border-color: var(--leaf-mid);
            box-shadow: 0 0 0 3px rgba(62,160,122,0.12);
        }
        .vet-textarea { resize: vertical; min-height: 100px; line-height: 1.6; }

        /* Pill counter */
        .field-with-counter { position: relative; }
        .char-counter {
            position: absolute; bottom: 0.55rem; right: 0.75rem;
            font-size: 0.68rem; color: var(--muted); pointer-events: none;
        }
        .field-with-counter .vet-textarea { padding-bottom: 1.75rem; }

        /* Buttons */
        .vet-btn-row { display: flex; gap: 0.75rem; }
        .vet-submit {
            flex: 1; padding: 0.85rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: #e8f4ef; border: none; border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.95rem; font-weight: 700;
            cursor: pointer; transition: opacity 0.15s;
        }
        .vet-submit:hover { opacity: 0.88; }
        .vet-cancel {
            padding: 0.85rem 1.5rem;
            background: white; color: var(--muted);
            border: 1.5px solid var(--border); border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.9rem; font-weight: 600;
            text-decoration: none; display: flex; align-items: center; transition: all 0.15s;
        }
        .vet-cancel:hover { background: var(--bg); border-color: var(--leaf-mid); }
    </style>

    @php
        $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦'];
        $emoji  = $emojis[$consulta->mascota->especie ?? ''] ?? '🐾';
        $fecha  = \Carbon\Carbon::parse($consulta->fecha_hora);
    @endphp

    <div class="vet-page">
        <div class="vet-container">

            @if($errors->any())
                <div class="vet-alert-error">
                    <strong>Corrige los siguientes errores:</strong>
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- Context banner --}}
            <div class="consult-banner">
                <div class="consult-banner-icon">{{ $emoji }}</div>
                <div class="consult-banner-info">
                    <p>Receta para la consulta de</p>
                    <strong>{{ $consulta->mascota->nombre }}</strong>
                </div>
                <span class="consult-banner-date">
                    {{ $fecha->format('d M Y') }}
                </span>
            </div>

            <div class="vet-form-card">
                <form action="{{ route('recetas.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="consulta_id" value="{{ $consulta->id }}">

                    {{-- Medicamentos --}}
                    <div class="form-section">
                        <div class="form-section-label">
                            <span class="form-section-icon">💊</span>
                            Prescripción
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">Medicamentos</label>
                            <div class="field-with-counter">
                                <textarea name="medicamentos" id="medicamentos" rows="4"
                                          class="vet-textarea"
                                          placeholder="Ej: Amoxicilina 250mg · 1 comprimido cada 8h&#10;Ibuprofeno 100mg · 1 comprimido cada 12h"
                                          oninput="updateCounter('medicamentos','mc')"
                                          required>{{ old('medicamentos') }}</textarea>
                                <span class="char-counter" id="mc">0 car.</span>
                            </div>
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">Instrucciones de uso</label>
                            <div class="field-with-counter">
                                <textarea name="instrucciones" id="instrucciones" rows="4"
                                          class="vet-textarea"
                                          placeholder="Ej: Administrar con alimento. Completar el tratamiento aunque mejore antes de finalizar."
                                          oninput="updateCounter('instrucciones','ic')"
                                          required>{{ old('instrucciones') }}</textarea>
                                <span class="char-counter" id="ic">0 car.</span>
                            </div>
                            <p class="vet-hint">Incluye dosis, frecuencia y recomendaciones especiales.</p>
                        </div>
                    </div>

                    {{-- Fecha --}}
                    <div class="form-section" style="margin-top:0.25rem">
                        <div class="form-section-label">
                            <span class="form-section-icon">📅</span>
                            Fecha de emisión
                        </div>
                        <div class="vet-field">
                            <label class="vet-label">Fecha</label>
                            <input type="date" name="fecha"
                                   value="{{ old('fecha', date('Y-m-d')) }}"
                                   class="vet-input" required>
                        </div>
                    </div>

                    <div class="form-footer">
                        <div class="vet-btn-row">
                            <a href="{{ route('veterinario.consultas.show', $consulta) }}" class="vet-cancel">
                                Cancelar
                            </a>
                            <button type="submit" class="vet-submit">Guardar receta 💊</button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script>
        function updateCounter(fieldId, counterId) {
            const len = document.getElementById(fieldId).value.length;
            document.getElementById(counterId).textContent = len + ' car.';
        }
        // Init on load if old() values exist
        document.addEventListener('DOMContentLoaded', () => {
            updateCounter('medicamentos','mc');
            updateCounter('instrucciones','ic');
        });
    </script>
</x-app-layout>