let activeCategory = 'all';
let maxPriceFilter = null; // null berarti kalkulator belum dipakai -> tampilkan semua menu
let toastTimeout;

document.addEventListener('DOMContentLoaded', () => {
    resetCalculator();
});

function calculateBudgetFromSlider() {
    const slider = document.getElementById('price-range');
    const val = parseInt(slider.value, 10) || 0;

    if (val <= 0) {
        maxPriceFilter = null;
        document.getElementById('range-max-label').innerText = 'Semua Harga';
        document.getElementById('max-per-portion').innerText = 'Rp0';
    } else {
        maxPriceFilter = val;
        document.getElementById('range-max-label').innerText = 'Maks. Rp' + val.toLocaleString('id-ID');
        document.getElementById('max-per-portion').innerText = 'Rp' + val.toLocaleString('id-ID');
    }

    filterMenuCards(activeCategory, maxPriceFilter);
}

function calculateBudget() {
    const budgetEl = document.getElementById('input-budget');
    const portionEl = document.getElementById('input-portion');
    const slider = document.getElementById('price-range');

    const budget = Math.max(0, parseInt(budgetEl.value, 10) || 0);
    const portion = Math.max(0, parseInt(portionEl.value, 10) || 0);

    // Jika keduanya masih 0, anggap kalkulator belum dipakai -> tampilkan semua menu
    if (budget === 0 && portion === 0) {
        maxPriceFilter = null;
        slider.value = 0;
        document.getElementById('max-per-portion').innerText = 'Rp0';
        document.getElementById('range-max-label').innerText = 'Semua Harga';
        filterMenuCards(activeCategory, null);
        return;
    }

    let maxPerPortion = 0;
    if (budget > 0 && portion > 0) {
        maxPerPortion = Math.floor(budget / portion);
    } else if (budget > 0 && portion === 0) {
        // Kalau baru isi budget saja, pakai nilai budget sebagai batas maksimal per porsi sementara
        maxPerPortion = budget;
    } else {
        // Kalau baru isi porsi saja, kalkulator belum membatasi harga
        maxPriceFilter = null;
        slider.value = 0;
        document.getElementById('max-per-portion').innerText = 'Rp0';
        document.getElementById('range-max-label').innerText = 'Semua Harga';
        filterMenuCards(activeCategory, null);
        return;
    }

    maxPriceFilter = maxPerPortion;
    document.getElementById('max-per-portion').innerText = 'Rp' + maxPerPortion.toLocaleString('id-ID');

    const clampedSlider = Math.min(100000, Math.max(0, maxPerPortion));
    slider.value = clampedSlider;
    document.getElementById('range-max-label').innerText = 'Maks. Rp' + maxPerPortion.toLocaleString('id-ID');

    filterMenuCards(activeCategory, maxPriceFilter);
}

function resetCalculator() {
    const budgetEl = document.getElementById('input-budget');
    const portionEl = document.getElementById('input-portion');
    const slider = document.getElementById('price-range');

    if (budgetEl) budgetEl.value = 0;
    if (portionEl) portionEl.value = 0;
    if (slider) slider.value = 0;

    maxPriceFilter = null;
    document.getElementById('max-per-portion').innerText = 'Rp0';
    document.getElementById('range-max-label').innerText = 'Semua Harga';

    filterMenuCards(activeCategory, null);
}

function filterCategory(category, btnElement) {
    activeCategory = category;

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.className = "filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium";
    });
    if (btnElement) {
        btnElement.className = "filter-btn px-5 py-2 rounded-full bg-brand-brown text-white text-xs font-semibold shadow-sm transition-all";
    }

    filterMenuCards(activeCategory, maxPriceFilter);
}

function filterMenuCards(category, maxPrice) {
    document.querySelectorAll('.menu-card').forEach(card => {
        const cardCat = card.dataset.category;
        const cardPrice = parseInt(card.dataset.price, 10) || 0;

        const matchCategory = (category === 'all' || cardCat === category);
        const matchPrice = (maxPrice === null) ? true : (cardPrice <= maxPrice);

        card.style.display = (matchCategory && matchPrice) ? 'flex' : 'none';
    });
}

function addToCart(menuId) {
    const configEl = document.getElementById('menu-config');
    const metaCsrf = document.querySelector('meta[name="csrf-token"]');

    if (!configEl) {
        alert('Elemen #menu-config belum dipasang di user-menu.blade.php!');
        return;
    }
    if (!metaCsrf) {
        alert('Meta csrf-token belum dipasang di appUser.blade.php!');
        return;
    }

    const addUrl = configEl.dataset.addUrl;
    const csrfToken = metaCsrf.content;

    fetch(`${addUrl}/${menuId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP status ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = data.total_items;
                badge.classList.remove('hidden');
                badge.classList.add('scale-125');
                setTimeout(() => badge.classList.remove('scale-125'), 200);
            }
            showCartToast(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal menambah ke keranjang: ' + error.message);
    });
}

function showCartToast(message) {
    const toast = document.getElementById('cart-toast');
    if (!toast) return;

    document.getElementById('toast-title').innerText = message;

    toast.classList.remove('opacity-0', 'translate-y-4');
    toast.classList.add('opacity-100', 'translate-y-0');

    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        toast.classList.remove('opacity-100', 'translate-y-0');
        toast.classList.add('opacity-0', 'translate-y-4');
    }, 2500);
}