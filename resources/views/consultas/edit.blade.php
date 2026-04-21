<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>✏️</span>
                    <h2>Actualizar Consulta</h2>
                </div>
                <a href="{{ route('veterinario.consultas.show', $consulta) }}" class="vet-back-link">
                    ← Volver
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

        .vet-alert-error {
            background: var(--danger-light); color: var(--danger);
            border: 1px solid #f5c2c2; border-left: 4px solid var(--danger);
            padding: 1rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.85rem; margin-bottom: 1.75rem;
        }
        .vet-alert-error ul { margin: 0; padding-left: 1.25rem; }
        .vet-alert-error li { margin-top: 0.25rem; }

        /* Consult context banner */
        .consult-banner {
            background: white; border-radius: 1.25rem;
            box-shadow: var(--card-shadow); padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 1rem;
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

        /* Status selector */
        .status-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 0.6rem; }
        .status-option input[type="radio"] { display: none; }
        .status-option label {
            display: flex; align-items: center; gap: 0.65rem;
            padding: 0.75rem 1rem; border: 1.5px solid var(--border);
            border-radius: 0.75rem; cursor: pointer; transition: all 0.15s;
        }
        .status-option label:hover { background: #f0faf5; border-color: var(--leaf-mid); }
        .status-dot-sm { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .status-opt-label { font-size: 0.85rem; font-weight: 600; color: var(--text); }

        /* Per-status checked styles */
        .status-option.opt-pendiente  input:checked + label { background: var(--golden-light); border-color: var(--golden); }
        .status-option.opt-en_curso   input:checked + label { background: var(--sky-light);    border-color: var(--sky); }
        .status-option.opt-completada input:checked + label { background: var(--leaf-light);   border-color: var(--leaf-mid); }
        .status-option.opt-cancelada  input:checked + label { background: var(--danger-light); border-color: var(--danger); }

        .dot-pendiente  { background: var(--golden); }
        .dot-en_curso   { background: var(--sky); }
        .dot-completada { background: var(--leaf-mid); }
        .dot-cancelada  { background: var(--danger); }

        .vet-textarea {
            width: 100%; padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--border); border-radius: 0.65rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.9rem; color: var(--text);
            background: white; transition: border-color 0.15s, box-shadow 0.15s;
            box-sizing: border-box; resize: vertical; min-height: 110px; line-height: 1.6;
        }
        .vet-textarea:focus {
            outline: none; border-color: var(--leaf-mid);
            box-shadow: 0 0 0 3px rgba(62,160,122,0.12);
        }
        .vet-hint { font-size: 0.72rem; color: var(--muted); margin-top: 0.35rem; }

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
            text-decoration: none; display: flex; align-items: center;
            transition: all 0.15s;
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
                    <p>Consulta de</p>
                    <strong>{{ $consulta->mascota->nombre }}</strong>
                </div>
                <span class="consult-banner-date">
                    {{ $fecha->format('d M Y · H:i') }} h
                </span>
            </div>

            <div class="vet-form-card">
                <form action="{{ route('veterinario.consultas.update', $consulta) }}" method="POST">
                    @csrf @method('PUT')

                    {{-- Estado --}}
                    <div class="form-section">
                        <div class="form-section-label">
                            <span class="form-section-icon">🔄</span>
                            Estado de la consulta
                        </div>
                        <div class="vet-field">
                            @php
                                $estados = [
                                    'pendiente'  => ['label'=>'Pendiente',   'dot'=>'dot-pendiente'],
                                    'en_curso'   => ['label'=>'En curso',    'dot'=>'dot-en_curso'],
                                    'completada' => ['label'=>'Completada',  'dot'=>'dot-completada'],
                                    'cancelada'  => ['label'=>'Cancelada',   'dot'=>'dot-cancelada'],
                                ];
                            @endphp
                            <div class="status-grid">
                                @foreach($estados as $val => $info)
                                    <div class="status-option opt-{{ $val }}">
                                        <input type="radio" name="estado"
                                               id="estado_{{ $val }}" value="{{ $val }}"
                                               {{ old('estado', $consulta->estado) == $val ? 'checked' : '' }}>
                                        <label for="estado_{{ $val }}">
                                            <span class="status-dot-sm {{ $info['dot'] }}"></span>
                                            <span class="status-opt-label">{{ $info['label'] }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Notas --}}
                    <div class="form-section" style="margin-top:0.25rem">
                        <div class="form-section-label">
                            <span class="form-section-icon">📝</span>
                            Notas clínicas
                        </div>
                        <div class="vet-field">
                            <textarea name="notas" class="vet-textarea"
                                      placeholder="Observaciones, diagnóstico, indicaciones para el dueño…">{{ old('notas', $consulta->notas) }}</textarea>
                            <p class="vet-hint">Estas notas serán visibles para el dueño de la mascota.</p>
                        </div>
                    </div>

                    <div class="form-footer">
                        <div class="vet-btn-row">
                            <a href="{{ route('veterinario.consultas.show', $consulta) }}" class="vet-cancel">
                                Cancelar
                            </a>
                            <button type="submit" class="vet-submit">Guardar cambios ✓</button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>