<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реальні історії — SafeZone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sos-nav {
            background: #ef4444;
            color: white !important;
            padding: 8px 18px;
            border-radius: 50px;
            animation: pulse-red 2s infinite;
        }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
    </style>
</head>
<body class="bg-slate-50">

    {{-- ТВОЯ НОВА ШАПКА --}}
    <header class="bg-[#fbcfe8] p-4 flex justify-between items-center px-[5%] shadow-md sticky top-0 z-[1001]">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="h-9 w-9 object-cover rounded-lg">
            <span class="text-2xl font-black text-slate-700 tracking-tight">Safe Zone</span>
        </div>
        <nav class="hidden lg:flex items-center space-x-8 text-sm font-bold text-[#3a5cff]">
            <a href="tel:116111" class="sos-nav text-[11px] text-white tracking-widest uppercase font-black">🚨 SOS 116 111</a>
            <a href="{{ url('/') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Головна</a>
            <a href="{{ route('help') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black {{ request()->routeIs('help') ? 'text-pink-600 underline underline-offset-8' : '' }}">Допомога</a>
            <a href="{{ route('contacts') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Контакти</a>
            <a href="{{ route('about') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Про проєкт</a>
            <a href="{{ route('news') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black">Новини</a>
            <a href="{{ route('stories') }}" class="hover:text-pink-600 transition tracking-tighter uppercase font-black underline underline-offset-8">Реальні історії</a>
        </nav>
    </header>

    <main class="py-16 max-w-5xl mx-auto px-4">
        
        {{-- ЗАГОЛОВОК СТОРІНКИ --}}
        <div class="text-center mb-16">
            <h1 class="text-5xl font-black text-slate-900 italic tracking-tighter uppercase">Реальні історії</h1>
            <p class="text-slate-500 font-medium italic mt-2">Анонімні кейси, які допоможуть тобі не повторити чужих помилок. Всі імена змінено.</p>
        </div>

        <div class="space-y-16">
            @forelse($stories as $story)
            <div class="bg-white p-12 rounded-[4rem] shadow-sm border-l-[15px] border-l-blue-500 relative transition hover:shadow-md">
                
                <span class="bg-blue-50 text-blue-600 text-[10px] font-black px-5 py-2 rounded-full uppercase tracking-widest mb-8 inline-block">
                    КЕЙС №{{ $loop->iteration }}
                </span>

                <h2 class="text-4xl font-black text-slate-800 italic mb-10 leading-none">
                    "{{ $story->title }}"
                </h2>
                
                <div class="space-y-10">
                    <div>
                        <h4 class="text-slate-900 font-black uppercase text-[11px] mb-3 flex items-center gap-2">
                            <span class="text-lg">●</span> ЯК ЦЕ ПОЧИНАЛОСЯ
                        </h4>
                        <p class="text-slate-500 italic leading-relaxed text-lg">
                            {{ $story->start }}
                        </p>
                    </div>
                    
                    <div class="bg-[#fff1f2] p-8 rounded-[2.5rem] border border-red-50">
                        <h4 class="text-red-600 font-black uppercase text-[11px] mb-4 flex items-center gap-2 tracking-widest">
                            🚩 ЧЕРВОНІ ПРАПОРЦІ
                        </h4>
                        <ul class="space-y-3">
                            @foreach(explode(';', $story->flags) as $flag)
                                @if(trim($flag))
                                <li class="flex items-start gap-3 text-slate-600 italic font-medium">
                                    <span class="text-slate-400">•</span>
                                    {{ trim($flag) }}
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>

                    @if($story->end)
                    <div>
                        <h4 class="text-slate-900 font-black uppercase text-[11px] mb-3 flex items-center gap-2">
                            <span class="text-lg">●</span> ЧИМ УСЕ ЗАКІНЧИЛОСЯ
                        </h4>
                        <p class="text-slate-500 italic leading-relaxed text-lg">
                            {{ $story->end }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
                <p class="text-center text-slate-400 italic font-black uppercase py-20">Історій поки що немає...</p>
            @endforelse
        </div>
    </main>

    {{-- КНОПКА ПАНІКИ --}}
    <button onclick="window.location.replace('https://google.com')" class="fixed bottom-8 right-8 bg-[#1e293b] text-white px-8 py-4 rounded-3xl font-black uppercase text-xs tracking-widest hover:bg-red-600 transition shadow-2xl z-50 flex items-center gap-3">
        <span>❌</span> ШВИДКИЙ ВИХІД (ESC)
    </button>

</body>
</html>