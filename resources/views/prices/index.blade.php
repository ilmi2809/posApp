@extends('layouts.app')

@section('title', 'Master Harga Jual - Toko Material A')
@section('page-header', 'Master Data — Master Harga Jual Item')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Pengaturan Harga Jual Barang</div>
  </div>

  <form action="{{ route('prices.index') }}" method="GET"  class="view-style-b75fad000">
    <div  class="view-style-d6316a7e0">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari SKU atau Nama Item...">
      <button type="submit" class="btn btn-secondary">Cari</button>
      @if(request('search'))
        <a href="{{ route('prices.index') }}" class="btn btn-secondary">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">SKU</th>
          <th scope="col">Nama Item</th>
          <th scope="col">Satuan</th>
          <th scope="col"  class="view-style-13cbe03b9">Harga Jual Aktif</th>
          <th scope="col">Terakhir Diperbarui</th>
          <th scope="col"  class="view-style-72a68ac34">Aksi Edit Harga</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
        @php $price = $item->price->selling_price ?? 0; @endphp
        <tr>
          <td class="font-mono font-weight-bold">{{ $item->sku }}</td>
          <td  class="view-style-5c05f4afa">{{ $item->name }}</td>
          <td>{{ $item->uom->name }} ({{ $item->uom->symbol }})</td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9 view-style-d0269b0fc" >
            Rp {{ number_format($price, 0, ',', '.') }}
          </td>
          <td  class="view-style-801bd41bb">
            {{ $item->price ? $item->price->updated_at->format('d/m/Y H:i') : '-' }}
          </td>
          <td  class="view-style-72a68ac34">
            <button onclick="openPriceModal({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $price }})" class="btn btn-primary btn-sm">
               Update Harga
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div  class="view-style-d265a6b9b">
    {{ $items->links() }}
  </div>
</div>

<!-- Modal Update Harga -->
<div id="updatePriceModal"  class="modal view-style-e281769eb">
  <div  role="dialog" aria-modal="true" aria-labelledby="dialogTitle" class="modal-panel view-style-53bbdf597">
    <div  class="view-style-fcce5372e">
      <h3 id="dialogTitle"  class="view-style-199aecf0a">Update Harga Jual</h3>
      <button aria-label="Tutup" onclick="closeModal('updatePriceModal')"  class="view-style-33fccb0cc"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
    </div>

    <form id="updatePriceForm" method="POST">
      @csrf
      @method('PUT')

      <div  class="view-style-045aac899">
        <span  class="view-style-5e6969ea6">Nama Barang:</span>
        <div id="price_item_name"  class="view-style-61a3fbc8b"></div>
      </div>

      <div class="form-group">
        <label class="form-label">Harga Jual Baru (Rp)</label>
        <input type="number" id="price_selling_price" name="selling_price" step="any" min="0" class="form-control font-mono" required autofocus>
      </div>

      <div  class="view-style-b92b7d9f5">
        <button aria-label="Tutup" type="button" onclick="closeModal('updatePriceModal')" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        <button type="submit" class="btn btn-primary">Simpan Harga</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openPriceModal(itemId, itemName, currentPrice) {
    document.getElementById('updatePriceForm').action = "/prices/" + itemId;
    document.getElementById('price_item_name').innerText = itemName;
    document.getElementById('price_selling_price').value = currentPrice;
    openModal('updatePriceModal');
  }
</script>
@endpush
