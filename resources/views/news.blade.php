<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новини — SafeZone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        :root { --sos-red: #ef4444; --primary: #3a5cff; }
        
        .sos-nav {
            background: var(--sos-red); color: white !important;
            padding: 8px 18px; border-radius: 50px;
            animation: pulse-red 2s infinite; display: flex;
            align-items: center; gap: 8px;
        }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .news-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f1f5f9;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .news-image {
            height: 220px;
            width: 100%;
            object-fit: cover;
            border-bottom: 1px solid #f1f5f9;
        }

        .panic-btn {
            position: fixed; bottom: 30px; right: 30px;
            background: #111827; color: white;
            padding: 16px 28px; border-radius: 20px;
            z-index: 1000; font-weight: 800;
            transition: 0.3s; display: flex; align-items: center; gap: 12px;
        }
        .panic-btn:hover { background: var(--sos-red); transform: scale(1.05); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="bg-[#fbcfe8] p-4 flex justify-between items-center px-[5%] shadow-md sticky top-0 z-[1001]">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="h-9 w-9 object-cover rounded-lg">
            <span class="text-2xl font-black text-slate-700 tracking-tight italic">Safe Zone</span>
        </div>
        <nav class="hidden lg:flex items-center space-x-8 text-sm font-bold text-[#3a5cff]">
            <a href="tel:116111" class="sos-nav text-[11px] text-white uppercase font-black">🚨 SOS 116 111</a>
            <a href="{{ url('/') }}" class="hover:text-pink-600 transition uppercase font-black">Головна</a>
            <a href="{{ route('news') }}" class="hover:text-pink-600 transition uppercase font-black underline underline-offset-8">Новини</a>
            <a href="{{ route('help') }}" class="hover:text-pink-600 transition uppercase font-black">Допомога</a>
            <a href="{{ route('contacts') }}"class="hover:text-pink-600 transition uppercase font-black">Контакти</a>
            <a href="{{ route('about') }}" class="hover:text-pink-600 transition uppercase font-black">Про проєкт</a>
            <a href="{{ route('stories') }}"class="hover:text-pink-600 transition uppercase font-black">Реальні історії</a>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto py-16 px-6 flex-grow">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-black mb-4 text-slate-900 tracking-tighter italic">Центр новин та безпеки</h1>
            <p class="text-slate-500 font-medium italic">Останні події та важливі оновлення у сфері цифрової безпеки молоді</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            {{-- ДИНАМІЧНИЙ ЦИКЛ НОВИН --}}
            @forelse($news as $item)
            <article class="news-card bg-white rounded-[2.5rem] overflow-hidden {{ $loop->first ? 'border-t-4 border-t-red-500' : '' }}">
                <img src="{{ $item->image_url ?? 'https://via.placeholder.com/400x220?text=SafeZone+News' }}" class="news-image">
                <div class="p-8 flex-grow flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        {{-- Використовуємо джерело як категорію або ставимо дефолт --}}
                        <span class="bg-indigo-50 text-indigo-600 text-[9px] font-black px-3 py-1 rounded-full uppercase">Актуально</span>
                        <span class="text-slate-400 text-[10px] font-bold">{{ $item->date }}</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-3 leading-tight italic">{{ $item->title }}</h3>
                    <p class="text-slate-600 text-xs italic mb-6 line-clamp-3">
                        {{ $item->description }}
                    </p>
                    <div class="mt-auto border-t pt-4">
                        {{-- Якщо в базі є посилання на джерело, використовуємо його, інакше ставимо # --}}
                        <a href="{{ $item->source_url ?? '#' }}" target="_blank" class="text-blue-600 font-black text-[10px] uppercase hover:underline tracking-widest">
                            Джерело: {{ $item->source ?? 'SafeZone' }} →
                        </a>
                    </div>
                </div>
            </article>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-slate-400 font-black uppercase italic">Новин поки що немає. Зайдіть пізніше!</p>
                </div>
            @endforelse

        </div>
    </main>

    <button onclick="window.location.replace('https://google.com')" class="panic-btn shadow-2xl uppercase">
        <span>❌</span> Швидкий вихід
    </button>

    @include('partials.footer')

</body>
</html>