<x-app-layout>
    <x-slot name="header">
        <div class="vet-header-bar">
            <div class="vet-header-inner">
                <div class="vet-header-title">
                    <span>💊</span>
                    <h2>Receta Médica</h2>
                </div>
                <div class="header-actions">
                    <button onclick="window.print()" class="vet-print-btn">🖨️ Imprimir</button>
                    <a href="{{ route(auth()->user()->role.'.consultas.show', $receta->consulta_id) }}"
                       class="vet-back-link">← Volver</a>
                </div>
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
        .header-actions { display: flex; align-items: center; gap: 1rem; }
        .vet-back-link {
            font-size: 0.82rem; font-weight: 600;
            color: rgba(232,244,239,0.7); text-decoration: none; transition: color 0.15s;
        }
        .vet-back-link:hover { color: #e8f4ef; }
        .vet-print-btn {
            font-size: 0.78rem; font-weight: 600;
            background: rgba(255,255,255,0.15); color: #e8f4ef;
            border: 1px solid rgba(255,255,255,0.25); border-radius: 999px;
            padding: 0.4rem 1rem; cursor: pointer; transition: background 0.15s;
        }
        .vet-print-btn:hover { background: rgba(255,255,255,0.25); }

        .vet-page { padding: 3rem 0; background: var(--bg); min-height: 100vh; }
        .vet-container { max-width: 42rem; margin: 0 auto; padding: 0 1.5rem; }

        /* ── Prescription card ── */
        .rx-card {
            background: white; border-radius: 1.5rem;
            box-shadow: var(--card-shadow); overflow: hidden;
        }

        /* Header strip */
        .rx-header {
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            padding: 1.75rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            gap: 1rem;
        }
        .rx-header-left { display: flex; align-items: center; gap: 1rem; }
        .rx-logo {
            width: 48px; height: 48px; border-radius: 50%; flex-shrink: 0;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.3);
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .rx-clinic { color: rgba(232,244,239,0.7); font-size: 0.72rem; letter-spacing: 0.08em; text-transform: uppercase; }
        .rx-title {
            font-family: 'Fraunces', serif; font-size: 1.3rem;
            font-weight: 700; color: #e8f4ef; margin: 0;
        }
        .rx-symbol {
            font-family: 'Fraunces', serif; font-size: 3.5rem;
            font-weight: 700; color: rgba(255,255,255,0.12);
            line-height: 1; letter-spacing: -0.05em; user-select: none;
        }

        /* Patient info strip */
        .rx-patient {
            display: grid; grid-template-columns: repeat(3,1fr);
            background: var(--leaf-light); border-bottom: 1px solid var(--border);
        }
        .rx-patient-cell {
            padding: 1rem 1.25rem;
            border-right: 1px solid var(--border);
        }
        .rx-patient-cell:last-child { border-right: none; }
        .rx-patient-label {
            font-size: 0.68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; color: var(--muted); margin-bottom: 0.25rem;
        }
        .rx-patient-value {
            font-family: 'Fraunces', serif; font-size: 0.95rem;
            font-weight: 700; color: var(--text);
        }

        /* Body */
        .rx-body { padding: 1.75rem 2rem; }

        .rx-section { margin-bottom: 1.75rem; }
        .rx-section:last-child { margin-bottom: 0; }

        .rx-section-header {
            display: flex; align-items: center; gap: 0.65rem;
            margin-bottom: 1rem; padding-bottom: 0.6rem;
            border-bottom: 1.5px solid var(--border);
        }
        .rx-section-icon {
            width: 30px; height: 30px; border-radius: 0.5rem;
            background: var(--leaf-light);
            display: flex; align-items: center; justify-content: center; font-size: 0.9rem;
        }
        .rx-section-title {
            font-family: 'Fraunces', serif; font-size: 1rem;
            font-weight: 700; color: var(--text);
        }

        .rx-content {
            background: #f9fdfc; border: 1.5px solid var(--border);
            border-radius: 0.75rem; padding: 1rem 1.25rem;
            font-size: 0.9rem; color: var(--text); line-height: 1.7;
            white-space: pre-line;
        }

        /* Footer */
        .rx-footer {
            padding: 1.25rem 2rem;
            border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 0.75rem;
        }
        .rx-footer-date {
            font-size: 0.8rem; color: var(--muted);
            display: flex; align-items: center; gap: 0.4rem;
        }
        .rx-signature {
            text-align: right;
        }
        .rx-signature-line {
            width: 140px; height: 1px; background: var(--border);
            margin-bottom: 0.35rem; margin-left: auto;
        }
        .rx-signature-name {
            font-size: 0.75rem; color: var(--muted);
        }
        .rx-signature-title {
            font-size: 0.68rem; color: var(--leaf-mid); font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.06em;
        }

        /* Print styles */
        @media print {
            .vet-header-bar, .no-print { display: none !important; }
            body { background: white; }
            .vet-page { padding: 0; }
            .vet-container { max-width: 100%; padding: 0; }
            .rx-card { border-radius: 0; box-shadow: none; }
            .rx-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .rx-patient { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>

    @php
        $emojis = ['perro'=>'🐶','gato'=>'🐱','conejo'=>'🐰','ave'=>'🐦'];
        $emoji  = $emojis[$receta->consulta->mascota->especie ?? ''] ?? '🐾';
        $fecha  = \Carbon\Carbon::parse($receta->fecha);
    @endphp

    <div class="vet-page">
        <div class="vet-container">

            <div class="rx-card">

                {{-- Prescription header --}}
                <div class="rx-header">
                    <div class="rx-header-left">
                        <div class="rx-logo">🏥</div>
                        <div>
                            <div class="rx-clinic">Clínica Veterinaria</div>
                            <h3 class="rx-title">Receta Médica</h3>
                        </div>
                    </div>
                    <div class="rx-symbol">Rx</div>
                </div>

                {{-- Patient strip --}}
                <div class="rx-patient">
                    <div class="rx-patient-cell">
                        <div class="rx-patient-label">Paciente</div>
                        <div class="rx-patient-value">
                            {{ $emoji }} {{ $receta->consulta->mascota->nombre }}
                        </div>
                    </div>
                    <div class="rx-patient-cell">
                        <div class="rx-patient-label">Especie</div>
                        <div class="rx-patient-value">
                            {{ ucfirst($receta->consulta->mascota->especie ?? '—') }}
                        </div>
                    </div>
                    <div class="rx-patient-cell">
                        <div class="rx-patient-label">Veterinario</div>
                        <div class="rx-patient-value" style="font-size:0.82rem">
                            {{ $receta->consulta->veterinario->user->name }}
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="rx-body">

                    <div class="rx-section">
                        <div class="rx-section-header">
                            <div class="rx-section-icon">💊</div>
                            <span class="rx-section-title">Medicamentos prescritos</span>
                        </div>
                        <div class="rx-content">{{ $receta->medicamentos }}</div>
                    </div>

                    <div class="rx-section">
                        <div class="rx-section-header">
                            <div class="rx-section-icon">📋</div>
                            <span class="rx-section-title">Instrucciones de uso</span>
                        </div>
                        <div class="rx-content">{{ $receta->instrucciones }}</div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="rx-footer">
                    <div class="rx-footer-date">
                        📅 Emitida el {{ $fecha->format('d \d\e F \d\e Y') }}
                    </div>
                    <div class="rx-signature">
                        <div class="rx-signature-line"></div>
                        <div class="rx-signature-name">{{ $receta->consulta->veterinario->user->name }}</div>
                        <div class="rx-signature-title">Médico Veterinario · {{ $receta->consulta->veterinario->especialidad }}</div>
                    </div>
                </div>

            </div>

            {{-- Back button (hidden on print) --}}
            <div class="no-print" style="margin-top:1.25rem; text-align:center">
                <a href="{{ route(auth()->user()->role.'.consultas.show', $receta->consulta_id) }}"
                   style="font-size:0.85rem; color:var(--muted); text-decoration:none; font-weight:600">
                    ← Volver a la consulta
                </a>
            </div>

        </div>
    </div>
</x-app-layout>