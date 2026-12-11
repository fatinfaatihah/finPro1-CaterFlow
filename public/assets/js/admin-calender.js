// public/assets/js/admin-calender.js

const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
let currentDate = new Date(); // Otomatis pakai tanggal, bulan, dan tahun sekarang
let currentView = 'monthly'; // 'monthly' atau 'weekly'

// Ambil data schedules dari atribut data-schedules di #calendar-page
const calendarPageEl = document.getElementById('calendar-page');
let schedules = [];

if (calendarPageEl && calendarPageEl.dataset.schedules) {
    try {
        schedules = JSON.parse(calendarPageEl.dataset.schedules);
    } catch (e) {
        schedules = [];
    }
}

window.addEventListener('DOMContentLoaded', () => {
    renderCalendar();
});

// 1. Ganti Mode Tampilan (Bulanan vs Mingguan)
function switchView(viewMode) {
    currentView = viewMode;
    const btnMonthly = document.getElementById('btn-monthly');
    const btnWeekly = document.getElementById('btn-weekly');

    if (viewMode === 'monthly') {
        btnMonthly.className = "px-4 py-1.5 bg-brand-brown text-white font-semibold rounded-xl transition-all";
        btnWeekly.className = "px-4 py-1.5 text-brand-muted font-medium hover:text-brand-brown transition-all";
    } else {
        btnWeekly.className = "px-4 py-1.5 bg-brand-brown text-white font-semibold rounded-xl transition-all";
        btnMonthly.className = "px-4 py-1.5 text-brand-muted font-medium hover:text-brand-brown transition-all";
    }
    renderCalendar();
}

// 2. Navigasi Panah Tanggal (Next/Prev Bulan atau Minggu)
function navigateDate(dir) {
    if (currentView === 'monthly') {
        currentDate.setMonth(currentDate.getMonth() + dir);
    } else {
        currentDate.setDate(currentDate.getDate() + (dir * 7));
    }
    renderCalendar();
}

// Helper filter jadwal per tanggal
function filterSchedulesByDate(dateStr, searchVal, statusVal) {
    return schedules.filter(s => {
        const name = (s.name || '').toLowerCase();
        const menu = (s.menu || '').toLowerCase();
        const status = (s.status || '').toLowerCase();
        const matchDate = s.date === dateStr;
        const matchSearch = name.includes(searchVal) || menu.includes(searchVal);
        const matchStatus = statusVal === 'Semua' || status === statusVal.toLowerCase();
        return matchDate && matchSearch && matchStatus;
    });
}

// 3. Render Grid Utama
function renderCalendar() {
    const grid = document.getElementById('calendar-grid');
    grid.innerHTML = '';

    const searchVal = document.getElementById('search-input').value.toLowerCase();
    const statusVal = document.getElementById('status-filter').value;
    let visibleCount = 0;

    if (currentView === 'monthly') {
        // RENDER MODE BULANAN
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        document.getElementById('current-period-text').innerText = `${months[month]} ${year}`;

        const firstDayIndex = (new Date(year, month, 1).getDay() + 6) % 7;
        const totalDays = new Date(year, month + 1, 0).getDate();
        const prevTotalDays = new Date(year, month, 0).getDate();

        // Tanggal bulan sebelumnya
        for (let i = firstDayIndex; i > 0; i--) {
            grid.innerHTML += `<div class="bg-white min-h-[110px] min-w-0 overflow-hidden p-2 text-xs text-gray-300 font-medium">${prevTotalDays - i + 1}</div>`;
        }

        // Tanggal bulan aktif
        for (let day = 1; day <= totalDays; day++) {
            const formattedDay = day < 10 ? '0' + day : day;
            const formattedMonth = (month + 1) < 10 ? '0' + (month + 1) : (month + 1);
            const dateStr = `${year}-${formattedMonth}-${formattedDay}`;

            const daySchedules = filterSchedulesByDate(dateStr, searchVal, statusVal);
            visibleCount += daySchedules.length;
            const itemsHtml = generateScheduleBadges(daySchedules);

            grid.innerHTML += `
                <div class="bg-white min-h-[110px] min-w-0 overflow-hidden p-2 text-xs font-semibold text-brand-dark flex flex-col justify-between">
                    <div class="min-w-0">
                        <span>${day}</span>
                        ${itemsHtml}
                    </div>
                </div>
            `;
        }
    } else {
        // RENDER MODE MINGGUAN (7 HARI AKTIF)
        const currDayOfWeek = (currentDate.getDay() + 6) % 7; // Senin = 0
        const monday = new Date(currentDate);
        monday.setDate(currentDate.getDate() - currDayOfWeek);

        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);

        document.getElementById('current-period-text').innerText =
            `${monday.getDate()} ${months[monday.getMonth()]} - ${sunday.getDate()} ${months[sunday.getMonth()]} ${sunday.getFullYear()}`;

        for (let i = 0; i < 7; i++) {
            const tempDate = new Date(monday);
            tempDate.setDate(monday.getDate() + i);

            const year = tempDate.getFullYear();
            const month = tempDate.getMonth();
            const day = tempDate.getDate();

            const formattedDay = day < 10 ? '0' + day : day;
            const formattedMonth = (month + 1) < 10 ? '0' + (month + 1) : (month + 1);
            const dateStr = `${year}-${formattedMonth}-${formattedDay}`;

            const daySchedules = filterSchedulesByDate(dateStr, searchVal, statusVal);
            visibleCount += daySchedules.length;
            const itemsHtml = generateScheduleBadges(daySchedules);

            grid.innerHTML += `
                <div class="bg-white min-h-[220px] min-w-0 overflow-hidden p-3 text-xs font-semibold text-brand-dark flex flex-col justify-between border-t-2 border-brand-terracota/30">
                    <div class="min-w-0">
                        <div class="flex justify-between items-center mb-2 pb-1 border-b border-brand-creamDark/50">
                            <span class="text-brand-brown font-bold text-sm">${day}</span>
                            <span class="text-[10px] text-brand-muted font-normal">${months[month].substring(0,3)}</span>
                        </div>
                        ${itemsHtml}
                    </div>
                </div>
            `;
        }
    }

    document.getElementById('total-count').innerText = visibleCount;
}

// Helper Badge Warna per Status
function generateScheduleBadges(daySchedules) {
    let itemsHtml = '';
    daySchedules.forEach(item => {
        const statusClean = (item.status || '').toLowerCase();
        let badgeBg = "bg-amber-50 border-amber-200 text-amber-900";
        if (statusClean === 'dp') badgeBg = "bg-blue-50 border-blue-200 text-blue-900";
        if (statusClean === 'lunas') badgeBg = "bg-emerald-50 border-emerald-200 text-emerald-900";
        if (statusClean === 'selesai') badgeBg = "bg-gray-100 border-gray-300 text-gray-700";

        itemsHtml += `
            <div class="mt-1 ${badgeBg} border p-1.5 rounded-lg text-[10px] shadow-sm min-w-0 overflow-hidden">
                <div class="flex items-center justify-between gap-1 font-bold">
                    <span class="truncate">${item.time || ''}</span>
                    <span class="uppercase text-[9px] shrink-0">${item.status || ''}</span>
                </div>
                <div class="truncate font-medium mt-0.5">${item.name || ''}</div>
            </div>
        `;
    });
    return itemsHtml;
}

function openModal() {
    document.getElementById('scheduleModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('scheduleModal').classList.add('hidden');
}

function saveSchedule(e) {
    e.preventDefault();
    const name = document.getElementById('input-name').value;
    const date = document.getElementById('input-date').value;
    const time = document.getElementById('input-time').value;
    const menu = document.getElementById('input-menu').value;
    const status = document.getElementById('input-status').value;
    const portion = document.getElementById('input-portion').value;

    schedules.push({
        id: Date.now(),
        name: name,
        date: date,
        time: time,
        menu: menu,
        status: status,
        portion: portion
    });

    currentDate = new Date(date);
    renderCalendar();
    closeModal();
    e.target.reset();
}