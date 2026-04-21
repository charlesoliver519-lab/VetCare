<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VetCare — Teleconsultas Veterinarias</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,700;1,400;1,700&family=DM+Sans:wght@300;400;500;600&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
            --text:         #2c2417;
            --muted:        #8a7360;
        }

        html { scroll-behavior: smooth; }
        body { background: var(--cream); font-family: 'DM Sans', sans-serif; color: var(--text); }

        /* ── NAV ── */
        nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(250,246,240,0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--warm-tan);
            padding: 0 2rem;
            display: flex; align-items: center; justify-content: space-between;
            height: 64px;
        }
        .nav-brand {
            display: flex; align-items: center; gap: 0.6rem;
            text-decoration: none;
        }
        .nav-brand-icon {
            width: 36px; height: 36px; border-radius: 0.6rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .nav-brand-name {
            font-family: 'Fraunces', serif;
            font-size: 1.25rem; font-weight: 700;
            color: var(--bark);
        }
        .nav-actions { display: flex; align-items: center; gap: 0.75rem; }
        .nav-link {
            font-size: 0.85rem; font-weight: 500; color: var(--muted);
            text-decoration: none; padding: 0.45rem 0.85rem; border-radius: 999px;
            transition: all 0.15s;
        }
        .nav-link:hover { color: var(--bark); background: var(--warm-tan); }
        .nav-cta {
            font-size: 0.85rem; font-weight: 700;
            background: var(--bark); color: var(--cream);
            padding: 0.5rem 1.1rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s;
        }
        .nav-cta:hover { opacity: 0.85; }

        /* ── HERO ── */
        .hero {
            min-height: calc(100vh - 64px);
            display: flex; align-items: center;
            padding: 5rem 2rem 4rem;
            position: relative; overflow: hidden;
        }
        /* Decorative blobs */
        .hero::before {
            content: '';
            position: absolute; top: -80px; right: -100px;
            width: 520px; height: 520px; border-radius: 50%;
            background: radial-gradient(circle, rgba(200,139,47,0.10) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute; bottom: -60px; left: -80px;
            width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(61,122,92,0.10) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-inner {
            max-width: 56rem; margin: 0 auto;
            display: grid; grid-template-columns: 1fr;
            gap: 3rem; align-items: center; position: relative; z-index: 1;
        }
        @media(min-width:900px) { .hero-inner { grid-template-columns: 1fr 1fr; } }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: var(--golden-light); color: var(--golden);
            border: 1px solid rgba(200,139,47,0.25);
            font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            padding: 0.35rem 0.9rem; border-radius: 999px; margin-bottom: 1.25rem;
        }
        .hero-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(2.4rem, 5vw, 3.4rem);
            font-weight: 700; line-height: 1.1;
            color: var(--text); margin-bottom: 1.25rem;
            letter-spacing: -0.02em;
        }
        .hero-title em { font-style: italic; color: var(--leaf); }
        .hero-subtitle {
            font-size: 1.05rem; color: var(--muted);
            line-height: 1.65; max-width: 36rem; margin-bottom: 2rem;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: linear-gradient(135deg, var(--bark), var(--bark-mid));
            color: var(--cream); font-weight: 700; font-size: 0.95rem;
            padding: 0.8rem 1.75rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s;
            box-shadow: 0 4px 16px rgba(92,61,46,0.25);
        }
        .btn-primary:hover { opacity: 0.88; }
        .btn-outline {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: white; color: var(--bark);
            border: 1.5px solid var(--warm-tan);
            font-weight: 600; font-size: 0.95rem;
            padding: 0.8rem 1.75rem; border-radius: 999px;
            text-decoration: none; transition: all 0.15s;
        }
        .btn-outline:hover { border-color: var(--bark); background: var(--golden-light); }

        /* Hero visual */
        .hero-visual {
            display: flex; flex-direction: column; gap: 1rem;
        }
        .hero-card {
            background: white; border-radius: 1.25rem;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 4px 24px rgba(92,61,46,0.10);
            display: flex; align-items: center; gap: 1rem;
            border-left: 4px solid var(--golden);
            transition: transform 0.3s ease;
        }
        .hero-card:nth-child(2) { border-left-color: var(--leaf); margin-left: 1.5rem; }
        .hero-card:nth-child(3) { border-left-color: var(--bark); }
        .hero-card:hover { transform: translateX(4px); }
        .hero-card-icon {
            width: 42px; height: 42px; border-radius: 0.75rem;
            flex-shrink: 0; display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
        }
        .ic-gold { background: var(--golden-light); }
        .ic-leaf { background: var(--leaf-light); }
        .ic-bark { background: #f0ebe5; }
        .hero-card-text p { margin: 0; font-size: 0.72rem; color: var(--muted); }
        .hero-card-text strong { font-size: 0.9rem; font-weight: 600; color: var(--text); display: block; }

        /* ── FEATURES ── */
        .features {
            padding: 6rem 2rem;
            background: white;
            border-top: 1px solid var(--warm-tan);
        }
        .section-label {
            text-align: center;
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.12em; color: var(--golden); margin-bottom: 0.75rem;
        }
        .section-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 700;
            text-align: center; color: var(--text); margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }
        .section-subtitle {
            text-align: center; font-size: 0.95rem; color: var(--muted);
            max-width: 34rem; margin: 0 auto 3.5rem;
        }
        .features-grid {
            max-width: 56rem; margin: 0 auto;
            display: grid; grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media(min-width:640px)  { .features-grid { grid-template-columns: repeat(2,1fr); } }
        @media(min-width:900px)  { .features-grid { grid-template-columns: repeat(3,1fr); } }

        .feature-card {
            background: var(--cream); border-radius: 1.25rem;
            padding: 1.75rem; border: 1.5px solid var(--warm-tan);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(92,61,46,0.12);
            border-color: var(--golden);
        }
        .feature-icon {
            width: 52px; height: 52px; border-radius: 1rem; margin-bottom: 1.1rem;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .fi-gold { background: var(--golden-light); }
        .fi-leaf { background: var(--leaf-light); }
        .fi-bark { background: #f0ebe5; }
        .feature-title {
            font-family: 'Fraunces', serif;
            font-size: 1.1rem; font-weight: 700; color: var(--text); margin-bottom: 0.5rem;
        }
        .feature-text { font-size: 0.875rem; color: var(--muted); line-height: 1.6; }

        /* ── HOW IT WORKS ── */
        .how {
            padding: 6rem 2rem;
            background: linear-gradient(180deg, var(--cream) 0%, #f0ebe3 100%);
            border-top: 1px solid var(--warm-tan);
        }
        .steps {
            max-width: 48rem; margin: 0 auto;
            display: flex; flex-direction: column; gap: 0;
        }
        .step {
            display: flex; gap: 1.5rem; padding: 1.75rem 0;
            border-bottom: 1px dashed var(--warm-tan);
        }
        .step:last-child { border-bottom: none; }
        .step-number {
            flex-shrink: 0; width: 44px; height: 44px;
            border-radius: 50%; background: var(--bark);
            color: var(--cream); font-family: 'Fraunces', serif;
            font-size: 1.15rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            margin-top: 0.2rem;
        }
        .step-title {
            font-family: 'Fraunces', serif;
            font-size: 1.1rem; font-weight: 700; color: var(--text); margin-bottom: 0.35rem;
        }
        .step-text { font-size: 0.875rem; color: var(--muted); line-height: 1.65; }

        /* ── CTA FOOTER ── */
        .cta-section {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, var(--bark) 0%, var(--bark-mid) 100%);
            text-align: center;
        }
        .cta-section h2 {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.8rem, 4vw, 2.6rem); font-weight: 700;
            color: var(--cream); margin-bottom: 1rem; letter-spacing: -0.02em;
        }
        .cta-section p { font-size: 1rem; color: rgba(250,246,240,0.7); margin-bottom: 2rem; }
        .btn-cta-light {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: var(--golden); color: var(--bark);
            font-weight: 700; font-size: 1rem;
            padding: 0.9rem 2rem; border-radius: 999px;
            text-decoration: none; transition: opacity 0.15s;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .btn-cta-light:hover { opacity: 0.88; }

        /* ── FOOTER ── */
        footer {
            background: var(--text); padding: 2rem;
            text-align: center; font-size: 0.78rem;
            color: rgba(250,246,240,0.4);
        }
        footer span { color: rgba(250,246,240,0.7); }
    </style>
</head>
<body>

    {{-- NAV --}}
    <nav>
        <a href="/" class="nav-brand">
            <div class="nav-brand-icon">🐾</div>
            <span class="nav-brand-name">VetCare</span>
        </a>
        <div class="nav-actions">
            @auth
                <a href="{{ url('/'.auth()->user()->role.'/dashboard') }}" class="nav-cta">
                    Mi panel →
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-link">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="nav-cta">Registrarse</a>
            @endauth
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-inner">
            <div>
                <div class="hero-badge">🩺 Teleconsultas veterinarias</div>
                <h1 class="hero-title">
                    Tu mascota merece la mejor <em>atención</em>
                </h1>
                <p class="hero-subtitle">
                    Consulta con veterinarios especializados sin salir de casa.
                    Registra a tus mascotas, agenda citas y recibe recetas en línea.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('register') }}" class="btn-primary">Comenzar gratis →</a>
                    <a href="{{ route('login') }}" class="btn-outline">Ya tengo cuenta</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-card">
                    <div class="hero-card-icon ic-gold">🐶</div>
                    <div class="hero-card-text">
                        <p>Paciente registrado</p>
                        <strong>Luna · Labrador · 3 años</strong>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-icon ic-leaf">📋</div>
                    <div class="hero-card-text">
                        <p>Consulta confirmada</p>
                        <strong>Hoy · 15:30 h · Dr. Ramírez</strong>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-icon ic-bark">💊</div>
                    <div class="hero-card-text">
                        <p>Receta emitida</p>
                        <strong>Amoxicilina 250mg · 7 días</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURES --}}
    <section class="features">
        <p class="section-label">¿Qué ofrecemos?</p>
        <h2 class="section-title">Todo lo que tu mascota necesita</h2>
        <p class="section-subtitle">
            Una plataforma completa para gestionar la salud de tus animales desde cualquier lugar.
        </p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon fi-gold">🐾</div>
                <h3 class="feature-title">Perfiles de mascotas</h3>
                <p class="feature-text">Guarda el historial clínico completo de cada uno de tus animales con foto, raza y datos de salud.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-leaf">📅</div>
                <h3 class="feature-title">Citas en línea</h3>
                <p class="feature-text">Agenda teleconsultas con el especialista que necesites en el horario que mejor te convenga.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-bark">💊</div>
                <h3 class="feature-title">Recetas digitales</h3>
                <p class="feature-text">El veterinario emite la receta directamente en la plataforma, lista para imprimir o descargar.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-gold">🩺</div>
                <h3 class="feature-title">Veterinarios certificados</h3>
                <p class="feature-text">Nuestro equipo está formado por médicos veterinarios con especialidades en distintas áreas.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-leaf">📂</div>
                <h3 class="feature-title">Historial de consultas</h3>
                <p class="feature-text">Accede en cualquier momento al registro completo de todas las visitas y tratamientos anteriores.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon fi-bark">🔔</div>
                <h3 class="feature-title">Seguimiento de estado</h3>
                <p class="feature-text">Consulta el estado de tu cita en tiempo real: pendiente, en curso, completada o cancelada.</p>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="how">
        <p class="section-label">¿Cómo funciona?</p>
        <h2 class="section-title">Tres pasos, así de fácil</h2>
        <p class="section-subtitle" style="margin-bottom:2.5rem">
            Empieza a usar VetCare en minutos sin necesidad de instalar nada.
        </p>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <div>
                    <h3 class="step-title">Crea tu cuenta y registra a tu mascota</h3>
                    <p class="step-text">Regístrate gratis en menos de un minuto. Luego agrega a tus mascotas con su especie, raza, edad y una foto opcional para personalizar su perfil.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div>
                    <h3 class="step-title">Solicita una consulta con tu veterinario</h3>
                    <p class="step-text">Elige al especialista que más se adapte a las necesidades de tu mascota, selecciona fecha y hora, e indica el motivo de la consulta.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div>
                    <h3 class="step-title">Recibe diagnóstico y receta en línea</h3>
                    <p class="step-text">El veterinario atiende la consulta, registra sus notas clínicas y emite la receta médica directamente en la plataforma para que puedas descargarla.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <h2>¿Listo para empezar?</h2>
        <p>Únete a cientos de dueños que ya cuidan mejor a sus mascotas.</p>
        <a href="{{ route('register') }}" class="btn-cta-light">Crear cuenta gratis 🐾</a>
    </section>

    <footer>
        <p>© {{ date('Y') }} <span>VetCare</span> · Todos los derechos reservados</p>
    </footer>

</body>
</html>