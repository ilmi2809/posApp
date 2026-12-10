@extends('layouts.app')

@section('title', 'Riwayat Mutasi Stok - Toko Material A')
@section('page-header', 'Riwayat Mutasi Stok')

@section('content')
<div class="card">

  <form action="{{ route('stocks.movements') }}" method="GET"  class="view-style-b75fad000">
    <div  class="view-style-f007eef0d">
      <div  class="view-style-ee3d55bf9">
        <label for="search" class="form-label">Cari SKU / Nama Barang</label>
        <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Search item...">
      </div>
      <div  class="view-style-850668138">
        <label for="type" class="form-label">Jenis Mutasi</label>
        <select name="type" id="type" class="form-select">
          <option value="">Semua Mutasi</option>
          <option value="IN" {{ request('type') === 'IN' ? 'selected' : '' }}>Stok Masuk (IN)</option>
          <option value="OUT" {{ request('type') === 'OUT' ? 'selected' : '' }}>Stok Keluar (OUT)</option>
        </select>
      </div>
      <button type="submit" class="btn btn-secondary">Filter</button>
      @if(request()->hasAny(['search', 'type']))
        <a href="{{ route('stocks.movements') }}" class="btn btn-secondary">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">Tanggal & Waktu</th>
          <th scope="col">SKU</th>
          <th scope="col">Nama Barang</th>
          <th scope="col">Jenis Mutasi</th>
          <th scope="col"  class="view-style-13cbe03b9">Jumlah</th>
          <th scope="col"  class="view-style-13cbe03b9">Stok Awal</th>
          <th scope="col"  class="view-style-13cbe03b9">Stok Akhir</th>
          <th scope="col">User / Operator</th>
          <th scope="col">Catatan / Ref</th>
        </tr>
      </thead>
      <tbody>
        @forelse($movements as $mvt)
        <tr>
          <td class="font-mono view-style-ad2a2ac29" >{{ $mvt->created_at->format('d/m/Y H:i:s') }}</td>
          <td class="font-mono font-weight-bold">{{ $mvt->item->sku }}</td>
          <td  class="view-style-af5bb0afd">{{ $mvt->item->name }}</td>
          <td>
            @if($mvt->type === 'IN')
              <span class="badge badge-success">Masuk</span>
            @else
              <span class="badge badge-danger">Keluar</span>
            @endif
          </td>
          <td class="t-right num font-weight-bold">
            {{ number_format($mvt->quantity, 0) }} {{ $mvt->item->uom->symbol ?? '' }}
          </td>
          <td  class="font-mono view-style-13cbe03b9">{{ number_format($mvt->stock_before, 0) }}</td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9">{{ number_format($mvt->stock_after, 0) }}</td>
          <td>{{ $mvt->user->name }}</td>
          <td  class="view-style-801bd41bb">
            {{ $mvt->note ?? '-' }}
            @if($mvt->order)
              (<a href="{{ route('orders.receipt', $mvt->order->id) }}"  class="view-style-d0269b0fc">{{ $mvt->order->invoice_number }}</a>)
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9"  class="view-style-53dcf8967">
            Belum ada riwayat mutasi stok.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div  class="view-style-d265a6b9b">
    {{ $movements->links() }}
  </div>
</div>
@endsection
