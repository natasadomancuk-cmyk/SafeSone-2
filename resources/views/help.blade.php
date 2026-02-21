<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }} — SafeZone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        
        /* FAQ Анімація */
        .faq-answer { 
            max-height: 0; 
            overflow: hidden; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            opacity: 0;
        }
        .faq-item.active .faq-answer { 
            max-height: 500px; 
            padding-bottom: 24px; 
            opacity: 1;
        }
        .faq-item.active .arrow { transform: rotate(180deg); color: #3b82f6; }
        .faq-item { transition: all 0.3s ease; }
        .faq-item.active { border-color: #bfdbfe; background-color: #f8fafc; }

        /* Тест анімація */
        .quiz-step { transition: opacity 0.4s ease-in-out; }
        
        /* SOS Пільсація */
        :root { --sos-red: #ef4444; }
        .sos-nav {
            background: var(--sos-red);
            color: white !important;
            padding: 8px 18px;
            border-radius: 50px;
            animation: pulse-red 2s infinite;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }
        @keyframes pulse-red {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .panic-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #111827;
            color: white;
            padding: 16px 28px;
            border-radius: 20px;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
        }
        .panic-btn:hover { background: #ef4444; transform: scale(1.1) rotate(-2deg); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="bg-[#fbcfe8] p-4 flex justify-between items-center px-[5%] shadow-md sticky top-0 z-[1001]">
        <div class="flex items-center gap-3">
            <div class="bg-white p-1.5 rounded-xl shadow-inner">
                <img src="{{ asset('logo.jpg') }}" alt="Logo" class="h-9 w-9 object-cover rounded-lg">
            </div>
            <span class="text-2xl font-black text-slate-700 tracking-tight">Safe Zone</span>
        </div>
        <nav class="hidden lg:flex items-center space-x-8 text-sm font-bold text-[#3a5cff]">
            <a href="tel:116111" class="sos-nav text-[11px] text-white tracking-widest uppercase font-black">🚨 SOS 116 111</a>
            <a href="{{ url('/') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Головна</a>
            <a href="{{ route('help') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black {{ request()->routeIs('help') ? 'text-pink-600 underline underline-offset-8' : '' }}">Допомога</a>
            <a href="{{ route('contacts') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Контакти</a>
            <a href="{{ route('about') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Про проєкт</a>
             <a href="{{ route('news') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Новини</a>
             <a href="{{ route('stories') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Реальні історії</a>

            @auth 
                <a href="{{ url('/dashboard') }}" class="bg-white px-5 py-2 rounded-full shadow-sm hover:shadow-md transition text-slate-700 font-black text-xs">
                    {{ auth()->user()->is_admin ? 'АДМІНКА' : 'КАБІНЕТ' }}
                </a> 
            @endauth
        </nav>
    </header>

    <main class="max-w-5xl mx-auto py-16 px-6 flex-grow">
        
        <section class="text-center mb-24">
            <h1 class="text-5xl md:text-6xl font-black mb-8 text-slate-900 tracking-tighter italic">
                {{ $page->title }}
            </h1>
            <div class="relative bg-white p-10 rounded-[3rem] shadow-xl shadow-blue-100/50 border border-slate-100">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-blue-600 text-white px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-widest">
                    Твій цифровий щит 🛡️
                </div>
                <div class="text-xl md:text-2xl text-slate-600 leading-relaxed font-medium italic italic">
                    {!! $page->content !!}
                </div>
            </div>
        </section>

        <h2 class="text-3xl font-black mb-10 italic italic tracking-tight">📚 Офіційні пам’ятки безпеки</h2>
        <div class="grid md:grid-cols-2 gap-8 mb-24 font-inter">
            
            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-100 hover:shadow-xl transition-all group">
                <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-red-100 transition">📕</div>
                <h3 class="text-xl font-black text-slate-800 mb-3 uppercase tracking-tighter leading-tight">Пам’ятка для дітей та підлітків «Безпека в інтернеті»</h3>
                <p class="text-slate-500 text-sm mb-8 italic italic">Основні правила поведінки в мережі: як захистити приватну інформацію, розпізнати кібербулінг та безпечно спілкуватися в чатах.</p>
                <a href="https://content.e-schools.info/mikolajev32/library/%D0%BF%D0%B0%D0%BC%D1%8F%D1%82%D0%BA%D0%B0_%D0%B4%D0%BB%D1%8F_%D0%B4%D1%96%D1%82%D0%B5%D0%B9_%D0%B1%D0%B5%D0%B7%D0%BF%D0%B5%D0%BA%D0%B0_%D0%B2_%D1%96%D0%BD%D1%82%D0%B5%D1%80%D0%BD%D0%B5%D1%82%D1%96.pdf" 
                   target="_blank" 
                   class="inline-flex items-center gap-3 bg-red-500 text-white px-8 py-4 rounded-2xl font-black text-[11px] hover:bg-red-600 transition uppercase tracking-widest shadow-lg shadow-red-100">
                    <span>Завантажити PDF</span>
                </a>
            </div>

            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-100 hover:shadow-xl transition-all group">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-100 transition">📗</div>
                <h3 class="text-xl font-black text-slate-800 mb-3 uppercase tracking-tighter leading-tight">Безпека дітей в інтернеті: рекомендації для всіх</h3>
                <p class="text-slate-500 text-sm mb-8 italic italic">Комплексна пам’ятка з практичними порадами для батьків та педагогів щодо захисту дітей від цифрових загроз.</p>
                <a href="https://nvg-school.site/docs/vyhovna/instruktsiyi/informatsijna-pamyatka.pdf" 
                   target="_blank" 
                   class="inline-flex items-center gap-3 bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-[11px] hover:bg-blue-700 transition uppercase tracking-widest shadow-lg shadow-blue-100">
                    <span>Відкрити пам’ятку</span>
                </a>
            </div>
        </div>

        <div class="flex items-center justify-between mb-10">
            <h2 class="text-3xl font-black text-slate-900 tracking-tight italic">🚀 Твій план безпеки</h2>
            <span class="h-1 flex-grow mx-8 bg-slate-100 rounded-full hidden md:block"></span>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6 mb-24">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border-l-[12px] border-orange-400 hover:shadow-md transition">
                <h4 class="font-black text-xl text-slate-800 mb-2 uppercase tracking-tighter">1. Стоп-кран</h4>
                <p class="text-slate-600 leading-relaxed text-sm">Припини ділитися паролями, локаціями чи фото. Якщо хтось тисне на тебе — це 100% маніпуляція.</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border-l-[12px] border-teal-400 hover:shadow-md transition">
                <h4 class="font-black text-xl text-slate-800 mb-2 uppercase tracking-tighter">2. Без реальність</h4>
                <p class="text-slate-600 leading-relaxed text-sm">Ніколи не йди на зустріч з онлайн-другом наодинці. Людина в мережі може бути ким завгодно.</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border-l-[12px] border-purple-400 hover:shadow-md transition">
                <h4 class="font-black text-xl text-slate-800 mb-2 uppercase tracking-tighter">3. Збирай докази</h4>
                <p class="text-slate-600 leading-relaxed text-sm">Роби скріншоти погроз чи дивних пропозицій. Збережи посилання на профілі. Це твоя зброя.</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border-l-[12px] border-pink-400 hover:shadow-md transition">
                <h4 class="font-black text-xl text-slate-800 mb-2 uppercase tracking-tighter">4. Голос допомоги</h4>
                <p class="text-slate-600 leading-relaxed text-sm">Розкажи батькам чи вчителю. Просити про допомогу — це не слабкість, це суперсила.</p>
            </div>
        </div>

        <section class="bg-slate-900 rounded-[3.5rem] p-10 md:p-16 shadow-2xl mb-24 relative overflow-hidden font-inter">
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600 rounded-full filter blur-[100px] opacity-20"></div>
            <div id="quiz-container" class="relative z-10">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-black text-white mb-2 italic">🛡️ Перевір свій рівень захисту</h2>
                    <p class="text-blue-300 font-bold uppercase tracking-widest text-[10px]">Експрес-тест на безпеку</p>
                </div>
                <div id="question-box" class="max-w-2xl mx-auto">
                    <div class="quiz-step" id="step-1">
                        <p class="text-xl font-bold text-white mb-6 leading-tight">1. Знайомий з чату просить скинути фото твого району для "челенджу". Твоя дія?</p>
                        <div class="grid gap-3">
                            <button onclick="nextStep(1, 'bad')" class="p-5 bg-white/5 hover:bg-red-500/20 rounded-2xl text-left transition border border-white/10 text-white font-semibold">Скину, це ж не квартира</button>
                            <button onclick="nextStep(1, 'good')" class="p-5 bg-white/5 hover:bg-green-500/20 rounded-2xl text-left transition border border-white/10 text-white font-semibold">Відмовлюсь, це конфіденційна інформація</button>
                        </div>
                    </div>
                    <div class="quiz-step hidden" id="step-2">
                        <p class="text-xl font-bold text-white mb-6 leading-tight">2. Тобі пропонують "секретну роботу" кур'єром за великі гроші. Що зробиш?</p>
                        <div class="grid gap-3">
                            <button onclick="nextStep(2, 'bad')" class="p-5 bg-white/5 hover:bg-red-500/20 rounded-2xl text-left transition border border-white/10 text-white font-semibold">Спробую один раз</button>
                            <button onclick="nextStep(2, 'good')" class="p-5 bg-white/5 hover:bg-green-500/20 rounded-2xl text-left transition border border-white/10 text-white font-semibold">Повідомлю дорослих, це вербування</button>
                        </div>
                    </div>
                    <div class="quiz-step hidden" id="step-3">
                        <p class="text-xl font-bold text-white mb-6 leading-tight">3. Новий друг просить тримати ваше спілкування в таємниці від батьків. Це ок?</p>
                        <div class="grid gap-3">
                            <button onclick="showResult('bad')" class="p-5 bg-white/5 hover:bg-red-500/20 rounded-2xl text-left transition border border-white/10 text-white font-semibold">Так, це ж мої справи</button>
                            <button onclick="showResult('good')" class="p-5 bg-white/5 hover:bg-green-500/20 rounded-2xl text-left transition border border-white/10 text-white font-semibold">Ні, це тривожний сигнал</button>
                        </div>
                    </div>
                </div>
                <div id="result-box" class="hidden max-w-2xl mx-auto text-center p-12 bg-white rounded-[3rem]">
                    <div id="result-icon" class="text-6xl mb-4">🛡️</div>
                    <h3 id="result-title" class="text-3xl font-black mb-4 tracking-tighter italic"></h3>
                    <p id="result-text" class="text-slate-600 mb-8 font-medium"></p>
                    <button onclick="location.reload()" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-xl">Пройти знову</button>
                </div>
            </div>
        </section>

        <h2 class="text-3xl font-black mb-10 italic italic tracking-tight">❓ Питання та відповіді</h2>
        <div class="space-y-4 mb-24 max-w-3xl mx-auto font-inter">
            <div class="faq-item bg-white px-8 rounded-[2rem] shadow-sm cursor-pointer border border-slate-100 hover:border-blue-100 transition-all">
                <div class="py-6 flex justify-between items-center font-black text-slate-700 uppercase tracking-tighter">
                    Що робити, якщо мене шантажують?
                    <span class="arrow transition-transform text-blue-500">▼</span>
                </div>
                <div class="faq-answer text-slate-500 italic text-sm leading-relaxed">
                    Не виконуй вимоги шантажиста. Зроби скріншоти, заблокуй його та негайно звернись до батьків або на гарячу лінію 116 111. Поліція вміє допомагати у таких випадках анонімно.
                </div>
            </div>
            <div class="faq-item bg-white px-8 rounded-[2rem] shadow-sm cursor-pointer border border-slate-100 hover:border-blue-100 transition-all">
                <div class="py-6 flex justify-between items-center font-black text-slate-700 uppercase tracking-tighter">
                    Чи можу я повідомити про небезпеку анонімно?
                    <span class="arrow transition-transform text-blue-500">▼</span>
                </div>
                <div class="faq-answer text-slate-500 italic text-sm leading-relaxed">
                    Так, наш сайт підтримує анонімні звернення. Ми не збираємо ваші персональні дані без вашого дозволу. Твоя безпека — понад усе.
                </div>
            </div>
        </div>

    </main>

    @include('partials.footer')

 

    <script>
        // FAQ
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('active'));
                if (!isActive) item.classList.add('active');
            });
        });

        // QUIZ
        let score = 0;
        function nextStep(current, type) {
            if (type === 'good') score++;
            const currentStep = document.getElementById(`step-${current}`);
            currentStep.style.opacity = '0';
            setTimeout(() => {
                currentStep.classList.add('hidden');
                const nextStep = document.getElementById(`step-${current + 1}`);
                nextStep.classList.remove('hidden');
                setTimeout(() => nextStep.style.opacity = '1', 10);
            }, 300);
        }

        function showResult(type) {
            if (type === 'good') score++;
            document.getElementById('question-box').classList.add('hidden');
            const resBox = document.getElementById('result-box');
            const title = document.getElementById('result-title');
            const text = document.getElementById('result-text');
            const icon = document.getElementById('result-icon');
            resBox.classList.remove('hidden');

            if (score === 3) {
                icon.innerText = "🛡️";
                title.innerText = "Ти в безпеці!";
                title.className = "text-3xl font-black text-green-600 mb-4 tracking-tighter italic";
                text.innerText = "Ти чудово знаєш правила цифрової гігієни. Продовжуй бути обережним!";
            } else if (score === 2) {
                icon.innerText = "⚠️";
                title.innerText = "Майже добре";
                title.className = "text-3xl font-black text-amber-500 mb-4 tracking-tighter italic";
                text.innerText = "У тебе хороша база, але деякі моменти варто підтягнути. Обов'язково переглянь завантажені пам'ятки!";
            } else {
                icon.innerText = "🚨";
                title.innerText = "Будь обережним!";
                title.className = "text-3xl font-black text-red-500 mb-4 tracking-tighter italic";
                text.innerText = "Твої відповіді вказують на високі ризики. Негайно ознайомся з правилами безпеки в наших гайдах.";
            }
        }
    </script>
</body>
</html>