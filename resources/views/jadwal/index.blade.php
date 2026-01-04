<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Posyandu - Posyandu Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />
    <style>
        .date-cell { padding:4px 0; display:flex; justify-content:center;}
        .date-cell span { display:flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:9999px; transition:all 0.2s; font-weight:500;}
        .date-active span { background-color:#0ea5e9; color:white; font-weight:600; box-shadow:0 4px 10px rgba(14,165,233,0.4);}
        .date-has-event:not(.date-active) span { border:2px solid #38bdf8; color:#0c4a6e; background-color:#f0f9ff; font-weight:600;}
        .date-has-event:not(.date-active):hover span { background-color:#e0f2fe;}
        .event-card { border-radius:0.75rem; padding:1.25rem; margin-bottom:1rem; transition:transform 0.2s, box-shadow 0.2s;}
        .event-card:hover { transform:translateY(-2px); box-shadow:0 8px 15px rgba(0,0,0,0.05);}
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <nav class="bg-white/90 backdrop-blur-md shadow-sm fixed w-full top-0 z-20">
        <div class="w-full px-6 md:px-12 py-3 flex items-center">
            <button onclick="history.back()" class="flex items-center text-sky-700 hover:text-sky-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <h1 class="text-xl font-bold text-sky-700 ml-2">Jadwal Posyandu</h1>
        </div>
    </nav>

    <main class="flex-grow pt-[80px]">
        <div class="max-w-7xl mx-auto px-6 md:px-16 py-8">
            <header class="mb-10">
                <h1 class="text-4xl md:text-5xl font-extrabold text-sky-700 mb-2">
                    Jadwal Kegiatan Posyandu
                </h1>
                <p class="text-lg text-gray-600">
                    Lihat jadwal lengkap pemeriksaan, imunisasi, dan penyuluhan untuk bulan ini.
                </p>
            </header>

            <div class="grid lg:grid-cols-3 gap-10 items-start">
                <div id="calendar-widget" class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-xl border border-sky-100">
                    <div class="flex justify-between items-center mb-6 text-sky-800 font-bold text-2xl">
                        <button id="prevMonth" class="p-2 hover:bg-sky-50 rounded-full transition text-sky-600">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span id="monthTitle"></span>
                        <button id="nextMonth" class="p-2 hover:bg-sky-50 rounded-full transition text-sky-600">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-7 gap-2 border-b border-gray-200 pb-3 text-center text-sm uppercase">
                        <div class="text-gray-500 font-semibold">Min</div>
                        <div class="text-gray-500 font-semibold">Sen</div>
                        <div class="text-gray-500 font-semibold">Sel</div>
                        <div class="text-gray-500 font-semibold">Rab</div>
                        <div class="text-gray-500 font-semibold">Kam</div>
                        <div class="text-gray-500 font-semibold">Jum</div>
                        <div class="text-gray-500 font-semibold">Sab</div>
                    </div>

                    <div id="datesContainer" class="col-span-7 grid grid-cols-7 gap-2 mt-2 text-center text-sm"></div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-2xl shadow-xl border border-sky-100 sticky top-20">
                        <h3 class="text-2xl font-bold mb-4 border-b pb-2 text-sky-700" id="detailDate"></h3>
                        <div id="detailContent"></div>
                        <div id="noSchedule" class="hidden text-center p-8 bg-gray-100 rounded-lg">
                            <i class="fas fa-calendar-times text-gray-400 fa-3x mb-3"></i>
                            <p class="text-gray-600 font-medium">Tidak ada jadwal kegiatan di tanggal ini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#003D79] text-white text-center py-6 mt-12">
        <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua Hak Dilindungi.</p>
    </footer>

    <script>
        const datesContainer = document.getElementById('datesContainer');
        const detailDate = document.getElementById('detailDate');
        const detailContent = document.getElementById('detailContent');
        const noSchedule = document.getElementById('noSchedule');
        const monthTitle = document.getElementById('monthTitle');
        const prevMonthBtn = document.getElementById('prevMonth');
        const nextMonthBtn = document.getElementById('nextMonth');

        // --- Ambil data dari backend (Supabase) ---
        const SCHEDULE_DATA = @json($scheduleJs); 

        let currentDate = new Date();
        let currentActiveDate = Object.keys(SCHEDULE_DATA)[0] || new Date().toISOString().split('T')[0];

        const monthNames = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

        function getFormattedDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth()+1).padStart(2,'0');
            const day = String(date.getDate()).padStart(2,'0');
            return `${year}-${month}-${day}`;
        }

        function renderCalendar(date) {
            const year = date.getFullYear();
            const month = date.getMonth();
            monthTitle.textContent = `${monthNames[month]} ${year}`;
            datesContainer.innerHTML = '';

            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month+1, 0);
            const numDays = lastDay.getDate();
            const startDay = firstDay.getDay();

            for (let i=0; i<startDay; i++) datesContainer.innerHTML += `<div class="date-cell text-gray-300"></div>`;

            for (let d=1; d<=numDays; d++) {
                const fullDate = getFormattedDate(new Date(year, month, d));
                const hasEvent = SCHEDULE_DATA[fullDate] !== undefined;
                let cls = `date-cell text-gray-700 cursor-pointer transition`;
                if (fullDate===currentActiveDate) cls+=' date-active';
                else if(hasEvent) cls+=' date-has-event';
                const div = document.createElement('div');
                div.className = cls;
                div.dataset.date = fullDate;
                div.innerHTML = `<span>${d}</span>`;
                div.addEventListener('click', ()=>handleDateClick(div, fullDate));
                datesContainer.appendChild(div);
            }
        }

        function handleDateClick(el,date){
            document.querySelectorAll('.date-active').forEach(e=>e.classList.remove('date-active'));
            el.classList.add('date-active');
            currentActiveDate = date;
            renderScheduleDetails(date);
        }

        function renderScheduleDetails(date){
            detailDate.textContent = new Date(date+'T00:00:00').toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
            const events = SCHEDULE_DATA[date];
            if(events && events.length>0){
                let html = '';
                events.forEach(ev=>{
                    const isRutin = ev.kegiatan.includes('Rutin');
                    const bg = isRutin ? 'bg-sky-50' : 'bg-white';
                    const border = isRutin ? 'border-sky-300' : 'border-gray-200';
                    const iconColor = isRutin?'text-sky-600':'text-gray-600';
                    const textColor = isRutin?'text-sky-800':'text-gray-800';
                    html+=`
                        <div class="event-card border ${border} ${bg}">
                            <p class="font-bold text-lg ${textColor} mb-2 flex items-center">
                                <i class="${ev.icon} mr-3 ${iconColor} w-5"></i> ${ev.kegiatan}
                            </p>
                            <p class="text-sm text-gray-600 mb-3 flex items-center pl-1">
                                <i class="fas fa-clock mr-3 text-gray-500 w-4"></i> ${ev.waktu}
                            </p>
                            <div class="border-t border-dashed border-gray-300 pt-3 mt-3">
                                <p class="text-sm font-medium text-gray-600 mb-2">Rincian Kegiatan:</p>
                                <ul class="list-disc list-inside text-gray-700 space-y-1 text-sm pl-4">
                                    ${ev.detail.map(d=>`<li>${d}</li>`).join('')}
                                </ul>
                            </div>
                        </div>
                    `;
                });
                detailContent.innerHTML = html;
                detailContent.classList.remove('hidden');
                noSchedule.classList.add('hidden');
            } else {
                detailContent.classList.add('hidden');
                noSchedule.classList.remove('hidden');
            }
        }

        prevMonthBtn.addEventListener('click', ()=>{
            currentDate.setMonth(currentDate.getMonth()-1);
            currentActiveDate = getFormattedDate(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
            renderCalendar(currentDate);
            renderScheduleDetails(currentActiveDate);
        });

        nextMonthBtn.addEventListener('click', ()=>{
            currentDate.setMonth(currentDate.getMonth()+1);
            currentActiveDate = getFormattedDate(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
            renderCalendar(currentDate);
            renderScheduleDetails(currentActiveDate);
        });

        window.onload = ()=>{
            renderCalendar(currentDate);
            renderScheduleDetails(currentActiveDate);
        }
    </script>
</body>
</html>
