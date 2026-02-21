<div class="sf-wrapper">
    <div id="sf-success" class="sf-card sf-success" style="display: none;">
        <div class="sf-icon">✓</div>
        <h3>Звернення записано!</h3>
        <p>Ми отримали твою інформацію. Наші фахівці зв'яжуться з тобою.</p>
        <button onclick="resetForm()" class="sf-btn-outline">Надіслати ще одне</button>
    </div>

    <div id="sf-form-body" class="sf-card">
        <div class="sf-header">
            <span class="sf-emoji">📝</span>
            <h2>Реєстрація звернення</h2>
        </div>

        <form id="safe-form" onsubmit="handleFormSubmit(event)">
            @csrf <div class="sf-input-group">
                <label>Ім’я або нікнейм</label>
                <input type="text" name="u_name" placeholder="Як до тебе звертатися?" required>
            </div>

            <div class="sf-row">
                <div class="sf-input-group">
                    <label>Вік</label>
                    <input type="number" name="u_age" required>
                </div>
                <div class="sf-input-group">
                    <label>Обери проблему</label>
                    <select name="u_type" required>
                        <option value="" disabled selected>— Оберіть —</option>
                        <option>Підозрілі повідомлення</option>
                        <option>Шантаж / погрози</option>
                        <option>Вербування</option>
                        <option>Кібербулінг</option>
                    </select>
                </div>
            </div>

            <div class="sf-input-group">
                <label>Контакт (email або месенджер)</label>
                <input type="text" name="u_contact" placeholder="Щоб ми могли відповісти" required>
            </div>

            <div class="sf-input-group">
                <label>Коротко опиши ситуацію</label>
                <textarea name="u_desc" placeholder="Напиши, що сталося..."></textarea>
            </div>

            <button type="submit" id="submit-btn" class="sf-btn-submit">Надіслати звернення</button>
        </form>
    </div>
</div>

<button onclick="window.location.href='https://google.com'" class="sf-panic-btn">ШВИДКИЙ ВИХІД (SOS)</button>

<style>
    .sf-wrapper { max-width: 550px; margin: 40px auto; font-family: 'Segoe UI', sans-serif; }
    .sf-card { background: #fff; padding: 35px; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
    .sf-header h2 { color: #3a5cff; margin: 0; font-size: 24px; }
    .sf-input-group { margin-bottom: 20px; }
    .sf-input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
    
    input, select, textarea { 
        width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #edf2f7; 
        font-size: 15px; box-sizing: border-box; background: #f8fafc;
    }
    
    select { appearance: none; background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233a5cff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 15px center; background-size: 15px; padding-right: 40px !important; }

    .sf-btn-submit { background: #3a5cff; color: #fff; border: none; padding: 16px; border-radius: 14px; width: 100%; font-weight: 700; cursor: pointer; transition: 0.3s; }
    .sf-btn-submit:hover { background: #2f49d8; transform: translateY(-2px); }
    
    .sf-panic-btn { position: fixed; bottom: 20px; right: 20px; background: #ff4757; color: white; border: none; padding: 15px 25px; border-radius: 50px; cursor: pointer; font-weight: bold; box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4); }

    .sf-row { display: grid; grid-template-columns: 1fr 2fr; gap: 15px; }
    .sf-success { text-align: center; }
    .sf-icon { font-size: 50px; color: #3a5cff; margin-bottom: 15px; }
</style>

<script>
function handleFormSubmit(event) {
    event.preventDefault();
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerText = 'Відправка...';

    const formData = new FormData(event.target);

    fetch("{{ route('safe.store') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            document.getElementById('sf-form-body').style.display = 'none';
            document.getElementById('sf-success').style.display = 'block';
        }
    })
    .catch(() => alert('Помилка сервера. Перевірте з’єднання в Navicat.'));
}

function resetForm() {
    location.reload();
}
</script>