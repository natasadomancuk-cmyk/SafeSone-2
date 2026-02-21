<script src="https://cdn.tailwindcss.com"></script>
<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen font-inter">
        <div class="max-w-7xl mx-auto px-4">

            @if(auth()->user()->is_admin)
                {{-- СТАТИСТИКА --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10 text-center">
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-indigo-500">
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Користувачів</p>
                        <p class="text-4xl font-black text-slate-800">{{ count($users) }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-blue-500">
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Новин</p>
                        <p class="text-4xl font-black text-slate-800">{{ count($news) }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-pink-500">
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Історій</p>
                        <p class="text-4xl font-black text-slate-800">{{ count($stories) }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-green-500">
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Статус</p>
                        <p class="text-xl font-black text-green-600 uppercase">Адмін</p>
                    </div>
                </div>

                {{-- НАВІГАЦІЯ ТАБАМИ --}}
                <div class="flex gap-4 mb-8 ml-4 overflow-x-auto pb-2">
                    <button onclick="showTab('pages')" class="tab-btn active bg-slate-900 text-white px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest">Контент</button>
                    <button onclick="showTab('news')" class="tab-btn bg-white text-slate-500 px-6 py-2 rounded-full text-xs font-black uppercase shadow-sm">Новини</button>
                    <button onclick="showTab('stories')" class="tab-btn bg-white text-slate-500 px-6 py-2 rounded-full text-xs font-black uppercase shadow-sm">Історії</button>
                    <button onclick="showTab('users')" class="tab-btn bg-white text-slate-500 px-6 py-2 rounded-full text-xs font-black uppercase shadow-sm">Люди</button>
                </div>

                {{-- ВКЛАДКА: СТОРІНКИ --}}
                <div id="tab-pages" class="tab-content space-y-6 mb-12">
                    @foreach($pages as $page)
                    <form action="{{ route('pages.update', $page->id) }}" method="POST" class="bg-white p-8 rounded-[3rem] shadow-xl border border-slate-100">
                        @csrf @method('PATCH')
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-[10px] font-black uppercase text-blue-600 italic">Стор: {{ $page->slug }}</span>
                            <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase shadow-md hover:bg-green-600 transition">Зберегти сторінку</button>
                        </div>
                        <input type="text" name="title" value="{{ $page->title }}" class="w-full mb-3 bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-800 italic">
                        <textarea name="content" rows="3" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm italic">{{ $page->content }}</textarea>
                    </form>
                    @endforeach
                </div>

                {{-- ВКЛАДКА: НОВИНИ --}}
                <div id="tab-news" class="tab-content hidden space-y-8 mb-12">
                    <div class="bg-indigo-900 p-10 rounded-[3.5rem] text-white shadow-2xl">
                        <h3 class="text-2xl font-black mb-6 italic">📰 Додати нову новину</h3>
                        <form action="{{ route('news.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @csrf
                            <input type="text" name="title" required placeholder="Назва новини" class="bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none">
                            <input type="text" name="source" required placeholder="Джерело" class="bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none">
                            <input type="text" name="image_url" placeholder="URL зображення" class="bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none">
                            <input type="date" name="date" required class="bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none">
                            <textarea name="description" placeholder="Короткий опис..." class="md:col-span-2 bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none" rows="3"></textarea>
                            <button type="submit" class="md:col-span-2 bg-white text-indigo-900 font-black py-4 rounded-2xl uppercase text-xs tracking-widest hover:bg-indigo-50 transition shadow-xl italic">Опублікувати новину</button>
                        </form>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-2xl font-black text-slate-800 ml-4 italic mb-4">Всі новини</h2>
                        @foreach($news as $item)
                        <div class="bg-white p-6 rounded-[2.5rem] shadow-md border border-slate-100">
                            <div class="flex flex-col md:flex-row items-center gap-4">
                                <form action="{{ route('news.update', $item->id) }}" method="POST" class="flex flex-grow items-center gap-4">
                                    @csrf @method('PATCH')
                                    <input type="text" name="date" value="{{ $item->date }}" class="w-28 bg-slate-50 border-none rounded-xl p-3 text-xs font-black text-blue-500">
                                    <input type="text" name="title" value="{{ $item->title }}" class="flex-grow bg-slate-50 border-none rounded-xl p-3 text-sm font-bold italic">
                                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase shadow-md">Оновити</button>
                                </form>
                                <form action="{{ route('news.destroy', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl text-[10px] font-black uppercase">Видалити</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ВКЛАДКА: ІСТОРІЇ --}}
                <div id="tab-stories" class="tab-content hidden space-y-8 mb-12">
                    <div class="bg-pink-600 p-10 rounded-[3.5rem] text-white shadow-2xl">
                        <h3 class="text-2xl font-black mb-6 italic">📚 Додати новий кейс</h3>
                        <form action="{{ route('stories.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="title" required placeholder="Заголовок історії" class="w-full bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none">
                            <textarea name="start" required placeholder="Як це починалося..." rows="2" class="w-full bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none"></textarea>
                            <textarea name="flags" required placeholder="Червоні прапорці..." rows="2" class="w-full bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none"></textarea>
                            <textarea name="end" required placeholder="Чим усе закінчилося..." rows="2" class="w-full bg-white/10 border border-white/20 rounded-2xl p-4 text-sm outline-none"></textarea>
                            <button type="submit" class="w-full bg-white text-pink-600 font-black py-4 rounded-2xl uppercase text-xs tracking-widest hover:bg-pink-50 transition shadow-xl italic">Зберегти кейс</button>
                        </form>
                    </div>

                    <div class="space-y-6">
                        <h2 class="text-2xl font-black text-slate-800 ml-4 italic mb-4">Активні кейси</h2>
                        @foreach($stories as $story)
                        <div class="bg-white p-8 rounded-[3rem] shadow-lg border-l-[12px] border-l-blue-500">
                            <div class="flex justify-between items-start mb-6">
                                <form action="{{ route('stories.update', $story->id) }}" method="POST" class="flex-grow mr-4">
                                    @csrf @method('PATCH')
                                    <div class="flex flex-col gap-4">
                                        {{-- ТУТ ВИПРАВЛЕНО: TEXTAREA ЗАМІСТЬ INPUT --}}
                                        <textarea name="title" rows="2" class="w-full bg-transparent border-none font-black text-slate-800 uppercase italic text-lg p-0 focus:ring-0 resize-none">{{ $story->title }}</textarea>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <textarea name="start" class="bg-slate-50 border-none rounded-2xl p-4 text-xs italic">{{ $story->start }}</textarea>
                                            <textarea name="flags" class="bg-red-50 border-none rounded-2xl p-4 text-xs font-bold text-red-600 italic">{{ $story->flags }}</textarea>
                                        </div>
                                        <button type="submit" class="bg-indigo-600 text-white w-32 py-2 rounded-xl text-[10px] font-black uppercase shadow-md mt-2">Оновити</button>
                                    </div>
                                </form>
                                <form action="{{ route('stories.destroy', $story->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl text-[10px] font-black uppercase">Видалити</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ВКЛАДКА: КОРИСТУВАЧІ --}}
                <div id="tab-users" class="tab-content hidden bg-white rounded-[3rem] shadow-xl p-10 border border-slate-100">
                    <table class="w-full text-left font-inter">
                        <tbody class="divide-y divide-slate-50 font-bold italic">
                            @foreach($users as $user)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 text-slate-700">{{ $user->name }}</td>
                                <td class="py-4 text-blue-500 text-xs">{{ $user->email }}</td>
                                <td class="py-4 text-right">
                                    <form action="{{ route('safe.destroy', $user->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="text-[10px] font-black text-red-400 hover:text-red-600 uppercase tracking-widest italic">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="max-w-5xl mx-auto space-y-8 text-center bg-white p-12 rounded-[3rem] shadow-sm">
                    <h1 class="text-4xl font-black text-[#1e293b] mb-3 uppercase italic tracking-tighter">Привіт, {{ auth()->user()->name }}! 👋</h1>
                    <p class="text-slate-400 text-lg italic">Твій акаунт захищено системою SafeZone.</p>
                </div>
            @endif

        </div>
    </div>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-slate-900', 'text-white');
                btn.classList.add('bg-white', 'text-slate-500');
            });
            const targetTab = document.getElementById('tab-' + tabName);
            if(targetTab) targetTab.classList.remove('hidden');
            
            event.currentTarget.classList.add('active', 'bg-slate-900', 'text-white');
            event.currentTarget.classList.remove('bg-white', 'text-slate-500');
        }
    </script>
</x-app-layout>