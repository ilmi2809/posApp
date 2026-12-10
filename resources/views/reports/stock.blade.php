@extends('layouts.app')

@section('title', 'Laporan Stok Barang - Toko Material A')
@section('page-header', 'Laporan Stok Barang')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Laporan Stok Barang Hari Ini ({{ $date->format('d/m/Y') }})</div>
    <button onclick="window.print()" class="btn btn-secondary btn-sm no-print">Cetak Laporan</button>
  </div>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">SKU</th>
          <th scope="col">Stock</th>
          <th scope="col">UoM</th>
          <th scope="col"  class="view-style-13cbe03b9">Qty</th>
        </tr>
      </thead>
      <tbody>
        @forelse($stocks as $stk)
        <tr>
          <td class="font-mono font-weight-bold">{{ $stk->item->sku }}</td>
          <td  class="view-style-5c05f4afa">{{ $stk->item->name }}</td>
          <td>{{ $stk->item->uom->name }}</td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9">
            {{ number_format($stk->quantity, 0) }}
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4"  class="view-style-53dcf8967">
            Belum ada data stok barang.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div  class="no-print view-style-d265a6b9b">
    {{ $stocks->links() }}
  </div>
</div>
@endsection
