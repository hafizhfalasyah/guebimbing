// <!-- JS: Toggle Lihat Detail -->
document.querySelectorAll('[data-toggle="details"]').forEach(btn => {
  btn.addEventListener('click', (e) => {
    const card = e.currentTarget.closest('[data-card]');
    const panel = card.querySelector('[data-details]');
    const icon = e.currentTarget.querySelector('svg');
    const isOpen = !panel.classList.contains('hidden');

    // Tutup semua panel lain
    document.querySelectorAll('[data-card]').forEach(otherCard => {
      if (otherCard !== card) {
        const otherPanel = otherCard.querySelector('[data-details]');
        const otherIcon = otherCard.querySelector('[data-toggle="details"] svg');
        if (otherPanel) otherPanel.classList.add('hidden');
        if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
      }
    });

    // Toggle panel yang diklik
    panel.classList.toggle('hidden', isOpen);
    icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
  });
});

// <!-- JS: mobile menu + year -->
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn?.addEventListener('click', () => {
  const isHidden = mobileMenu.classList.contains('hidden');
  mobileMenu.classList.toggle('hidden');
  menuBtn.setAttribute('aria-expanded', String(isHidden));
});
document.getElementById('yearSpan').textContent = new Date().getFullYear();


// <!-- JS: Video Modal -->
document.querySelectorAll('[data-video]').forEach(button => {
  button.addEventListener('click', e => {
    const videoUrl = e.currentTarget.getAttribute('data-video');
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('videoFrame');
    iframe.src = videoUrl + '?autoplay=1';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  });
});

document.getElementById('closeModal').addEventListener('click', () => {
  const modal = document.getElementById('videoModal');
  const iframe = document.getElementById('videoFrame');
  iframe.src = '';
  modal.classList.add('hidden');
  modal.classList.remove('flex');
});

// Tutup modal saat klik di luar iframe
document.getElementById('videoModal').addEventListener('click', e => {
  if (e.target.id === 'videoModal') {
    document.getElementById('closeModal').click();
  }
});

  // Tahun dinamis (pastikan hanya ada 1 elemen #yearSpan di halaman)
  const y = document.getElementById('yearSpan'); if (y) y.textContent = new Date().getFullYear();


// ---------- CART (DB-based) ----------
document.addEventListener("DOMContentLoaded", () => {
  const CSRF = document.querySelector('meta[name="csrf-token"]').content;
  const fmt = (n) => (n || 0).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });

  // Elemen DOM
  const cartBtn = document.getElementById('cartBtn');
  const cartPanel = document.getElementById('cartPanel');
  const cartBtnMobile = document.getElementById('cartBtnMobile');
  const cartPanelMob = document.getElementById('cartPanelMobile');
  const overlayMob = document.getElementById('cartOverlayMobile');
  const closeBtn = document.getElementById('closeCart');
  const closeBtnMob = document.getElementById('closeCartMobile');
  const clearBtn = document.getElementById('clearCart');
  const clearBtnMob = document.getElementById('clearCartMobile');

  const isMobile = () => window.matchMedia('(max-width: 767px)').matches;

  // ---------- OPEN / CLOSE ----------
  function openCart() {
    if (isMobile()) {
      cartPanelMob?.classList.remove('translate-x-full');
      overlayMob?.classList.remove('hidden');
    } else {
      cartPanel?.classList.remove('hidden');
      cartPanel?.setAttribute('aria-hidden', 'false');
    }
  }
  function closeCart() {
    if (isMobile()) {
      cartPanelMob?.classList.add('translate-x-full');
      overlayMob?.classList.add('hidden');
    } else {
      cartPanel?.classList.add('hidden');
      cartPanel?.setAttribute('aria-hidden', 'true');
    }
  }

  cartBtn?.addEventListener('click', (e) => { e.preventDefault(); openCart(); });
  cartBtnMobile?.addEventListener('click', (e) => { e.preventDefault(); openCart(); });
  closeBtn?.addEventListener('click', closeCart);
  closeBtnMob?.addEventListener('click', closeCart);
  overlayMob?.addEventListener('click', closeCart);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeCart(); });

  // ---------- FETCH & RENDER ----------
  async function fetchCart() {
    const res = await fetch('/cart');
    return await res.json();
  }

  function updateBadge(count) {
    ['cartBadge', 'cartBadgeMobile'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.textContent = count;
    });
  }

  function renderCart(items, total) {
    const sets = [
      { list: 'cartItems', total: 'cartTotal' },
      { list: 'cartItemsMobile', total: 'cartTotalMobile' },
    ];
    sets.forEach(({ list, total }) => {
      const wrap = document.getElementById(list);
      const totalEl = document.getElementById(total);
      if (!wrap || !totalEl) return;

      if (!items.length) {
        wrap.innerHTML = `<div class="py-6 text-sm text-slate-500">Keranjang masih kosong.</div>`;
        totalEl.textContent = fmt(0);
        return;
      }

      wrap.innerHTML = items.map(it => `
        <div class="py-4 flex items-start justify-between gap-4">
          <div>
            <div class="font-medium text-slate-900">${it.name}</div>
            <div class="text-sm text-slate-500">Durasi: ${it.sessions} • Qty: ${it.qty}</div>
            <div class="text-sm text-slate-700 mt-1">${fmt(it.price)}</div>
          </div>
          <div class="flex items-center gap-2">
            <button class="px-2 py-1 ring-1 ring-slate-200 rounded hover:bg-slate-50" onclick="updateQty(${it.id}, ${it.qty - 1})">−</button>
            <button class="px-2 py-1 ring-1 ring-slate-200 rounded hover:bg-slate-50" onclick="updateQty(${it.id}, ${it.qty + 1})">+</button>
            <button class="px-2 py-1 text-red-600 hover:underline" onclick="removeItem(${it.id})">Hapus</button>
          </div>
        </div>
      `).join('');
      totalEl.textContent = fmt(total);
    });
  }

  async function refreshCart() {
    const data = await fetchCart();
    updateBadge(data.count);
    renderCart(data.items, data.total);
  }

  // ---------- API ACTIONS ----------
  async function addToCart(packageId) {
    await fetch('/cart/store', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ package_id: packageId, qty: 1 }),
    });
    await refreshCart();
    openCart();
  }
  async function updateQty(packageId, qty) {
    if (qty < 1) return;
    await fetch('/cart/update', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ package_id: packageId, qty }),
    });
    await refreshCart();
  }
  async function removeItem(packageId) {
    await fetch('/cart/remove', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ package_id: packageId }),
    });
    await refreshCart();
  }
  async function clearCartAll() {
    await fetch('/cart/clear', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF },
    });
    await refreshCart();
  }

  // ---------- INIT ----------
  clearBtn?.addEventListener('click', clearCartAll);
  clearBtnMob?.addEventListener('click', clearCartAll);

  document.body.addEventListener('click', (e) => {
    const addBtn = e.target.closest('[data-add-to-cart]');
    if (addBtn) {
      e.preventDefault();
      const card = addBtn.closest('[data-card]');
      if (!card) return;
      const packageId = card.dataset.id;
      addToCart(packageId);
    }
  });

  refreshCart();
});

// ---------- Expose globally ----------
window.updateQty = async (id, qty) => {
  const CSRF = document.querySelector('meta[name="csrf-token"]').content;
  await fetch('/cart/update', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
    body: JSON.stringify({ package_id: id, qty }),
  });
  const res = await fetch('/cart');
  const data = await res.json();
  const fmt = (n) => (n || 0).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
  ['cartItems', 'cartItemsMobile'].forEach(list => {
    const el = document.getElementById(list);
    if (el) el.innerHTML = '';
  });
  ['cartTotal', 'cartTotalMobile'].forEach(t => {
    const el = document.getElementById(t);
    if (el) el.textContent = fmt(data.total);
  });
  location.reload();
};
window.removeItem = async (id) => {
  const CSRF = document.querySelector('meta[name="csrf-token"]').content;
  await fetch('/cart/remove', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
    body: JSON.stringify({ package_id: id }),
  });
  location.reload();
};
