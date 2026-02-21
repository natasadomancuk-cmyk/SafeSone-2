<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }} — SafeZone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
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
        }
        .panic-btn:hover { background: #ef4444; transform: scale(1.05); }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="bg-[#fbcfe8] p-4 flex justify-between items-center px-[5%] shadow-sm sticky top-0 z-[1000]">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="h-10 w-10 object-cover rounded-xl mix-blend-multiply">
            <span class="text-2xl font-extrabold text-slate-700 tracking-tighter">Safe Zone</span>
        </div>
        <nav class="flex items-center space-x-6 text-sm font-bold text-[#3a5cff]">
            <a href="tel:116111" class="sos-nav text-[10px] text-white">🚨 SOS 116 111</a>
            <a href="{{ url('/') }}" class="hover:text-slate-900 transition">ГОЛОВНА</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'underline' : '' }} hover:text-slate-900 transition">ПРО ПРОЄКТ</a>
            <a href="{{ route('help') }}" class="{{ request()->routeIs('help') ? 'underline' : '' }} hover:text-slate-900 transition">ДОПОМОГА</a>
            <a href="{{ route('contacts') }}" class="hover:text-slate-900 transition">КОНТАКТИ</a>
           <a href="{{ route('news') }}" class="hover:text-slate-900 transition">НОВИНИ</a>
           <a href="{{ route('stories') }}" class="hover:text-slate-900 transition">РЕАЛЬНІ ІСТОРІЇ</a>
           
            
            @auth 
                <a href="{{ url('/dashboard') }}" class="bg-white px-4 py-2 rounded-full shadow-sm hover:shadow-md transition">
                    {{ auth()->user()->is_admin ? 'АДМІНКА' : 'КАБІНЕТ' }}
                </a> 
            @endauth
        </nav>
    </header>

    <main class="max-w-5xl mx-auto py-16 px-6 flex-grow">
        
        <section class="mb-24 text-center">
            <h1 class="text-5xl md:text-6xl font-black text-slate-900 mb-8 tracking-tight italic">
                {{ $page->title }}
            </h1>
            
            <div class="relative bg-white p-10 rounded-[3rem] shadow-xl shadow-blue-100/50 border border-slate-100 mb-12">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-blue-600 text-white px-6 py-2 rounded-full text-sm font-bold shadow-lg">
                    Твоя безпека — наш пріоритет
                </div>
                <p class="text-xl md:text-2xl text-slate-600 leading-relaxed font-medium">
                    Привіт! 👋 Ми створили цей простір, щоб навчити тебе розпізнавати цифрові пастки. 
                    <span class="text-blue-600 font-bold">SafeZone</span> — це твій надійний гід у світі інтернету, де знання стають твоїм головним щитом проти вербування та маніпуляцій.
                </p>
            </div>
        </section>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
            <div class="group bg-cyan-50 p-8 rounded-[2.5rem] border border-cyan-100 hover:shadow-2xl hover:shadow-cyan-200 transition-all duration-300">
                <div class="text-5xl mb-6 group-hover:scale-110 transition-transform">🧑‍💻</div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-4">Для молоді</h3>
                <p class="text-slate-600 leading-relaxed">Дізнайся, як не стати жертвою маніпуляцій у соцмережах та що робити, якщо незнайомець просить про "секретну послугу".</p>
            </div>

            <div class="group bg-orange-50 p-8 rounded-[2.5rem] border border-orange-100 hover:shadow-2xl hover:shadow-orange-200 transition-all duration-300">
                <div class="text-5xl mb-6 group-hover:scale-110 transition-transform">👨‍👩‍👧</div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-4">Для дорослих</h3>
                <p class="text-slate-600 leading-relaxed">Поради для батьків: як побудувати місток довіри з підлітком та вчасно помітити ознаки небезпеки онлайн.</p>
            </div>

            <div class="group bg-emerald-50 p-8 rounded-[2.5rem] border border-emerald-100 hover:shadow-2xl hover:shadow-emerald-200 transition-all duration-300">
                <div class="text-5xl mb-6 group-hover:scale-110 transition-transform">✉️</div>
                <h3 class="text-2xl font-extrabold text-slate-800 mb-4">Лінія зв'язку</h3>
                <p class="text-slate-600 leading-relaxed">Знайшов підозрілу групу чи профіль? Повідом нас анонімно. Разом ми зробимо мережу чистішою.</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-16 items-center mb-24">
            <div class="order-2 md:order-1">
                <h2 class="text-4xl font-black mb-8 text-slate-900 tracking-tight italic">Чому це важливо саме зараз?</h2>
                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-6 bg-white rounded-3xl shadow-sm border-l-8 border-l-blue-500">
                        <p class="text-slate-700 font-medium">Вербувальники використовують психологію, щоб знайти слабкі місця. Ми вчимо вибудовувати внутрішні кордони.</p>
                    </div>
                    <div class="flex items-start gap-4 p-6 bg-white rounded-3xl shadow-sm border-l-8 border-l-pink-400">
                        <p class="text-slate-700 font-medium">90% кіберзлочинів можна зупинити на етапі першого повідомлення, якщо знати, на що звертати увагу.</p>
                    </div>
                </div>
            </div>
            <div class="order-1 md:order-2 bg-gradient-to-tr from-blue-600 to-indigo-400 h-80 rounded-[4rem] flex items-center justify-center text-9xl shadow-2xl relative overflow-hidden group">
                <span class="relative z-10 group-hover:rotate-12 transition-transform duration-500">🛡</span>
                <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
        </div>
<section class="bg-slate-900 rounded-[4rem] p-10 md:p-20 text-white text-center shadow-3xl relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-50"></div>
            
            <h2 class="text-4xl font-black mb-16 tracking-tight italic italic">Наші залізні принципи</h2>
            
            <div class="grid md:grid-cols-3 gap-12 relative z-10">
                <div class="space-y-4">
                    <div class="w-16 h-16 bg-blue-600/20 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-blue-500/30">
                        <span class="text-blue-400 text-2xl font-bold">01</span>
                    </div>
                    <h4 class="text-blue-400 font-black text-xl uppercase tracking-widest italic">Анонімність</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Ніхто не дізнається твого імені, якщо ти сам цього не захочеш. Твоя приватність священна.</p>
                </div>
                
                <div class="space-y-4">
                    <div class="w-16 h-16 bg-blue-600/20 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-blue-500/30">
                        <span class="text-blue-400 text-2xl font-bold">02</span>
                    </div>
                    <h4 class="text-blue-400 font-black text-xl uppercase tracking-widest italic">Експертність</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Всі поради розроблені фахівцями з кібербезпеки та психологами спеціально для молоді.</p>
                </div>
                
                <div class="space-y-4">
                    <div class="w-16 h-16 bg-blue-600/20 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-blue-500/30">
                        <span class="text-blue-400 text-2xl font-bold">03</span>
                    </div>
                    <h4 class="text-blue-400 font-black text-xl uppercase tracking-widest italic">Підтримка</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Ми не просто даємо інформацію, ми готові допомогти ділом у критичній ситуації.</p>
                </div>
            </div>
        </section>

        <section class="mt-24 bg-yellow-400 rounded-[3rem] p-12 text-center shadow-xl shadow-yellow-100 border-4 border-white">
            <h2 class="text-3xl font-black text-slate-900 mb-6 italic italic">Відчуваєш небезпеку прямо зараз?</h2>
            <p class="text-lg text-slate-800 font-medium mb-8 max-w-2xl mx-auto">Не тримай це в собі. Напиши нам або зателефонуй на гарячу лінію. Один дзвінок може змінити все.</p>
            <div class="flex flex-wrap justify-center gap-4">
            <a href="https://forms.gle/BzSu5FJKPD1jQcq17" target="_blank" rel="noopener noreferrer" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-800 transition shadow-lg">
   📝 НАПИСАТИ НАМ
</a>

                <a href="tel:116111" class="bg-white text-blue-600 px-10 py-4 rounded-2xl font-black hover:shadow-md transition shadow-lg border-2 border-blue-600">ДЗВІНОК 116 111</a>
            </div>
        </section>
    </main>

    <a href="https://google.com" class="panic-btn shadow-2xl">
        <span>❌ ШВИДКИЙ ВИХІД</span>
    </a>

    {{-- ПІДКЛЮЧАЄМО ТВІЙ НОВИЙ ФУТЕР --}}
    @include('partials.footer')

</body>
</html>