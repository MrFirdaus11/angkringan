function rupiah(n) {
  return 'Rp ' + Number(n).toLocaleString('id-ID');
}

// ========== CUSTOMER PAGE ==========
if (document.getElementById('menu-grid')) {
  let cart = {};
  let menuData = [];

  const menuGrid = document.getElementById('menu-grid');
  const cartEl = document.getElementById('floating-cart');
  const cartItems = document.getElementById('cart-items');
  const cartCount = document.getElementById('cart-count');
  const cartTotal = document.getElementById('cart-total');
  const btnPesan = document.getElementById('btn-pesan');
  const namaInput = document.getElementById('nama_pemesan');
  const toast = document.getElementById('toast');
  const cartOverlay = document.getElementById('cart-overlay');

  function loadMenu(kategori = 'semua') {
    menuGrid.innerHTML = `
      <div class="menu-card skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"></div></div>
      <div class="menu-card skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"></div></div>
      <div class="menu-card skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"></div></div>
      <div class="menu-card skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"></div></div>
    `;
    fetch('api/menu_list.php' + (kategori !== 'semua' ? '?kategori=' + kategori : ''))
      .then(r => r.json())
      .then(data => {
        menuData = data;
        renderMenu(data);
      });
  }

  function renderMenu(items) {
    menuGrid.innerHTML = items.map((item, index) => `
      <div class="menu-card" onclick="addToCart(${item.id})" style="animation-delay: ${index * 0.05}s">
        ${item.foto
          ? `<div class="menu-img-wrapper">
               <img src="assets/uploads/menu/${item.foto}" alt="${item.nama}" class="menu-img" loading="lazy">
               <div class="menu-img-overlay"></div>
             </div>`
          : `<div class="menu-img-placeholder ${item.kategori}">
               <span class="placeholder-emoji">${item.kategori === 'makanan' ? '🍜' : '🥤'}</span>
             </div>`
        }
        <div class="menu-info">
          <div class="menu-nama">${item.nama}</div>
          <div class="menu-card-footer">
            <div class="menu-harga">${rupiah(item.harga)}</div>
            <button class="menu-tambah" onclick="event.stopPropagation(); addToCart(${item.id})" aria-label="Tambah ${item.nama}">
              <span class="tambah-icon">+</span>
            </button>
          </div>
        </div>
      </div>
    `).join('');
  }

  // Filters
  document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', function() {
      document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      loadMenu(this.dataset.kategori);
    });
  });

  window.addToCart = function(id) {
    const menu = menuData.find(m => m.id === id);
    if (!menu) return;

    if (!cart[id]) {
      cart[id] = { ...menu, qty: 0 };
    }
    cart[id].qty++;
    updateCart();

    // Pulse animation on the cart count
    cartCount.classList.add('pulse');
    setTimeout(() => cartCount.classList.remove('pulse'), 300);

    if (!cartEl.classList.contains('open')) {
      cartEl.classList.add('open');
      if (cartOverlay) cartOverlay.classList.add('show');
    }
  };

  function updateCart() {
    const items = Object.values(cart).filter(i => i.qty > 0);
    const total = items.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    const count = items.reduce((sum, item) => sum + item.qty, 0);

    cartCount.textContent = count;
    cartTotal.textContent = rupiah(total);
    btnPesan.disabled = count === 0 || !namaInput.value.trim();

    if (count === 0) {
      cartItems.innerHTML = '<p class="cart-empty">Belum ada pesanan</p>';
    } else {
      cartItems.innerHTML = items.map(item => `
        <div class="cart-item">
          <div class="cart-item-info">
            <div class="cart-item-nama">${item.nama}</div>
            <div class="cart-item-harga">${rupiah(item.harga)}</div>
          </div>
          <div class="cart-item-qty">
            <button class="qty-btn minus" onclick="changeQty(${item.id}, -1)">−</button>
            <span class="qty-num">${item.qty}</span>
            <button class="qty-btn plus" onclick="changeQty(${item.id}, 1)">+</button>
          </div>
          <div class="cart-item-subtotal">${rupiah(item.harga * item.qty)}</div>
        </div>
      `).join('');
    }
  }

  window.changeQty = function(id, delta) {
    if (cart[id]) {
      cart[id].qty += delta;
      if (cart[id].qty <= 0) {
        delete cart[id];
        if (Object.keys(cart).length === 0) {
          cartEl.classList.remove('open');
          if (cartOverlay) cartOverlay.classList.remove('show');
        }
      }
      updateCart();
    }
  };

  namaInput.addEventListener('input', updateCart);

  // Cart toggle
  const cartHeader = document.querySelector('.cart-header');
  const cartHandle = document.querySelector('.cart-handle');
  [cartHeader, cartHandle].forEach(el => {
    if (el) el.addEventListener('click', function(e) {
      if (Object.keys(cart).length === 0) return;
      const isOpen = cartEl.classList.toggle('open');
      if (cartOverlay) cartOverlay.classList.toggle('show', isOpen);
    });
  });

  if (cartOverlay) {
    cartOverlay.addEventListener('click', function() {
      cartEl.classList.remove('open');
      cartOverlay.classList.remove('show');
    });
  }

  // Submit order
  btnPesan.addEventListener('click', function() {
    const nama = namaInput.value.trim();
    const items = Object.values(cart).filter(i => i.qty > 0);

    if (!nama || items.length === 0) return;

    this.disabled = true;
    this.innerHTML = '<span class="btn-loading">⏳</span> <span>Mengirim...</span>';

    fetch('api/pesan.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nama_pemesan: nama, items: items.map(i => ({ menu_id: i.id, qty: i.qty })) })
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        showToast('✅ Pesanan berhasil dikirim!', false);
        cart = {};
        updateCart();
        namaInput.value = '';
        cartEl.classList.remove('open');
        if (cartOverlay) cartOverlay.classList.remove('show');
      } else {
        showToast('❌ ' + (res.error || 'Gagal memesan'), true);
      }
    })
    .catch(() => showToast('❌ Gagal terhubung ke server', true))
    .finally(() => {
      this.disabled = false;
      this.innerHTML = '<span class="btn-pesan-icon">🚀</span> <span>Pesan Sekarang</span>';
    });
  });

  function showToast(msg, isError) {
    toast.textContent = msg;
    toast.className = 'toast' + (isError ? ' error' : '');
    toast.classList.add('show');
    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(() => toast.classList.remove('show'), 3000);
  }

  loadMenu();
}

// ========== CSRF TOKEN ==========
const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

// ========== DASHBOARD PAGE ==========
if (document.getElementById('orders-table-body')) {
  let refreshInterval;
  const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  const filterTanggal = document.getElementById('filter-tanggal');
  const btnToday = document.getElementById('btn-today');

  function todayStr() {
    const d = new Date();
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }

  function formatDateInfo(dateStr) {
    const parts = dateStr.split('-');
    const d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
    return {
      dayName: dayNames[d.getDay()],
      full: d.getDate() + ' ' + monthNames[d.getMonth()] + ' ' + d.getFullYear()
    };
  }

  function isToday(dateStr) {
    return dateStr === todayStr();
  }

  function loadDashboard() {
    const tanggal = filterTanggal ? filterTanggal.value : todayStr();
    fetch('api/data.php?tanggal=' + tanggal)
      .then(r => r.json())
      .then(data => {
        animateValue('revenue-today', rupiah(data.revenue_today));
        animateValue('total-orders', data.total_orders);
        animateValue('pending-orders', data.pending_orders);
        const badge = document.getElementById('order-count-badge');
        if (badge) badge.textContent = data.total_orders;

        const info = formatDateInfo(data.tanggal);
        const dayNameEl = document.getElementById('day-name');
        const fullDateEl = document.getElementById('full-date');
        if (dayNameEl) dayNameEl.textContent = info.dayName;
        if (fullDateEl) fullDateEl.textContent = info.full;

        const labelRevenue = document.getElementById('stat-label-revenue');
        const labelOrders = document.getElementById('stat-label-orders');
        const labelPending = document.getElementById('stat-label-pending');
        if (labelRevenue) labelRevenue.textContent = 'Pendapatan ' + info.full;
        if (labelOrders) labelOrders.textContent = 'Total Pesanan ' + info.full;
        if (labelPending) labelPending.textContent = 'Belum Bayar ' + info.full;

        const autoLabel = document.querySelector('.auto-refresh-label');
        if (autoLabel) {
          if (isToday(data.tanggal)) {
            autoLabel.style.display = 'flex';
          } else {
            autoLabel.style.display = 'none';
          }
        }

        const tbody = document.getElementById('orders-table-body');

        if (data.pesanan.length === 0) {
          tbody.innerHTML = '<tr><td colspan="6" class="empty-state">' +
            '<div class="empty-icon">📭</div>' +
            '<div>Belum ada pesanan di tanggal ini</div>' +
          '</td></tr>';
          return;
        }

        let html = '';
        data.pesanan.forEach((p, i) => {
          const paid = p.status_bayar == 1;
          const items = p.items ? p.items.split(', ').join('<br>') : '-';
          html += '<tr class="table-row-animate" style="animation-delay:' + (i * 0.05) + 's">' +
            '<td>' + (i + 1) + '</td>' +
            '<td><strong>' + p.nama_pemesan + '</strong></td>' +
            '<td style="font-size:12px;max-width:200px">' + items + '</td>' +
            '<td><span class="price-tag">' + rupiah(p.total_harga) + '</span></td>' +
            '<td>' +
              '<button class="btn-toggle ' + (paid ? 'paid' : 'unpaid') + '" onclick="toggleBayar(' + p.id + ', this)">' +
                (paid ? '✓ Lunas' : '○ Belum') +
              '</button>' +
            '</td>' +
            '<td>' +
              '<button class="btn-action danger" onclick="hapusPesanan(' + p.id + ', this)">🗑 Hapus</button>' +
            '</td>' +
          '</tr>';
        });
        tbody.innerHTML = html;
      });
  }

  function animateValue(id, newValue) {
    const el = document.getElementById(id);
    if (el && el.textContent !== String(newValue)) {
      el.style.transform = 'scale(1.1)';
      el.style.transition = 'transform 0.2s';
      el.textContent = newValue;
      setTimeout(function() { el.style.transform = 'scale(1)'; }, 200);
    }
  }

  if (filterTanggal) {
    filterTanggal.value = todayStr();
    filterTanggal.addEventListener('change', function() {
      if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
      }
      if (isToday(this.value)) {
        refreshInterval = setInterval(loadDashboard, 10000);
      }
      loadDashboard();
    });
  }

  if (btnToday) {
    btnToday.addEventListener('click', function() {
      if (filterTanggal) filterTanggal.value = todayStr();
      if (refreshInterval) clearInterval(refreshInterval);
      refreshInterval = setInterval(loadDashboard, 10000);
      loadDashboard();
    });
  }

  window.toggleBayar = function(id, btn) {
    btn.disabled = true;
    fetch('api/bayar.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
      body: JSON.stringify({ id })
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
      if (res.success) {
        loadDashboard();
      }
    })
    .finally(function() { btn.disabled = false; });
  };

  window.hapusPesanan = function(id, btn) {
    if (!confirm('Hapus pesanan ini?')) return;
    btn.disabled = true;
    fetch('api/hapus.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
      body: JSON.stringify({ id })
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
      if (res.success) {
        loadDashboard();
      }
    })
    .finally(function() { btn.disabled = false; });
  };

  loadDashboard();
  refreshInterval = setInterval(loadDashboard, 10000);
}

// ========== MENU MANAGEMENT ==========
if (document.getElementById('menu-table-body')) {
  function loadMenuTable() {
    fetch('api/menu_list.php?all=1')
      .then(r => r.json())
      .then(data => {
        const tbody = document.getElementById('menu-table-body');
        if (data.length === 0) {
          tbody.innerHTML = `<tr><td colspan="5" class="empty-state">
            <div class="empty-icon">🍽</div>
            <div>Belum ada menu</div>
          </td></tr>`;
          return;
        }
        tbody.innerHTML = data.map((item, i) => `
          <tr class="table-row-animate" style="animation-delay: ${i * 0.03}s">
            <td>
              ${item.foto
                ? `<img src="assets/uploads/menu/${item.foto}" class="menu-thumb" alt="${item.nama}">`
                : `<div class="menu-thumb-placeholder" style="background:${item.kategori === 'makanan' ? 'rgba(255,107,53,0.15)' : 'rgba(100,181,246,0.15)'}">${item.kategori === 'makanan' ? '🍜' : '🥤'}</div>`
              }
            </td>
            <td><strong>${item.nama}</strong></td>
            <td><span class="badge ${item.kategori === 'makanan' ? 'badge-success' : 'badge-danger'}">${item.kategori}</span></td>
            <td><span class="price-tag">${rupiah(item.harga)}</span></td>
            <td>
              <button class="btn-action danger" onclick="hapusMenu(${item.id}, this)">🗑 Hapus</button>
            </td>
          </tr>
        `).join('');
      });
  }

  window.hapusMenu = function(id, btn) {
    if (!confirm('Hapus menu ini?')) return;
    btn.disabled = true;
    fetch('api/hapus_menu.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
      body: JSON.stringify({ id })
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        loadMenuTable();
      } else {
        alert(res.error || 'Gagal menghapus');
      }
    })
    .finally(() => btn.disabled = false);
  };

  loadMenuTable();
}
