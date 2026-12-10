@extends('layouts.app')

@section('title', 'Laporan Penjualan - Toko Material A')
@section('page-header', 'Laporan Penjualan')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Filter Rentang Tanggal Penjualan</div>
    <button onclick="window.print()" class="btn btn-secondary btn-sm no-print">Cetak Laporan</button>
  </div>

  <form action="{{ route('reports.sales') }}" method="GET" class="no-print view-style-8d703344e" >
    <div  class="view-style-1751da34f">
      <div>
        <label for="start_date" class="form-label">Tanggal Awal</label>
        <input type="date" name="start_date" id="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="form-control">
      </div>
      <div>
        <label for="end_date" class="form-label">Tanggal Akhir</label>
        <input type="date" name="end_date" id="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Filter Laporan</button>
      @if(request()->hasAny(['start_date', 'end_date']))
        <a href="{{ route('reports.sales') }}" class="btn btn-secondary">Reset Filter</a>
      @endif
    </div>
  </form>

  <div  class="view-style-1151acec6">
    Periode Laporan: <strong>{{ $startDate->format('d-m-Y') }}</strong> s/d <strong>{{ $endDate->format('d-m-Y') }}</strong>
  </div>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">Tgl Penjualan</th>
          <th scope="col">SKU</th>
          <th scope="col">Item</th>
          <th scope="col"  class="view-style-13cbe03b9">Qty</th>
          <th scope="col">UoM</th>
          <th scope="col"  class="view-style-13cbe03b9">Harga Sebelum Pajak</th>
          <th scope="col"  class="view-style-13cbe03b9">Harga Setelah Pajak</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orderDetails as $detail)
        @php
          $hargaSebelumPajak = $detail->subtotal;
          $hargaSetelahPajak = round($detail->subtotal * 1.11);
        @endphp
        <tr>
          <td class="font-mono view-style-eefff2f8d" >{{ $detail->order->transaction_date->format('d-m-Y') }}</td>
          <td class="font-mono font-weight-bold">{{ $detail->item->sku }}</td>
          <td  class="view-style-5c05f4afa">{{ $detail->item->name }}</td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9">{{ number_format($detail->qty, 0) }}</td>
          <td>{{ $detail->item->uom->name }}</td>
          <td  class="font-mono view-style-13cbe03b9">Rp {{ number_format($hargaSebelumPajak, 0, ',', '.') }}</td>
          <td  class="font-mono font-weight-bold view-style-e73d2f160">
            Rp {{ number_format($hargaSetelahPajak, 0, ',', '.') }}
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7"  class="view-style-53dcf8967">
            Tidak ada data transaksi penjualan pada rentang tanggal ini.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div  class="no-print view-style-d265a6b9b">
    {{ $orderDetails->links() }}
  </div>
</div>
@endsection
