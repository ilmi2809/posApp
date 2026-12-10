@extends('layouts.app')

@section('title', 'Kelola Barang & Stok - Toko Material A')
@section('page-header', 'Kelola Barang & Stok')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Daftar Barang & Stok</div>
    @can('item.create')
    <button onclick="openModal('createItemModal')" class="btn btn-primary">
      + Tambah Item Baru
    </button>
    @endcan
  </div>

  <form action="{{ route('items.index') }}" method="GET"  class="view-style-b75fad000">
    <div  class="view-style-f007eef0d">
      <div  class="view-style-ee3d55bf9">
        <label for="search" class="form-label">Cari SKU / Nama Barang / Kategori</label>
        <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Cari SKU, Nama Barang, Kategori...">
      </div>
      <div  class="view-style-ec060bac5">
        <label for="status" class="form-label">Status Stok</label>
        <select name="status" id="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="empty" {{ request('status') === 'empty' ? 'selected' : '' }}>Stok Habis (0)</option>
          <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Stok Menipis (1-10)</option>
        </select>
      </div>
      <button type="submit" class="btn btn-secondary">Filter</button>
      @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">SKU</th>
          <th scope="col">Nama Item</th>
          <th scope="col">Kategori</th>
          <th scope="col">Satuan (UoM)</th>
          <th scope="col"  class="view-style-13cbe03b9">Harga Jual</th>
          <th scope="col"  class="view-style-13cbe03b9">Stok saat Ini</th>
          <th scope="col">Status Stok</th>
          <th scope="col"  class="view-style-72a68ac34">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        @php
          $qty = $item->stock->quantity ?? 0;
        @endphp
        <tr>
          <td class="font-mono font-weight-bold">{{ $item->sku }}</td>
          <td  class="view-style-5c05f4afa">{{ $item->name }}</td>
          <td><span class="badge badge-secondary">{{ $item->category ?? '-' }}</span></td>
          <td>{{ $item->uom->name }} ({{ $item->uom->symbol }})</td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9">
            Rp {{ number_format($item->price->selling_price ?? 0, 0, ',', '.') }}
          </td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9">
            {{ number_format($qty, 0) }}
          </td>
          <td>
            @if($qty <= 0)
              <span class="badge badge-danger">Stok Habis</span>
            @elseif($qty <= 10)
              <span class="badge badge-warning">Stok Menipis</span>
            @else
              <span class="badge badge-success">Stok Normal</span>
            @endif
          </td>
          <td  class="view-style-72a68ac34">
            <div  class="view-style-fc8edf751">
              @can('stock.add')
              <a href="{{ route('stocks.add', $item->id) }}" class="btn btn-primary btn-sm" title="Input Stok Masuk">
                + Stok
              </a>
              @endcan
              @if(auth()->user()->can('item.update') || auth()->user()->can('item.edit'))
              <button
                onclick="openEditModal({{ json_encode($item) }}, {{ $item->price->selling_price ?? 0 }})"
                class="btn btn-secondary btn-sm"
              >
                Edit
              </button>
              @endif
              @can('item.delete')
              <form action="{{ route('items.destroy', $item->id) }}" method="POST"  onsubmit="return confirm('Yakin ingin menghapus item ini?')" class="view-style-9548f4c53">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
              @endcan
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8"  class="view-style-53dcf8967">
            Belum ada item barang.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div  class="view-style-d265a6b9b">
    {{ $items->links() }}
  </div>
</div>

<!-- Modal Create Item -->
<div id="createItemModal"  class="modal view-style-e281769eb">
  <div  role="dialog" aria-modal="true" aria-labelledby="dialogTitle" class="modal-panel view-style-8e8b6e6bf">
    <div  class="view-style-fcce5372e">
      <h3 id="dialogTitle"  class="view-style-199aecf0a">Tambah Item Barang Baru</h3>
      <button aria-label="Tutup" onclick="closeModal('createItemModal')"  class="view-style-33fccb0cc"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
    </div>

    <form action="{{ route('items.store') }}" method="POST">
      @csrf

      <div class="form-group">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="name" class="form-control" placeholder="Contoh: Semen Holcim 50kg" required>
      </div>

      <div class="grid grid-cols-2">
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <input type="text" name="category" class="form-control" placeholder="Contoh: Semen">
        </div>

        <div class="form-group">
          <label class="form-label">Satuan (UoM)</label>
          <select name="uom_id" class="form-select" required>
            @foreach($uoms as $u)
              <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="grid grid-cols-2">
        <div class="form-group">
          <label class="form-label">Harga Jual (Rp)</label>
          <input type="number" name="selling_price" step="any" min="0" class="form-control font-mono" placeholder="75000" required>
        </div>

        <div class="form-group">
          <label class="form-label">Stok Awal</label>
          <input type="number" name="initial_stock" step="any" min="0" value="0" class="form-control font-mono" placeholder="0">
        </div>
      </div>

      <div  class="view-style-b92b7d9f5">
        <button aria-label="Tutup" type="button" onclick="closeModal('createItemModal')" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        <button type="submit" class="btn btn-primary">Simpan Item</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Item -->
<div id="editItemModal"  class="modal view-style-e281769eb">
  <div  role="dialog" aria-modal="true" aria-labelledby="dialogTitle" class="modal-panel view-style-8e8b6e6bf">
    <div  class="view-style-fcce5372e">
      <h3 id="dialogTitle"  class="view-style-199aecf0a">Edit Item Barang</h3>
      <button aria-label="Tutup" onclick="closeModal('editItemModal')"  class="view-style-33fccb0cc"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
    </div>

    <form id="editItemForm" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label class="form-label">SKU Barang</label>
        <input type="text" id="edit_sku" class="form-control font-mono view-style-b90426bf4" readonly
          >
        <small  class="view-style-5dd478094">SKU tidak dapat diubah setelah dibuat.</small>
      </div>

      <div class="form-group">
        <label class="form-label">Nama Barang</label>
        <input type="text" id="edit_name" name="name" class="form-control" required>
      </div>

      <div class="grid grid-cols-2">
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <input type="text" id="edit_category" name="category" class="form-control">
        </div>

        <div class="form-group">
          <label class="form-label">Satuan (UoM)</label>
          <select id="edit_uom_id" name="uom_id" class="form-select" required>
            @foreach($uoms as $u)
              <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Harga Jual (Rp)</label>
        <input type="number" id="edit_selling_price" name="selling_price" step="any" min="0" class="form-control font-mono" required @cannot('price.update') readonly @endcannot>
      </div>

      <div  class="view-style-b92b7d9f5">
        <button aria-label="Tutup" type="button" onclick="closeModal('editItemModal')" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        <button type="submit" class="btn btn-primary">Update Item</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openEditModal(item, price) {
    document.getElementById('editItemForm').action = "/items/" + item.id;
    document.getElementById('edit_sku').value = item.sku;
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_category').value = item.category || '';
    document.getElementById('edit_uom_id').value = item.uom_id;
    document.getElementById('edit_selling_price').value = price;
    openModal('editItemModal');
  }
</script>
@endpush
