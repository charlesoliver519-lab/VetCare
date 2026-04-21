<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>🏠</span>
                    <h2>Dashboard</h2>
                </div>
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
            --text:         #2c2417;
            --muted:        #8a7360;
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

        .vet-page { padding: 3rem 0; background: var(--cream); min-height: 100vh; }
        .vet-container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }

        .redirect-card {
            background: white; border-radius: 1.5rem;
            box-shadow: var(--card-shadow);
            padding: 3rem 2rem; text-align: center;
            max-width: 28rem; margin: 0 auto;
            border-top: 4px solid var(--golden);
        }
        .redirect-icon { font-size: 3.5rem; margin-bottom: 1rem; }
        .redirect-title {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem; font-weight: 700; color: var(--text); margin-bottom: 0.5rem;
        }
        .redirect-text { font-size: 0.9rem; color: var(--muted); margin-bottom: 1.75rem; line-height: 1.6; }

        .redirect-btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: var(--cream); font-weight: 700; font-size: 0.9rem;
            padding: 0.75rem 1.5rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s;
        }
        .redirect-btn:hover { opacity: 0.85; }
    </style>

    <div class="vet-page">
        <div class="vet-container">
            <div class="redirect-card">
                <div class="redirect-icon">🐾</div>
                <h2 class="redirect-title">¡Bienvenido, {{ auth()->user()->name }}!</h2>
                <p class="redirect-text">
                    Has iniciado sesión correctamente. Serás redirigido a tu panel en un momento.
                </p>
                @php
                    $role = auth()->user()->role;
                    $panelRoute = match($role) {
                        'admin'       => route('admin.dashboard'),
                        'veterinario' => route('veterinario.dashboard'),
                        default       => route('dueno.dashboard'),
                    };
                @endphp
                <a href="{{ $panelRoute }}" class="redirect-btn">
                    Ir a mi panel →
                </a>
            </div>
        </div>
    </div>

    <script>
        // Auto-redirect after 1.5s
        setTimeout(() => { window.location.href = "{{ $panelRoute }}"; }, 1500);
    </script>
</x-app-layout>