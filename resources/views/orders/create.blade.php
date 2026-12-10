@extends('layouts.app')

@section('title', 'Tambah Order Baru - Toko Material A')
@section('page-header', 'Tambah Order Penjualan')

@section('content')
<div class="page-tools">
  <a href="{{ route('orders.index') }}" class="btn btn-secondary"><svg class="ico back" aria-hidden="true"><use href="#i-arrow"/></svg> Riwayat transaksi</a>
</div>
<div class="pos-container">
  <!-- Left Side: Items Catalog & Search -->
  <div>
    <div class="search">
      <svg class="ico" aria-hidden="true"><use href="#i-search"/></svg>
        <input
          type="search"
          id="itemSearchInput"
          class="form-control"
          placeholder="Cari SKU, nama barang, atau kategori..."
          onkeyup="filterItems()"
          autofocus
          aria-controls="itemsTable"
        >
    </div>

    <p class="pos-count" aria-live="polite">{{ $items->count() }} barang</p>
    <div class="card card-flush">
      <div class="table-responsive">
        <table class="table" id="itemsTable">
          <th scope="col"ead>
            <tr>
              <th scope="col">SKU</th>
              <th scope="col">Nama Barang</th>
              <th scope="col">Kategori</th>
              <th scope="col"  class="view-style-13cbe03b9">Harga Jual</th>
              <th scope="col"  class="view-style-72a68ac34">Stok</th>
              <th scope="col"  class="view-style-72a68ac34">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($items as $item)
            @php
              $currentStock = $item->stock->quantity ?? 0;
              $price = $item->price->selling_price ?? 0;
            @endphp
            <tr data-item-id="{{ $item->id }}" data-sku="{{ $item->sku }}" data-name="{{ $item->name }}" data-price="{{ $price }}" data-stock="{{ $currentStock }}" data-uom="{{ $item->uom->symbol ?? $item->uom->name }}">
              <td class="font-mono">{{ $item->sku }}</td>
              <td  class="view-style-5c05f4afa">{{ $item->name }}</td>
              <td><span class="badge badge-secondary">{{ $item->category ?? 'Umum' }}</span></td>
              <td  class="font-mono view-style-13cbe03b9">Rp {{ number_format($price, 0, ',', '.') }}</td>
              <td  class="font-mono view-style-72a68ac34">
                @if($currentStock <= 0)
                  <span class="badge badge-danger">0 {{ $item->uom->symbol ?? '' }}</span>
                @elseif($currentStock <= 10)
                  <span class="badge badge-warning">{{ number_format($currentStock, 0) }} {{ $item->uom->symbol ?? '' }}</span>
                @else
                  <span class="badge badge-success">{{ number_format($currentStock, 0) }} {{ $item->uom->symbol ?? '' }}</span>
                @endif
              </td>
              <td  class="view-style-72a68ac34">
                <button
                  type="button"
                  class="btn btn-primary btn-sm"
                  onclick="addToCart({{ $item->id }}, '{{ addslashes($item->sku) }}', '{{ addslashes($item->name) }}', {{ $price }}, {{ $currentStock }}, '{{ addslashes($item->uom->symbol ?? $item->uom->name) }}')"
                  {{ $currentStock <= 0 ? 'disabled' : '' }}
                >
                  <svg class="ico" aria-hidden="true"><use href="#i-plus"/></svg> Tambah
                </button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Right Side: Sticky Cart Summary -->
  <div class="pos-cart-sticky">
    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
      @csrf
      <div class="card pos-cart-card">
        <div class="cart-head">
          <h2 class="card-title" id="cartHeading" tabindex="-1">Ringkasan order</h2>
          <span  id="cartItemCount" class="badge badge-secondary">0 item</span>
        </div>

        <!-- Stock Error Alert Banner -->
        <div id="stockErrorAlert" class="alert alert-danger" role="alert" hidden>
           <strong>Stok Tidak Mencukupi!</strong> Ada item dengan jumlah pesanan melebihi stok yang tersedia.
        </div>

        <!-- Cart Items List -->
        <div id="cartEmptyState" class="empty">
          <div class="empty-icon"><svg class="ico" aria-hidden="true"><use href="#i-cart"/></svg></div>
          <strong>Keranjang masih kosong.</strong><p>Pilih barang dari daftar di sebelah kiri.</p>
        </div>

        <div id="cartList">
          <!-- Cart rows populated dynamically -->
        </div>

        <!-- Order Totals Breakdown -->
        <div class="cart-totals"><dl>
          <div><dt>Subtotal</dt><dd class="num" id="cartSubtotalText">Rp 0</dd></div>

          <div><dt>PPN 11%</dt><dd class="num" id="cartTaxText">Rp 0</dd></div>

          <div class="is-total"><dt>Total</dt><dd class="num" id="cartTotalText" aria-live="polite">Rp 0</dd></div>
        </dl></div>

        <!-- Payment Method -->
        <div class="form-group">
          <label for="payment_method_id" class="form-label">Metode Pembayaran</label>
          <select name="payment_method_id" id="payment_method_id" class="form-select" required>
            @foreach($paymentMethods as $pm)
              <option value="{{ $pm->id }}" {{ strtolower($pm->name) === 'cash' ? 'selected' : '' }}>{{ $pm->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Process Transaction Button -->
        <button type="submit" id="btnProcessOrder" class="btn btn-primary btn-block btn-lg" disabled>
           Proses transaksi
        </button>
      </div>
    </form>
  </div>
</div>
  <div class="pos-bar" aria-live="polite">
    <div><span id="posBarCount">0 item</span><strong id="posBarTotal">Rp 0</strong></div>
    <button type="button" class="btn btn-secondary" onclick="document.getElementById('orderForm').scrollIntoView({behavior:'smooth'}); document.getElementById('cartHeading').focus();">Lihat keranjang</button>
  </div>
@endsection

@push('scripts')
<script>
  let cart = {};
  let newCartItemId = null;

  function filterItems() {
    const input = document.getElementById('itemSearchInput');
    const query = input.value.toLowerCase();
    const rows = document.querySelectorAll('#itemsTable tbody tr');
    rows.forEach(row => {
      const sku = row.getAttribute('data-sku').toLowerCase();
      const name = row.getAttribute('data-name').toLowerCase();
      const category = row.cells[2]?.textContent.toLowerCase() || '';
      if (sku.includes(query) || name.includes(query) || category.includes(query)) {
        row.hidden = false;
      } else {
        row.hidden = true;
      }
    });
    const visible = [...rows].filter(row => !row.hidden).length;
    const count = document.querySelector('.pos-count');
    if (count) count.textContent = `${visible} barang`;
  }

  document.getElementById('itemSearchInput').addEventListener('keydown', event => {
    if (event.key === 'Escape') { event.currentTarget.value = ''; filterItems(); }
    if (event.key === 'Enter') {
      const available = [...document.querySelectorAll('#itemsTable tbody tr:not([hidden]) button:not(:disabled)')];
      if (available.length === 1) { event.preventDefault(); available[0].click(); }
    }
  });

  function addToCart(id, sku, name, price, stock, uom) {
    if (cart[id]) {
      if (cart[id].qty + 1 <= stock) {
        cart[id].qty += 1;
      } else {
        cart[id].qty += 1; // allow input to show error validation
      }
    } else {
      cart[id] = { id, sku, name, price, stock, uom, qty: 1 };
      newCartItemId = id;
    }
    renderCart();
    document.getElementById('itemSearchInput').focus();
  }

  function updateQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) {
      delete cart[id];
    }
    renderCart();
  }

  function setQty(id, value) {
    if (!cart[id]) return;
    const qty = parseFloat(value) || 0;
    if (qty <= 0) {
      delete cart[id];
    } else {
      cart[id].qty = qty;
    }
    renderCart();
  }

  function removeFromCart(id) {
    delete cart[id];
    renderCart();
  }

  function renderCart() {
    const cartList = document.getElementById('cartList');
    const cartEmptyState = document.getElementById('cartEmptyState');
    const btnProcessOrder = document.getElementById('btnProcessOrder');
    const stockErrorAlert = document.getElementById('stockErrorAlert');

    cartList.innerHTML = '';
    const keys = Object.keys(cart);

    let subtotal = 0;
    let hasStockError = false;
    let totalItemCount = 0;

    if (keys.length === 0) {
      cartEmptyState.style.display = 'block';
      cartList.style.display = 'none';
      btnProcessOrder.disabled = true;
      stockErrorAlert.style.display = 'none';
      document.getElementById('cartSubtotalText').innerText = 'Rp 0';
      document.getElementById('cartTaxText').innerText = 'Rp 0';
      document.getElementById('cartTotalText').innerText = 'Rp 0';
      document.getElementById('cartItemCount').innerText = '0 item';
      document.getElementById('posBarCount').innerText = '0 item';
      document.getElementById('posBarTotal').innerText = 'Rp 0';
      return;
    }

    cartEmptyState.style.display = 'none';
    cartList.style.display = 'block';

    keys.forEach((id, index) => {
      const item = cart[id];
      const itemSubtotal = item.price * item.qty;
      subtotal += itemSubtotal;
      totalItemCount += item.qty;

      const isOverStock = item.qty > item.stock;
      if (isOverStock) {
        hasStockError = true;
      }

      const itemRow = document.createElement('div');
      itemRow.className = `cart-row${isOverStock ? ' is-over' : ''}${String(id) === String(newCartItemId) ? ' is-new' : ''}`;
      itemRow.addEventListener('animationend', () => itemRow.classList.remove('is-new'), { once: true });

      itemRow.innerHTML = `
        <div  class="view-style-3353b9deb">
          <div>
            <div  class="view-style-b793856fc">${item.name}</div>
            <div class="code cart-meta" >${item.sku} • Rp ${item.price.toLocaleString('id-ID')} / ${item.uom}</div>
          </div>
          <button type="button" onclick="removeFromCart(${item.id})" class="btn-icon" aria-label="Hapus ${item.name}"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        </div>

        <div  class="view-style-c0994323e">
          <div class="qty" role="group" aria-label="Jumlah ${item.name}">
            <button type="button" class="btn-icon" aria-label="Kurangi ${item.name}" onclick="updateQty(${item.id}, -1)"><svg class="ico" aria-hidden="true"><use href="#i-minus"/></svg></button>
            <input
              type="number"
              name="items[${index}][qty]"
              value="${item.qty}"
              min="1"
              max="${item.stock}"
              step="any"
              onchange="setQty(${item.id}, this.value)"
              class="form-control num qty-input" aria-label="Jumlah ${item.name}" ${isOverStock ? 'aria-invalid="true"' : ''}

            >
            <input type="hidden" name="items[${index}][item_id]" value="${item.id}">
            <button type="button" class="btn-icon" aria-label="Tambah ${item.name}" onclick="updateQty(${item.id}, 1)"><svg class="ico" aria-hidden="true"><use href="#i-plus"/></svg></button>
            <span  class="view-style-11d6cd26d">(Stok: ${item.stock})</span>
          </div>

          <div class="num font-weight-bold line-total">
            Rp ${itemSubtotal.toLocaleString('id-ID')}
          </div>
        </div>

        ${isOverStock ? `<div  class="view-style-9f51b9ab7"> Melebihi stok tersedia (${item.stock} ${item.uom})</div>` : ''}
      `;

      cartList.appendChild(itemRow);
    });

    newCartItemId = null;
    const tax = Math.round(subtotal * 0.11);
    const total = subtotal + tax;

    document.getElementById('cartSubtotalText').innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
    document.getElementById('cartTaxText').innerText = `Rp ${tax.toLocaleString('id-ID')}`;
    const totalText = document.getElementById('cartTotalText');
    totalText.innerText = `Rp ${total.toLocaleString('id-ID')}`;
    totalText.classList.remove('wf-swap'); void totalText.offsetWidth; totalText.classList.add('wf-swap');
    document.getElementById('cartItemCount').innerText = `${keys.length} jenis (${totalItemCount} item)`;
    document.getElementById('posBarCount').innerText = `${totalItemCount} item`;
    document.getElementById('posBarTotal').innerText = `Rp ${total.toLocaleString('id-ID')}`;

    if (hasStockError) {
      stockErrorAlert.style.display = 'block';
      btnProcessOrder.disabled = true;
    } else {
      stockErrorAlert.style.display = 'none';
      btnProcessOrder.disabled = false;
    }
  }
</script>
@endpush
