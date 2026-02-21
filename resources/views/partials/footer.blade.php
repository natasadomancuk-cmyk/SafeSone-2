<style>
    footer {
        background: #111827; 
        color: white;
        padding: 60px 10% 30px;
        margin-top: auto;
        text-align: left;
    }
    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 50px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 40px;
    }
    .footer-logo { font-size: 24px; font-weight: 800; margin-bottom: 15px; display: block; }
    .footer-disclaimer { font-size: 14px; color: #9ca3af; max-width: 350px; }
    .footer-title { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #6366f1; margin-bottom: 20px; }
    .footer-links { list-style: none; padding: 0; margin: 0; }
    .footer-links li { margin-bottom: 12px; }
    .footer-links a { color: #d1d5db; text-decoration: none; font-size: 14px; transition: 0.3s; }
    .footer-links a:hover { color: white; }
    .footer-bottom {
        padding-top: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        color: #6b7280;
    }
    .esc-badge { background: #374151; padding: 4px 8px; border-radius: 4px; color: #f3f4f6; font-family: monospace; font-weight: bold; }
    
    /* Кнопка швидкого виходу */
    .panic-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #111827;
        color: white;
        padding: 15px 25px;
        border-radius: 15px;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }
</style>

<footer>
    <div class="footer-grid">
        <div class="footer-info">
            <span class="footer-logo">🛡️ SafeZone</span>
            <p class="footer-disclaimer">
                Ми гарантуємо 100% анонімність та конфіденційність. Твоя безпека в мережі — наша головна місія. Разом ми сильніші за будь-які маніпуляції.
            </p>
        </div>

        <div class="footer-nav">
            <div class="footer-title">Навігація</div>
            <ul class="footer-links">
                <li><a href="{{ url('/') }}">Головна</a></li>
                <li><a href="{{ route('about') }}">Про проєкт</a></li>
                <li><a href="{{ route('help') }}">Допомога</a></li>
                <li><a href="{{ route('contacts') }}">Контакти</a></li>
            </ul>
        </div>

        <div class="footer-nav">
            <div class="footer-title">Підтримка</div>
            <ul class="footer-links">
                <li><a href="tel:116111">📞 116 111 (Гаряча лінія)</a></li>
                <li><a href="https://cyberpolice.gov.ua/" target="_blank">👮 Кіберполіція</a></li>
                <li><a href="#">💬 Онлайн-чат</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div>© 2026 SafeZone. Платформа захисту молоді в інтернеті.</div>
        <div>
            Натисни <span class="esc-badge">ESC</span> щоб миттєво приховати сайт
        </div>
    </div>
</footer>

<button class="panic-btn" onclick="quickExit()">
    ✖ ШВИДКИЙ ВИХІД (ESC)
</button>

<script>
    function quickExit() {
        window.location.replace("https://www.google.com");
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === "Escape") quickExit();
    });
</script>