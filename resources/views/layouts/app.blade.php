<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VetCare') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,700;1,400;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* ── Reset & global tokens ── */
            *, *::before, *::after { box-sizing: border-box; }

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
                --card-shadow:  0 4px 24px rgba(92,61,46,0.10);
            }

            html { scroll-behavior: smooth; }

            body {
                font-family: 'DM Sans', sans-serif;
                background: var(--cream);
                color: var(--text);
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                min-height: 100vh;
            }

            /* ── Scrollbar ── */
            ::-webkit-scrollbar { width: 7px; height: 7px; }
            ::-webkit-scrollbar-track { background: var(--cream); }
            ::-webkit-scrollbar-thumb {
                background: var(--warm-tan); border-radius: 999px;
            }
            ::-webkit-scrollbar-thumb:hover { background: var(--bark-mid); }

            /* ── Alpine cloak ── */
            [x-cloak] { display: none !important; }

            /* ── Page wrapper ── */
            .app-shell {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            /* ── Header slot ──
               Individual views inject their own styled header via <x-slot name="header">.
               This wrapper is a transparent pass-through — no extra chrome. */
            .app-header { }

            /* ── Main content ── */
            .app-main {
                flex: 1;
            }

            /* ── Subtle page footer ── */
            .app-footer {
                text-align: center;
                padding: 1.5rem;
                font-size: 0.72rem;
                color: rgba(44,36,23,0.28);
                border-top: 1px solid var(--warm-tan);
                background: var(--cream);
            }
        </style>
    </head>

    <body>
        <div class="app-shell">

            {{-- Navigation bar --}}
            @include('layouts.navigation')

            {{-- Page heading (injected by each view's header slot) --}}
            @isset($header)
                <div class="app-header">
                    {{ $header }}
                </div>
            @endisset

            {{-- Page content --}}
            <main class="app-main">
                {{ $slot }}
            </main>

            {{-- Minimal footer --}}
            <footer class="app-footer">
                © {{ date('Y') }} VetCare · Todos los derechos reservados
            </footer>

        </div>
    </body>
</html>
