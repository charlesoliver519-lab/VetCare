<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>✏️</span>
                    <h2>Editar Mascota</h2>
                </div>
                <a href="{{ route('dueno.mascotas.index') }}" class="vet-back-link">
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
        .vet-back-link {
            font-size: 0.82rem; font-weight: 600;
            color: rgba(250,246,240,0.7); text-decoration: none;
            transition: color 0.15s;
        }
        .vet-back-link:hover { color: #faf6f0; }

        .vet-page { padding: 3rem 0; background: var(--cream); min-height: 100vh; }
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

        /* Pet identity banner */
        .pet-banner {
            display: flex; align-items: center; gap: 1.25rem;
            background: white; border-radius: 1.25rem;
            padding: 1.25rem 1.5rem; margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--golden);
        }
        .pet-banner-photo {
            width: 60px; height: 60px; border-radius: 50%;
            object-fit: cover; flex-shrink: 0;
            border: 3px solid var(--warm-tan);
        }
        .pet-banner-placeholder {
            width: 60px; height: 60px; border-radius: 50%;
            background: var(--golden-light); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem; border: 3px solid var(--warm-tan);
        }
        .pet-banner-info p { margin: 0; font-size: 0.8rem; color: var(--muted); }
        .pet-banner-info strong {
            font-family: 'Fraunces', serif;
            font-size: 1.2rem; font-weight: 700; color: var(--text);
            display: block;
        }

        /* Card */
        .vet-form-card {
            background: white; border-radius: 1.5rem;
            box-shadow: var(--card-shadow); overflow: hidden;
        }
        .vet-form-header { padding: 1.75rem 2rem 0; }
        .vet-form-header h3 {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem; font-weight: 700;
            color: var(--text); margin: 0 0 0.35rem;
        }
        .vet-form-header p { font-size: 0.85rem; color: var(--muted); margin: 0; }
        .vet-form-divider { height: 1px; background: var(--warm-tan); margin: 1.25rem 0 0; }
        .vet-form-body { padding: 1.75rem 2rem 2rem; }

        /* Fields */
        .vet-field { margin-bottom: 1.25rem; }
        .vet-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem; }

        .vet-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.04em; text-transform: uppercase;
            color: var(--bark-mid); margin-bottom: 0.45rem;
        }

        .vet-input, .vet-select {
            width: 100%; padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--border); border-radius: 0.65rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem; color: var(--text); background: white;
            transition: border-color 0.15s, box-shadow 0.15s;
            box-sizing: border-box;
        }
        .vet-input:focus, .vet-select:focus {
            outline: none; border-color: var(--golden);
            box-shadow: 0 0 0 3px rgba(200,139,47,0.12);
        }
        .vet-select {
            appearance: none; cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%238a7360' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 0.75rem center;
            background-size: 1rem; padding-right: 2.5rem;
        }

        /* Species selector */
        .species-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: 0.5rem; margin-bottom: 1.25rem; }
        .species-option input[type="radio"] { display: none; }
        .species-option label {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 0.2rem; padding: 0.65rem 0.25rem;
            border: 1.5px solid var(--border); border-radius: 0.75rem;
            cursor: pointer; font-size: 0.7rem; color: var(--muted);
            font-weight: 500; transition: all 0.15s;
        }
        .species-option label span.ico { font-size: 1.5rem; }
        .species-option input:checked + label {
            border-color: var(--golden); background: var(--golden-light); color: var(--golden);
        }
        .species-option label:hover { border-color: var(--warm-tan); background: #fdf8f2; }

        /* Current photo */
        .current-photo-wrap {
            display: flex; align-items: center; gap: 1rem;
            background: var(--golden-light); border-radius: 0.75rem;
            padding: 0.9rem 1.1rem; margin-bottom: 0.75rem;
        }
        .current-photo-wrap img {
            width: 56px; height: 56px; object-fit: cover; border-radius: 0.5rem;
            border: 2px solid var(--warm-tan);
        }
        .current-photo-wrap p { margin: 0; font-size: 0.8rem; color: var(--bark-mid); }
        .current-photo-wrap strong { display: block; font-size: 0.85rem; color: var(--bark); }

        /* File upload */
        .vet-file-label {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 0.5rem; padding: 1.25rem;
            border: 2px dashed var(--border); border-radius: 0.75rem;
            cursor: pointer; transition: all 0.15s;
            color: var(--muted); font-size: 0.85rem; text-align: center;
        }
        .vet-file-label:hover { border-color: var(--golden); background: var(--golden-light); }
        .vet-file-label .file-icon { font-size: 1.75rem; }
        input[type="file"].vet-file-input { display: none; }

        /* Buttons */
        .vet-btn-row { display: flex; gap: 0.75rem; margin-top: 0.5rem; }
        .vet-submit {
            flex: 1; padding: 0.85rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: var(--cream); border: none; border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem; font-weight: 700;
            cursor: pointer; transition: opacity 0.15s;
        }
        .vet-submit:hover { opacity: 0.88; }
        .vet-cancel {
            padding: 0.85rem 1.5rem;
            background: white; color: var(--muted);
            border: 1.5px solid var(--border); border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem; font-weight: 600;
            text-decoration: none;
            display: flex; align-items: center; transition: all 0.15s;
        }
        .vet-cancel:hover { background: var(--cream); border-color: var(--warm-tan); }
    </style>

    <div class="vet-page">
        <div class="vet-container">

            @if($errors->any())
                <div class="vet-alert-error">
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- Pet identity banner --}}
            <div class="pet-banner">
                @if($mascota->foto)
                    <img src="{{ asset('storage/'.$mascota->foto) }}"
                         alt="{{ $mascota->nombre }}" class="pet-banner-photo">
                @else
                    @php $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦']; @endphp
                    <div class="pet-banner-placeholder">{{ $emojis[$mascota->especie] ?? '🐾' }}</div>
                @endif
                <div class="pet-banner-info">
                    <p>Editando a</p>
                    <strong>{{ $mascota->nombre }}</strong>
                </div>
            </div>

            <div class="vet-form-card">
                <div class="vet-form-header">
                    <h3>Actualizar datos</h3>
                    <p>Modifica la información de tu mascota.</p>
                    <div class="vet-form-divider"></div>
                </div>
                <div class="vet-form-body">

                    <form action="{{ route('dueno.mascotas.update', $mascota) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nombre --}}
                        <div class="vet-field">
                            <label class="vet-label">Nombre</label>
                            <input type="text" name="nombre"
                                   value="{{ old('nombre', $mascota->nombre) }}"
                                   class="vet-input" required>
                        </div>

                        {{-- Especie --}}
                        <div class="vet-field">
                            <label class="vet-label">Especie</label>
                            <div class="species-grid">
                                @foreach(['perro'=>['🐶','Perro'],'gato'=>['🐱','Gato'],'conejo'=>['🐰','Conejo'],'ave'=>['🐦','Ave'],'otro'=>['🐾','Otro']] as $val=>$data)
                                <div class="species-option">
                                    <input type="radio" name="especie" id="especie_{{ $val }}"
                                           value="{{ $val }}"
                                           {{ old('especie', $mascota->especie) == $val ? 'checked' : '' }}>
                                    <label for="especie_{{ $val }}">
                                        <span class="ico">{{ $data[0] }}</span>
                                        {{ $data[1] }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Raza --}}
                        <div class="vet-field">
                            <label class="vet-label">Raza</label>
                            <input type="text" name="raza"
                                   value="{{ old('raza', $mascota->raza) }}"
                                   class="vet-input">
                        </div>

                        {{-- Edad y Sexo --}}
                        <div class="vet-field-row">
                            <div>
                                <label class="vet-label">Edad (años)</label>
                                <input type="number" name="edad"
                                       value="{{ old('edad', $mascota->edad) }}"
                                       class="vet-input" min="0">
                            </div>
                            <div>
                                <label class="vet-label">Sexo</label>
                                <select name="sexo" class="vet-select">
                                    <option value="">-- Seleccionar --</option>
                                    <option value="macho"  {{ old('sexo',$mascota->sexo)=='macho'  ? 'selected':'' }}>♂ Macho</option>
                                    <option value="hembra" {{ old('sexo',$mascota->sexo)=='hembra' ? 'selected':'' }}>♀ Hembra</option>
                                </select>
                            </div>
                        </div>

                        {{-- Foto actual --}}
                        @if($mascota->foto)
                            <div class="vet-field">
                                <label class="vet-label">Foto actual</label>
                                <div class="current-photo-wrap">
                                    <img src="{{ asset('storage/'.$mascota->foto) }}" alt="Foto actual">
                                    <div>
                                        <strong>Foto vigente</strong>
                                        <p>Sube una nueva imagen para reemplazarla.</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Nueva foto --}}
                        <div class="vet-field">
                            <label class="vet-label">{{ $mascota->foto ? 'Cambiar foto' : 'Subir foto' }}</label>
                            <label class="vet-file-label" for="foto_input">
                                <span class="file-icon">📷</span>
                                <span id="file-name-label">Haz clic para seleccionar imagen</span>
                                <span style="font-size:0.75rem; color:var(--warm-tan)">JPG, PNG · máx. 2MB</span>
                            </label>
                            <input type="file" name="foto" id="foto_input"
                                   class="vet-file-input" accept="image/*"
                                   onchange="document.getElementById('file-name-label').textContent = this.files[0]?.name || 'Haz clic para seleccionar imagen'">
                        </div>

                        <div class="vet-btn-row">
                            <a href="{{ route('dueno.mascotas.index') }}" class="vet-cancel">Cancelar</a>
                            <button type="submit" class="vet-submit">Actualizar mascota ✓</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>