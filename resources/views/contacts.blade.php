<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакти — SafeZone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .contact-card:hover { transform: translateY(-5px); transition: 0.3s; }

        /* Стилі для SOS та Panic Button */
        :root { --sos-red: #ef4444; }
        .sos-nav {
            background: var(--sos-red);
            color: white !important;
            padding: 8px 15px;
            border-radius: 50px;
            animation: pulse-red 2s infinite;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        @keyframes pulse-red {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .panic-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #111827;
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            z-index: 1000;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }
        .panic-btn:hover { background: #ef4444; transform: scale(1.05); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="bg-[#fbcfe8] p-4 flex justify-between items-center px-[5%] shadow-sm sticky top-0 z-[1001]">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="h-10 w-10 object-cover rounded-xl mix-blend-multiply">
            <span class="text-2xl font-extrabold text-slate-700">Safe Zone</span>
        </div>
        <nav class="flex items-center space-x-6 text-sm font-bold text-[#3a5cff]">
            <a href="tel:116111" class="sos-nav text-[10px] text-white">🚨 SOS 116 111</a>
            <a href="{{ url('/') }}">ГОЛОВНА</a>
            <a href="{{ route('help') }}">ДОПОМОГА</a>
            <a href="{{ route('contacts') }}" class="{{ request()->routeIs('contacts') ? 'underline' : '' }}">КОНТАКТИ</a>
            <a href="{{ route('about') }}">ПРО ПРОЄКТ</a>
            <a href="{{ route('news') }}">НОВИНИ</a>
            <a href="{{ route('stories') }}">РЕАЛЬНІ ІСТОРІЇ</a>
            
            @auth 
                <a href="{{ url('/dashboard') }}" class="bg-white px-3 py-1 rounded-full shadow-sm">
                    {{ auth()->user()->is_admin ? 'АДМІНКА' : 'КАБІНЕТ' }}
                </a> 
            @endauth
        </nav>
    </header>

    <section class="bg-white py-16 px-6 text-center shadow-sm">
        <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4">Контакти</h1>
        <p class="text-lg text-slate-500 max-w-2xl mx-auto">Зв’яжіться з командою платформи або повідомте про небезпечну активність. Ми на зв'язку.</p>
    </section>

    <main class="max-w-6xl mx-auto py-12 px-6 flex-grow">
        
        <div class="grid lg:grid-cols-3 gap-8 mb-16">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h2 class="text-xl font-bold mb-6 text-slate-900 flex items-center gap-2">
                        <span class="text-blue-500">📍</span> Про нас
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">Email</p>
                            <a href="mailto:support@safezone.ua" class="text-blue-600 font-semibold">support@safezone.ua</a>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">Телефон</p>
                            <a href="tel:+380991238154" class="text-slate-700 font-semibold">+38 (099) 123-81-54</a>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">Графік</p>
                            <p class="text-slate-700 font-semibold">Пн–Пт, 09:00–18:00</p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-600 p-8 rounded-3xl text-white shadow-xl shadow-blue-200">
                    <h3 class="font-bold text-xl mb-4">Ми працюємо онлайн</h3>
                    <p class="text-sm opacity-90">Платформа надає допомогу користувачам з усієї території України 24/7 у цифровому форматі.</p>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-slate-100 text-center md:text-left">
                <h2 class="text-2xl font-bold mb-8 text-slate-900">🚨 Екстрені служби та гарячі лінії</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <a href="tel:102" class="contact-card flex items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-xl mr-4">🚓</div>
                        <div>
                            <h4 class="font-bold text-slate-800">Поліція</h4>
                            <p class="text-sm text-red-600 font-bold">102</p>
                        </div>
                    </a>
                    <a href="tel:0800505170" class="contact-card flex items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-xl mr-4">💻</div>
                        <div>
                            <h4 class="font-bold text-slate-800">Кіберполіція</h4>
                            <p class="text-sm text-blue-600 font-bold">0-800-505-170</p>
                        </div>
                    </a>
                    <a href="tel:116111" class="contact-card flex items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-xl mr-4">👶</div>
                        <div>
                            <h4 class="font-bold text-slate-800">Лінія допомоги</h4>
                            <p class="text-sm text-pink-600 font-bold">116 111</p>
                        </div>
                    </a>
                    <a href="https://t.me/dignity_online_bot" target="_blank" class="contact-card flex items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center text-xl mr-4">🤖</div>
                        <div>
                            <h4 class="font-bold text-slate-800">Telegram Бот</h4>
                            <p class="text-sm text-sky-600 font-bold">@dignity_online_bot</p>
                        </div>
                    </a>
                </div>

                <div class="mt-10 p-6 bg-slate-900 rounded-2xl text-white">
                    <h3 class="text-lg font-bold mb-2 text-left">🧠 Психологічна допомога</h3>
                    <p class="text-slate-400 text-sm mb-4 text-left">Напишіть у Telegram для безкоштовної консультації молоді та батьків.</p>
                    <a href="https://t.me/dignityonlineua" target="_blank" class="text-blue-400 font-bold hover:underline block text-left">@dignityonlineua →</a>
                </div>
            </div>
        </div>

        <section class="text-center bg-white py-12 rounded-[40px] shadow-sm border border-slate-100">
            <h2 class="text-2xl font-bold mb-4">Потрібна допомога просто зараз?</h2>
            <p class="text-slate-500 mb-8 max-w-lg mx-auto">У разі загрози безпеці негайно переходь до розділу з покроковими інструкціями.</p>
            <a href="{{ route('help') }}" class="bg-[#3a5cff] text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Перейти до розділу «Допомога»
            </a>
        </section>

    </main>

    {{-- Твій новий професійний футер --}}
    @include('partials.footer')

</body>
</html>