@php
    // Отримуємо контент головної сторінки з бази даних
    $pageData = \App\Models\Page::where('slug', 'home')->first();
@endphp

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageData->title ?? 'SafeZone — Твій надійний щит у цифровому світі' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3a5cff;
            --primary-dark: #2545d6;
            --pink-bg: #fbcfe8;
            --text-dark: #111827;
            --text-muted: #4b5563;
            --section-bg: #ffffff;
            --sos-red: #ef4444;
            --footer-bg: #0f172a;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #fcfcfd;
        }

        /* HEADER */
        header {
            background-color: rgba(251, 207, 232, 0.8);
            backdrop-filter: blur(12px);
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-area img {
            height: 44px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo-text {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text-dark);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        nav a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        nav a:not(.sos-nav):hover {
            color: var(--primary);
            transform: translateY(-1px);
        }

        .sos-nav {
            background: var(--sos-red);
            color: white !important;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 11px !important;
            animation: pulse-red 2s infinite;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        @keyframes pulse-red {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.03); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-auth {
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 13px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-login { background: white; border: 1px solid #e5e7eb; color: var(--text-dark); }
        .btn-login:hover { background: #f9fafb; border-color: #d1d5db; }
        .btn-register { background: var(--text-dark); color: white !important; }
        .btn-register:hover { background: #000; transform: translateY(-2px); }

        /* HERO SECTION */
        .hero {
            text-align: center;
            padding: 120px 20px 80px;
            background: radial-gradient(circle at top, var(--pink-bg) 0%, #fcfcfd 60%);
        }

        .hero h1 { 
            font-size: clamp(40px, 8vw, 64px); 
            margin-bottom: 20px; 
            font-weight: 800; 
            letter-spacing: -2px;
            line-height: 1.1;
        }

        .hero p {
            font-size: clamp(16px, 2vw, 20px);
            color: var(--text-muted);
            max-width: 750px;
            margin: 0 auto 40px;
            font-weight: 500;
        }

        .btn-group { display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; }

        .btn-main {
            padding: 16px 40px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 800;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-cta { 
            background: var(--primary); 
            color: white; 
            box-shadow: 0 15px 30px rgba(58, 92, 255, 0.25); 
        }
        .btn-cta:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(58, 92, 255, 0.35); }

        .btn-outline { 
            background: white; 
            color: var(--text-dark); 
            border: 2px solid #e5e7eb; 
        }
        .btn-outline:hover { background: #f9fafb; border-color: var(--text-dark); transform: translateY(-4px); }

        /* CONTENT SECTIONS */
        .section { padding: 80px 10%; background: var(--section-bg); }

        .card-main {
            background: white;
            padding: 50px;
            border-radius: 40px;
            box-shadow: 0 40px 100px rgba(0,0,0,0.03);
            margin-bottom: 50px;
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
        }

        .card-main::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 8px; height: 100%;
            background: var(--primary);
        }

        h2 { font-size: 32px; font-weight: 800; letter-spacing: -1px; margin-top: 0; }

        /* STATS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .stat-item { 
            background: #ffffff; 
            padding: 40px 20px; 
            border-radius: 30px; 
            text-align: center; 
            border: 1px solid #f3f4f6;
            transition: 0.3s;
        }
        .stat-item:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

        .stat-item h3 { font-size: 48px; color: var(--primary); margin: 0; font-weight: 800; letter-spacing: -2px; }
        .stat-item p { font-weight: 700; color: var(--text-muted); text-transform: uppercase; font-size: 14px; margin-top: 5px; }

        /* PANIC BUTTON */
        .panic-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #111827;
            color: white;
            padding: 18px 30px;
            border-radius: 20px;
            border: none;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panic-btn:hover { background: var(--sos-red); transform: scale(1.05) rotate(-1deg); }

        @media (max-width: 768px) {
            nav { display: none; }
            .hero h1 { font-size: 42px; }
            .section { padding: 60px 5%; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-area">
            <img src="{{ asset('logo.jpg') }}" alt="SafeZone Logo">
            <span class="logo-text">SafeZone</span>
        </div>
        <nav>
            <a href="{{ url('/') }}">Головна</a>
            <a href="{{ route('about') }}">Про проєкт</a>
            <a href="{{ route('help') }}">Допомога</a>
            <a href="{{ route('contacts') }}">Контакти</a>
            <a href="{{ route('news') }}">Новини</a>
            <a href="{{ route('stories') }}">Реальні історії</a>
            <a href="tel:116111" class="sos-nav">🚨 SOS 116 111</a>

            <div class="auth-buttons">
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ url('/dashboard') }}" class="btn-auth btn-login">Адмінка</a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn-auth btn-login">Мій Кабінет</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-auth btn-register" style="cursor: pointer; border: none;">ВИЙТИ</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-auth btn-login">Вхід</a>
                    <a href="{{ route('register') }}" class="btn-auth btn-register">Реєстрація</a>
                @endauth
            </div>
        </nav>
    </header>

    <div class="hero">
        <h1>{{ $pageData->title ?? 'Твій простір цифрової безпеки' }}</h1>
        <p>
            {{ $pageData->content ?? 'Інтернет може бути небезпечним, але ти не мусиш залишатися з проблемами наодинці. Ми допоможемо тобі розпізнати маніпуляції, захистити особисті дані та почуватися впевнено у цифровому світі щодня.' }}
        </p>
        <div class="btn-group">
            <a href="{{ route('help') }}" class="btn-main btn-cta">Отримати допомогу</a>
            <a href="{{ route('about') }}" class="btn-main btn-outline">Дізнатися більше</a>
        </div>
    </div>

    <div class="section">
        <div class="card-main">
            <h2>🛡️ Чому SafeZone — це важливо для тебе?</h2>
            <p style="font-size: 18px; color: var(--text-muted); margin-bottom: 20px;">
                {{ $pageData->block_2 ?? 'Сьогодні онлайн-вербування та психологічний тиск стають дедалі непомітнішими. Якщо хтось у мережі змушує тебе почуватися некомфортно, просить інтимні фото, пропонує "легкі гроші" або просить про секретні послуги — пам’ятай, це не твоя провина.' }}
            </p>
            <p style="font-size: 18px; color: var(--text-muted);">
                Ми створили цей проєкт, щоб ти мав місце, куди можна звернутися анонімно. Наші спеціалісти та навчальні матеріали допоможуть тобі вийти з важкої ситуації та запобігти онлайн-злочинам ще до того, як вони трапляться.
            </p>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <h3>100%</h3>
                <p>Повна анонімність звернень</p>
            </div>
            <div class="stat-item">
                <h3>24/7</h3>
                <p>Цілодобовий доступ до ресурсів</p>
            </div>
            <div class="stat-item">
                <h3>Безкоштовно</h3>
                <p>Допомога доступна кожному</p>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <button class="panic-btn" onclick="quickExit()">
        <span style="font-size: 20px;">✕</span> ШВИДКИЙ ВИХІД (ESC)
    </button>

    <script>
        function quickExit() {
            // Миттєвий перехід на нейтральний сайт для безпеки
            window.location.replace("https://www.google.com");
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") quickExit();
        });
    </script>
</body>
</html>