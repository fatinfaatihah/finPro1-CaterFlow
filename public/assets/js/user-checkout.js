let currentStep = 1;

function updateRowQty(btn, change) {
    const row = btn.closest('.cart-item-row');
    const price = parseInt(row.dataset.price);
    const minQty = parseInt(row.dataset.min) || 1;
    const qtyEl = row.querySelector('.qty-val');
    const itemTotalEl = row.querySelector('.item-total');

    let currentQty = parseInt(qtyEl.innerText);
    let newQty = Math.max(minQty, currentQty + change);

    qtyEl.innerText = newQty;
    itemTotalEl.innerText = 'Rp' + (newQty * price).toLocaleString('id-ID');

    recalculateAll();
}

function removeCartItem(btn) {
    if (!confirm('Hapus menu ini dari keranjang?')) return;

    const configEl = document.getElementById('checkout-config');
    const metaCsrf = document.querySelector('meta[name="csrf-token"]');

    if (!configEl) {
        alert('Elemen #checkout-config belum dipasang di user-checkout.blade.php!');
        return;
    }
    if (!metaCsrf) {
        alert('Meta csrf-token belum dipasang di appUser.blade.php!');
        return;
    }

    const row = btn.closest('.cart-item-row');
    const menuId = row.dataset.id;

    fetch(configEl.dataset.removeUrl, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': metaCsrf.content
        },
        body: JSON.stringify({ id: menuId })
    })
    .then(res => {
        if (!res.ok) {
            throw new Error('HTTP status ' + res.status);
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            row.remove();
            recalculateAll();

            const badge = document.getElementById('cart-badge');
            if (badge) badge.textContent = data.total_items;

            if (document.querySelectorAll('.cart-item-row').length === 0) {
                location.reload();
            }
        }
    })
    .catch(error => {
        console.error('Gagal menghapus item:', error);
        alert('Gagal menghapus item: ' + error.message);
    });
}

function recalculateAll() {
    let grandTotal = 0;
    document.querySelectorAll('.cart-item-row').forEach(row => {
        const price = parseInt(row.dataset.price);
        const qty = parseInt(row.querySelector('.qty-val').innerText);
        grandTotal += price * qty;
    });

    const formattedTotal = 'Rp' + grandTotal.toLocaleString('id-ID');
    document.getElementById('subtotal-val').innerText = formattedTotal;
    document.getElementById('total-val').innerText = formattedTotal;

    const payTotalEl = document.getElementById('pay-total');
    if (payTotalEl) payTotalEl.innerText = formattedTotal;
}

function goToStep(step) {
    currentStep = step;

    document.getElementById('step-1-content').classList.add('hidden');
    document.getElementById('step-2-content').classList.add('hidden');
    document.getElementById('step-3-content').classList.add('hidden');

    document.getElementById('btn-step-1').classList.add('hidden');
    document.getElementById('btn-step-2').classList.add('hidden');
    document.getElementById('btn-step-3').classList.add('hidden');
    document.getElementById('btn-back').classList.add('hidden');
    document.getElementById('info-step-3').classList.add('hidden');

    const c1 = document.getElementById('circle-step-1');
    const c2 = document.getElementById('circle-step-2');
    const c3 = document.getElementById('circle-step-3');

    const t1 = document.getElementById('text-step-1');
    const t2 = document.getElementById('text-step-2');
    const t3 = document.getElementById('text-step-3');

    if (step === 1) {
        document.getElementById('step-1-content').classList.remove('hidden');
        document.getElementById('btn-step-1').classList.remove('hidden');

        c1.className = "w-9 h-9 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all";
        c2.className = "w-9 h-9 rounded-full bg-brand-creamDark text-brand-muted flex items-center justify-center font-bold text-xs transition-all";
        c3.className = "w-9 h-9 rounded-full bg-brand-creamDark text-brand-muted flex items-center justify-center font-bold text-xs transition-all";

        t1.className = "text-[10px] font-semibold text-brand-brown mt-1.5";
        t2.className = "text-[10px] font-medium text-brand-muted mt-1.5";
        t3.className = "text-[10px] font-medium text-brand-muted mt-1.5";

    } else if (step === 2) {
        document.getElementById('step-2-content').classList.remove('hidden');
        document.getElementById('btn-step-2').classList.remove('hidden');
        document.getElementById('btn-back').classList.remove('hidden');

        c1.className = "w-9 h-9 rounded-full bg-brand-brown text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all";
        c2.className = "w-9 h-9 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all";
        c3.className = "w-9 h-9 rounded-full bg-brand-creamDark text-brand-muted flex items-center justify-center font-bold text-xs transition-all";

        t1.className = "text-[10px] font-medium text-brand-muted mt-1.5";
        t2.className = "text-[10px] font-semibold text-brand-brown mt-1.5";
        t3.className = "text-[10px] font-medium text-brand-muted mt-1.5";

    } else if (step === 3) {
        document.getElementById('step-3-content').classList.remove('hidden');
        document.getElementById('btn-step-3').classList.remove('hidden');
        document.getElementById('btn-back').classList.remove('hidden');
        document.getElementById('info-step-3').classList.remove('hidden');

        c1.className = "w-9 h-9 rounded-full bg-brand-brown text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all";
        c2.className = "w-9 h-9 rounded-full bg-brand-brown text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all";
        c3.className = "w-9 h-9 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all";

        t1.className = "text-[10px] font-medium text-brand-muted mt-1.5";
        t2.className = "text-[10px] font-medium text-brand-muted mt-1.5";
        t3.className = "text-[10px] font-semibold text-brand-brown mt-1.5";
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goBack() {
    if (currentStep > 1) {
        goToStep(currentStep - 1);
    }
}

function handleFileUpload(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5 MB!');
            input.value = '';
            return;
        }

        document.getElementById('upload-icon').className = "fa-solid fa-file-circle-check text-emerald-600 text-2xl mb-2";
        document.getElementById('upload-title').innerText = file.name;
        document.getElementById('upload-title').className = "text-xs font-bold text-emerald-700 mb-1";
        document.getElementById('upload-subtitle').innerText = "Klik untuk mengganti file";

        const btnSubmit = document.getElementById('btn-step-3');
        btnSubmit.classList.remove('bg-[#E2C3B3]', 'cursor-not-allowed');
        btnSubmit.classList.add('bg-brand-terracota', 'hover:bg-[#A85E38]', 'cursor-pointer', 'shadow-md');
    }
}

function submitOrder() {
    const fileInput = document.getElementById('payment-proof');
    if (!fileInput || !fileInput.files.length) {
        alert('Silakan unggah bukti pembayaran terlebih dahulu!');
        return;
    }
    const config = document.getElementById('checkout-config').dataset;
    window.location.href = config.ordersUrl;
}