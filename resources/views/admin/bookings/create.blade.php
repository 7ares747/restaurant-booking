@extends('layouts.layout')

@section('content')
    <div class="container">
        <h2>Забронировать столик</h2>

        <form id="booking-form">
            @csrf

            <div class="mb-3">
                <label for="guests_count" class="form-label">Количество гостей</label>
                <input type="number" name="guests_count" id="guests_count" class="form-control" min="1" max="20" value="2" required>
            </div>
            <div class="mb-3">
                <label for="booking_date" class="form-label">Дата</label>
                <input type="date" name="booking_date" id="booking_date" class="form-control" min="{{ date('Y-m-d') }}" value="2026-03-09" required>
            </div>
            <div class="mb-3">
                <label for="booking_time" class="form-label">Время</label>
                <select name="booking_time" id="booking_time" class="form-control" required>
                    <option value="">-- Выберите время --</option>
                    <option value="12:00">12:00</option>
                    <option value="13:00" selected>13:00</option>
                    <option value="14:00">14:00</option>
                    <option value="15:00">15:00</option>
                    <option value="16:00">16:00</option>
                    <option value="17:00">17:00</option>
                    <option value="18:00">18:00</option>
                    <option value="19:00">19:00</option>
                    <option value="20:00">20:00</option>
                </select>
            </div>

            <button type="button" id="check-availability" class="btn btn-primary">Проверить доступные столики</button>
        </form>

        <!-- Контейнер для результатов -->
        <div id="tables-list" class="mt-4" style="display: none;">
            <h3>Доступные столики</h3>
            <div class="row" id="tables-container"></div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM загружен');

        const btn = document.getElementById('check-availability');
        console.log('Кнопка найдена?', btn ? 'Да' : 'Нет');

        if (btn) {
            btn.addEventListener('click', function() {
                console.log('Кнопка нажата!');

                const date = document.getElementById('booking_date').value;
                const time = document.getElementById('booking_time').value;

                console.log('Дата:', date, 'Время:', time);

                fetch(`/available-tables?date=${date}&time=${time}`)
                    .then(response => {
                        console.log('Статус (проверка столиков):', response.status);
                        console.log('Content-Type:', response.headers.get('content-type'));
                        return response.text().then(text => {
                            console.log('Ответ сервера (проверка столиков):', text.substring(0, 200));
                            try {
                                return JSON.parse(text);
                            } catch (e) {
                                console.error('Не JSON, а:', text);
                                throw new Error('Сервер вернул не JSON');
                            }
                        });
                    })
                    .then(tables => {
                        console.log('Получены столики:', tables);

                        const container = document.getElementById('tables-container');
                        const tablesList = document.getElementById('tables-list');

                        container.innerHTML = '';

                        if (tables.length === 0) {
                            container.innerHTML = '<p class="text-danger">Нет свободных столиков</p>';
                        } else {
                            tables.forEach(table => {
                                container.innerHTML += `
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">${table.number}</h5>
                                            <p class="card-text">Мест: ${table.seats}</p>
                                            <p class="card-text">${table.description || ''}</p>
                                            <button class="btn btn-sm btn-success book-table"
                                                    data-table-id="${table.id}"
                                                    data-date="${date}"
                                                    data-time="${time}">
                                                Забронировать
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                            });
                        }

                        tablesList.style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Ошибка при проверке столиков:', error);
                        alert('Произошла ошибка при проверке столиков');
                    });
            });
        }
    });

    // Обработчик, чтоб забронировать
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('book-table')) {
            e.preventDefault();

            const button = e.target;
            const tableId = button.dataset.tableId;
            const date = button.dataset.date;
            const time = button.dataset.time;
            const guestsCount = document.getElementById('guests_count').value;

            console.log('Бронь отправляется:', {tableId, date, time, guestsCount});

            fetch('/bookings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    table_id: tableId,
                    booking_date: date,
                    booking_time: time,
                    guests_count: guestsCount
                })
            })
                .then(async response => {
                    console.log('Статус ответа (бронь):', response.status);
                    console.log('Content-Type (бронь):', response.headers.get('content-type'));

                    const text = await response.text();
                    console.log('Ответ сервера (бронь, первые 500 символов):', text.substring(0, 500));

                    // Проверяем, что ответ начинается с '{' или '[' (JSON)
                    if (text.trim().startsWith('{') || text.trim().startsWith('[')) {
                        return JSON.parse(text);
                    } else {
                        console.error('Полный ответ сервера:', text);
                        throw new Error(`Сервер вернул не JSON, а: ${text.substring(0, 100)}...`);
                    }
                })
                .then(data => {
                    console.log('Ответ сервера (распарсенный):', data);
                    if (data.success) {
                        alert('Бронь успешно создана!');
                        document.getElementById('check-availability').click();
                    } else {
                        alert(data.error || 'Ошибка при бронировании');
                    }
                })
                .catch(error => {
                    console.error('Ошибка при бронировании:', error);
                    alert('Произошла ошибка при бронировании. Смотри консоль (F12)');
                });
        }
    });
</script>
