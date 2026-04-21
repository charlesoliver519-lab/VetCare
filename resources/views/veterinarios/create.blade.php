<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>👨‍⚕️</span>
                    <h2>Registrar Veterinario</h2>
                </div>
                <a href="{{ route('veterinarios.index') }}" class="vet-back-link">← Volver</a>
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

        /* Error */
        .vet-alert-error {
            background: var(--danger-light); color: var(--danger);
            border: 1px solid #f5c2c2; border-left: 4px solid var(--danger);
            padding: 1rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.85rem; margin-bottom: 1.75rem;
        }
        .vet-alert-error ul { margin: 0; padding-left: 1.25rem; }
        .vet-alert-error li { margin-top: 0.25rem; }

        /* Card */
        .vet-form-card {
            background: white; border-radius: 1.5rem;
            box-shadow: var(--card-shadow); overflow: hidden;
        }

        /* Section headers inside form */
        .form-section {
            padding: 1.5rem 2rem 0;
        }
        .form-section-label {
            display: flex; align-items: center; gap: 0.6rem;
            font-family: 'Fraunces', serif;
            font-size: 0.72rem; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--muted);
            margin-bottom: 1.25rem;
        }
        .form-section-label::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }
        .form-section-icon {
            width: 28px; height: 28px; border-radius: 0.5rem;
            background: var(--leaf-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
        }

        .form-footer { padding: 1.5rem 2rem 2rem; }

        /* Fields */
        .vet-field { margin-bottom: 1.2rem; }
        .vet-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem; }

        .vet-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.04em; text-transform: uppercase;
            color: var(--bark-mid); margin-bottom: 0.45rem;
        }
        .vet-label-optional {
            font-size: 0.68rem; font-weight: 400; color: var(--muted);
            text-transform: lowercase; letter-spacing: 0; margin-left: 0.35rem;
        }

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
        .vet-textarea { resize: vertical; min-height: 90px; line-height: 1.55; }

        /* Password hint */
        .vet-hint {
            font-size: 0.72rem; color: var(--muted); margin-top: 0.35rem;
            display: flex; align-items: center; gap: 0.3rem;
        }

        /* Submit */
        .vet-submit {
            width: 100%; padding: 0.85rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: #e8f4ef; border: none; border-radius: 0.75rem;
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
                <form action="{{ route('veterinarios.store') }}" method="POST">
                    @csrf

                    {{-- Sección: Cuenta de acceso --}}
                    <div class="form-section">
                        <div class="form-section-label">
                            <span class="form-section-icon">🔐</span>
                            Cuenta de acceso
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">Nombre completo</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="vet-input" placeholder="Dr. Juan Pérez" required>
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="vet-input" placeholder="correo@clinica.com" required>
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">Contraseña</label>
                            <input type="password" name="password"
                                   class="vet-input" placeholder="Mínimo 8 caracteres" required>
                            <p class="vet-hint">🔒 El veterinario podrá cambiarla desde su perfil.</p>
                        </div>
                    </div>

                    {{-- Sección: Perfil profesional --}}
                    <div class="form-section" style="margin-top: 0.5rem;">
                        <div class="form-section-label">
                            <span class="form-section-icon">🩺</span>
                            Perfil profesional
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">Especialidad</label>
                            <input type="text" name="especialidad" value="{{ old('especialidad') }}"
                                   class="vet-input" placeholder="Ej: Cirugía, Dermatología, General…" required>
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">
                                Teléfono
                                <span class="vet-label-optional">(opcional)</span>
                            </label>
                            <input type="text" name="telefono" value="{{ old('telefono') }}"
                                   class="vet-input" placeholder="+52 55 0000 0000">
                        </div>

                        <div class="vet-field">
                            <label class="vet-label">
                                Descripción
                                <span class="vet-label-optional">(opcional)</span>
                            </label>
                            <textarea name="descripcion" class="vet-textarea"
                                      placeholder="Breve bio, años de experiencia, enfoque…">{{ old('descripcion') }}</textarea>
                        </div>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="vet-submit">Registrar veterinario 🩺</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>