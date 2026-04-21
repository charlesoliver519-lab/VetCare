<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · VetCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream:        #faf6f0;
            --warm-tan:     #e8d9c4;
            --bark:         #5c3d2e;
            --bark-mid:     #7a5240;
            --leaf:         #3d7a5c;
            --leaf-light:   #edf7f2;
            --golden:       #c88b2f;
            --golden-light: #fdf3e3;
            --danger:       #b84040;
            --danger-light: #fdeaea;
            --text:         #2c2417;
            --muted:        #8a7360;
            --border:       #e2d5c3;
            --card-shadow:  0 8px 40px rgba(92,61,46,0.14);
        }

        body {
            background: var(--cream); font-family: 'DM Sans', sans-serif;
            min-height: 100vh; display: flex; flex-direction: column;
        }
        body::before {
            content: '';
            position: fixed; inset: 0; pointer-events: none;
            background:
                radial-gradient(ellipse at 80% 10%, rgba(200,139,47,0.08) 0%, transparent 55%),
                radial-gradient(ellipse at 10% 90%, rgba(61,122,92,0.08) 0%, transparent 55%);
        }

        .auth-page {
            flex: 1; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 2.5rem 1.5rem; position: relative; z-index: 1;
        }

        .auth-brand {
            display: flex; align-items: center; gap: 0.65rem;
            text-decoration: none; margin-bottom: 2rem;
        }
        .auth-brand-icon {
            width: 42px; height: 42px; border-radius: 0.75rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
        }
        .auth-brand-name {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem; font-weight: 700; color: var(--bark);
        }

        .auth-card {
            background: white; border-radius: 1.5rem;
            box-shadow: var(--card-shadow);
            width: 100%; max-width: 26rem; overflow: hidden;
        }
        .auth-card-header {
            padding: 2rem 2rem 1.5rem;
            border-bottom: 1px solid #f5ede4;
        }
        .auth-card-header h1 {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem; font-weight: 700; color: var(--text); margin-bottom: 0.3rem;
        }
        .auth-card-header p { font-size: 0.85rem; color: var(--muted); }
        .auth-card-body { padding: 1.75rem 2rem 2rem; }

        .auth-error {
            background: var(--danger-light); color: var(--danger);
            border: 1px solid #f5c2c2; border-left: 3px solid var(--danger);
            padding: 0.75rem 1rem; border-radius: 0.6rem;
            font-size: 0.82rem; margin-bottom: 1.25rem;
        }

        /* Field grid for 2-col rows */
        .auth-field { margin-bottom: 1.1rem; }
        .auth-field-row {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 0.85rem; margin-bottom: 1.1rem;
        }
        .auth-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.04em; text-transform: uppercase;
            color: var(--bark-mid); margin-bottom: 0.4rem;
        }
        .auth-input {
            width: 100%; padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--border); border-radius: 0.65rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.92rem; color: var(--text);
            background: white; transition: border-color 0.15s, box-shadow 0.15s;
            box-sizing: border-box;
        }
        .auth-input:focus {
            outline: none; border-color: var(--golden);
            box-shadow: 0 0 0 3px rgba(200,139,47,0.12);
        }
        .auth-input-error { border-color: var(--danger) !important; }
        .auth-field-error { font-size: 0.75rem; color: var(--danger); margin-top: 0.35rem; }

        /* Password strength visual */
        .pw-strength { margin-top: 0.4rem; display: flex; gap: 0.25rem; }
        .pw-bar {
            flex: 1; height: 3px; border-radius: 999px;
            background: var(--border); transition: background 0.3s;
        }
        .pw-hint { font-size: 0.7rem; color: var(--muted); margin-top: 0.3rem; }

        /* Terms notice */
        .auth-terms {
            font-size: 0.75rem; color: var(--muted); text-align: center;
            margin-bottom: 1.25rem; line-height: 1.5;
        }
        .auth-terms a { color: var(--bark); font-weight: 600; text-decoration: none; }

        .auth-submit {
            width: 100%; padding: 0.85rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: var(--cream); border: none; border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.95rem; font-weight: 700;
            cursor: pointer; transition: opacity 0.15s;
        }
        .auth-submit:hover { opacity: 0.88; }

        .auth-footer {
            text-align: center; margin-top: 1.5rem;
            font-size: 0.82rem; color: var(--muted);
        }
        .auth-footer a {
            color: var(--bark); font-weight: 700; text-decoration: none; transition: opacity 0.15s;
        }
        .auth-footer a:hover { opacity: 0.75; }

        .auth-watermark {
            position: fixed; bottom: 2rem; right: 2rem;
            font-size: 6rem; opacity: 0.04; pointer-events: none; user-select: none;
        }
    </style>
</head>
<body>

    <div class="auth-page">

        <a href="/" class="auth-brand">
            <div class="auth-brand-icon">🐾</div>
            <span class="auth-brand-name">VetCare</span>
        </a>

        <div class="auth-card">
            <div class="auth-card-header">
                <h1>Crea tu cuenta</h1>
                <p>Únete y empieza a cuidar mejor a tus mascotas</p>
            </div>
            <div class="auth-card-body">

                @if($errors->any())
                    <div class="auth-error">
                        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Nombre --}}
                    <div class="auth-field">
                        <label for="name" class="auth-label">Nombre completo</label>
                        <input id="name" type="text" name="name"
                               value="{{ old('name') }}"
                               class="auth-input {{ $errors->has('name') ? 'auth-input-error' : '' }}"
                               placeholder="Juan Pérez"
                               required autofocus autocomplete="name">
                        @error('name')
                            <p class="auth-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="auth-field">
                        <label for="email" class="auth-label">Correo electrónico</label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email') }}"
                               class="auth-input {{ $errors->has('email') ? 'auth-input-error' : '' }}"
                               placeholder="tu@correo.com"
                               required autocomplete="username">
                        @error('email')
                            <p class="auth-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contraseñas --}}
                    <div class="auth-field-row">
                        <div>
                            <label for="password" class="auth-label">Contraseña</label>
                            <input id="password" type="password" name="password"
                                   class="auth-input {{ $errors->has('password') ? 'auth-input-error' : '' }}"
                                   placeholder="••••••••"
                                   required autocomplete="new-password"
                                   oninput="checkStrength(this.value)">
                            <div class="pw-strength">
                                <div class="pw-bar" id="bar1"></div>
                                <div class="pw-bar" id="bar2"></div>
                                <div class="pw-bar" id="bar3"></div>
                                <div class="pw-bar" id="bar4"></div>
                            </div>
                            @error('password')
                                <p class="auth-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="auth-label">Confirmar</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="auth-input"
                                   placeholder="••••••••"
                                   required autocomplete="new-password">
                        </div>
                    </div>
                    <p class="pw-hint" id="pw-hint">Mínimo 8 caracteres.</p>

                    <button type="submit" class="auth-submit" style="margin-top:1.25rem">
                        Crear cuenta gratis →
                    </button>
                </form>

            </div>
        </div>

        <p class="auth-footer">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Inicia sesión</a>
        </p>

    </div>

    <div class="auth-watermark">🐾</div>

    <script>
        const colors  = ['#e2d5c3','#c88b2f','#e5a94a','#3d7a5c'];
        const hints   = ['','Muy débil','Débil','Buena','Segura 🔒'];
        const hintColors = ['','#b84040','#c88b2f','#2e5c7a','#3d7a5c'];

        function checkStrength(val) {
            let score = 0;
            if (val.length >= 8)               score++;
            if (/[A-Z]/.test(val))             score++;
            if (/[0-9]/.test(val))             score++;
            if (/[^A-Za-z0-9]/.test(val))      score++;
            for (let i = 1; i <= 4; i++) {
                const bar = document.getElementById('bar' + i);
                bar.style.background = i <= score ? colors[score - 1] : 'var(--border)';
            }
            const hint = document.getElementById('pw-hint');
            hint.textContent = val.length === 0 ? 'Mínimo 8 caracteres.' : (hints[score] || '');
            hint.style.color = val.length === 0 ? 'var(--muted)' : hintColors[score];
        }
    </script>

</body>
</html>