@extends('layouts.app')

@section('title', 'Input Stok Masuk - Toko Material A')
@section('page-header', 'Kelola Stok')

@section('content')
<div  class="view-style-a04348ea6">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Tambah Stok Masuk (Stock In)</div>
      <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm"> Batal</a>
    </div>

    <!-- Item Information Summary -->
    <div  class="view-style-30fb545a4">
      <div  class="view-style-0c50af4df">
        <span  class="view-style-f0e9c0247">SKU Barang</span>
        <span class="font-mono font-weight-bold">{{ $item->sku }}</span>
      </div>
      <div  class="view-style-0c50af4df">
        <span  class="view-style-f0e9c0247">Nama Barang</span>
        <span  class="view-style-5c05f4afa">{{ $item->name }}</span>
      </div>
      <div  class="view-style-0c50af4df">
        <span  class="view-style-f0e9c0247">Satuan (UoM)</span>
        <span>{{ $item->uom->name }} ({{ $item->uom->symbol }})</span>
      </div>
      <div  class="view-style-6d94a70f6">
        <span  class="view-style-f0e9c0247">Stok Saat Ini</span>
        <span class="font-mono font-weight-bold view-style-d0269b0fc" >
          {{ number_format($item->stock->quantity ?? 0, 0) }} {{ $item->uom->symbol }}
        </span>
      </div>
    </div>

    <form action="{{ route('stocks.store', $item->id) }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="quantity" class="form-label">Jumlah Stok Masuk (Wajib > 0)</label>
        <input
          type="number"
          name="quantity"
          id="quantity"
          step="any"
          min="0.01"
          class="form-control font-mono"
          placeholder="Contoh: 50"
          required
          autofocus
        >
      </div>

      <div class="form-group">
        <label for="note" class="form-label">Catatan / Referensi Penerimaan (Opsional)</label>
        <textarea
          name="note"
          id="note"
          rows="3"
          class="form-control"
          placeholder="Catatan / Referensi"
        ></textarea>
      </div>

      <div  class="view-style-e3dd1f649">
        <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Stok Masuk</button>
      </div>
    </form>
  </div>
</div>
@endsection
