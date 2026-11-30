let activeCategory = 'all';
let toastTimeout;

function calculateBudgetFromSlider() {
    const maxPrice = parseInt(document.getElementById('price-range').value);
    document.getElementById('range-max-label').innerText = 'Maks. Rp' + maxPrice.toLocaleString('id-ID');
    filterMenuCards(activeCategory, maxPrice);
}

function calculateBudget() {
    const budget = parseInt(document.getElementById('input-budget').value) || 0;
    const portion = parseInt(document.getElementById('input-portion').value) || 1;
    const maxPerPortion = Math.floor(budget / portion);

    document.getElementById('max-per-portion').innerText = 'Rp' + maxPerPortion.toLocaleString('id-ID');

    const slider = document.getElementById('price-range');
    slider.value = Math.min(100000, Math.max(10000, maxPerPortion));
    document.getElementById('range-max-label').innerText = 'Maks. Rp' + maxPerPortion.toLocaleString('id-ID');

    filterMenuCards(activeCategory, maxPerPortion);
}

function filterCategory(category, btnElement) {
    activeCategory = category;

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.className = "filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium";
    });
    btnElement.className = "filter-btn px-5 py-2 rounded-full bg-brand-brown text-white text-xs font-semibold shadow-sm transition-all";

    const currentMaxPrice = parseInt(document.getElementById('price-range').value);
    filterMenuCards(activeCategory, currentMaxPrice);
}

function filterMenuCards(category, maxPrice) {
    document.querySelectorAll('.menu-card').forEach(card => {
        const cardCat = card.dataset.category;
        const cardPrice = parseInt(card.dataset.price);

        const matchCategory = (category === 'all' || cardCat === category);
        const matchPrice = (cardPrice <= maxPrice);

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