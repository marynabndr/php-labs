document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('openSimBtn');
    const overlay = document.getElementById('simOverlay');
    const closeBtn = document.getElementById('closeBtn');
    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopBtn');
    const reloadBtn = document.getElementById('reloadBtn');
    const room = document.getElementById('room');
    const statusMsg = document.getElementById('statusMsg');
    
    const resultsContainer = document.getElementById('resultsContainer');
    const logsBody = document.getElementById('logsBody');

    let timer = null;
    let eventId = 0;
    let items = [];
    let localLogs = []; // Для LocalStorage

    // 1. Відкриття вікна
    openBtn.addEventListener('click', () => {
        overlay.style.display = 'flex'; // Показуємо оверлей
        resultsContainer.style.display = 'none';
        
        // Очищення даних
        localLogs = [];
        localStorage.setItem('sim_logs', JSON.stringify([]));
        fetch('server.php', { method: 'POST', body: new URLSearchParams('action=clear') });
        
        initRoom();
    });

    // 2. Закриття вікна
    closeBtn.addEventListener('click', () => {
        stopSim();
        overlay.style.display = 'none';
        showResults();
    });

    // 3. Керування
    startBtn.addEventListener('click', () => {
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-block';
        logEvent('User', 'Start Simulation');
        startSim();
    });

    stopBtn.addEventListener('click', () => {
        stopSim();
        stopBtn.style.display = 'none';
        startBtn.style.display = 'inline-block';
        logEvent('User', 'Stop Simulation');
    });

    reloadBtn.addEventListener('click', () => {
        initRoom();
        reloadBtn.style.display = 'none';
        startBtn.style.display = 'inline-block';
        statusMsg.innerText = "Меблі скинуто";
    });

   
    function initRoom() {
        room.innerHTML = '';
        const w = room.clientWidth;
        const h = room.clientHeight;

        
        items = [
            { el: createItem('item-sofa', 'Диван'), x: 20, y: Math.random()*(h-60), dx: 3, dy: 2, size: 50 },
            { el: createItem('item-table', 'Стіл'), x: Math.random()*(w-50), y: 20, dx: -2, dy: 4, size: 40 }
        ];
        draw();
    }

    function createItem(cls, txt) {
        const div = document.createElement('div');
        div.className = `furniture ${cls}`;
        div.innerText = txt;
        room.appendChild(div);
        return div;
    }

    function startSim() {
        if(timer) return;
        timer = setInterval(update, 40); // 40ms = 25 FPS
    }

    function stopSim() {
        clearInterval(timer);
        timer = null;
    }

    function update() {
        const w = room.clientWidth;
        const h = room.clientHeight;
        let collision = false;

        items.forEach(item => {
            item.x += item.dx;
            item.y += item.dy;

            // Стіни
            if(item.x <= 0 || item.x >= w - item.size) { item.dx *= -1; logEvent('Wall', `Hit X (${item.el.innerText})`); }
            if(item.y <= 0 || item.y >= h - item.size) { item.dy *= -1; logEvent('Wall', `Hit Y (${item.el.innerText})`); }
        });

        // Зіткнення між собою
        const dx = items[0].x - items[1].x;
        const dy = items[0].y - items[1].y;
        const dist = Math.sqrt(dx*dx + dy*dy);
        
        if(dist < (items[0].size/2 + items[1].size/2)) {
            collision = true;
            logEvent('Crash', 'Меблі зіткнулись!');
        } else {
            
        }

        draw();

        if(collision) {
            stopSim();
            stopBtn.style.display = 'none';
            reloadBtn.style.display = 'inline-block';
            statusMsg.innerText = "АВАРІЯ! ТЕСТ ЗАВЕРШЕНО.";
        }
    }

    function draw() {
        items.forEach(i => {
            i.el.style.left = i.x + 'px';
            i.el.style.top = i.y + 'px';
        });
    }

    // --- СЕРВЕР І LS ---
    function logEvent(type, msg) {
        eventId++;
        const txt = `${type}: ${msg}`;
        statusMsg.innerText = txt;
        const timeStr = new Date().toISOString();

        // 1. На сервер (миттєво)
        const data = new URLSearchParams();
        data.append('action', 'log');
        data.append('id', eventId);
        data.append('msg', txt);
        data.append('time', timeStr);
        fetch('server.php', { method: 'POST', body: data });

        // 2. В LocalStorage
        localLogs.push({ id: eventId, msg: txt, time: timeStr });
        localStorage.setItem('sim_logs', JSON.stringify(localLogs));
    }

    async function showResults() {
        resultsContainer.style.display = 'block';
        logsBody.innerHTML = '<tr><td colspan="5">Завантаження...</td></tr>';

        const lsData = JSON.parse(localStorage.getItem('sim_logs')||'[]');
        
        try {
            const res = await fetch('server.php?action=get_logs');
            const srvData = await res.json();

            logsBody.innerHTML = '';
            const count = Math.max(lsData.length, srvData.length);
            
            for(let i=0; i<count; i++) {
                const l = lsData[i] || {};
                const s = srvData[i] || {};
                
                let diff = '-';
                if(s.server_time && l.time) {
                    diff = "OK"; 
                }

                const row = `<tr>
                    <td>${l.id || s.id}</td>
                    <td>${l.msg || s.msg}</td>
                    <td>${l.time ? l.time.slice(11,23) : '-'}</td>
                    <td>${s.formatted_srt || '-'}</td>
                    <td>${diff}</td>
                </tr>`;
                logsBody.innerHTML += row;
            }
        } catch(e) {
            logsBody.innerHTML = '<tr><td colspan="5">Помилка сервера</td></tr>';
        }
    }
});