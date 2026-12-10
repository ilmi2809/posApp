@extends('layouts.app')

@section('title', 'Transaksi Penjualan - Toko Material A')
@section('page-header', 'Transaksi Penjualan')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Data Transaksi Penjualan</div>
    @can('order.create')
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Tambah Order Baru</a>
    @endcan
  </div>

  <!-- Filter Form -->
  <form action="{{ route('orders.index') }}" method="GET"  class="view-style-b75fad000">
    <div  class="view-style-f007eef0d">
      <div  class="view-style-ee3d55bf9">
        <label for="search" class="form-label">Cari Invoice / Kasir</label>
        <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="No Invoice / Nama Kasir...">
      </div>
      <div  class="view-style-850668138">
        <label for="date" class="form-label">Tanggal Transaksi</label>
        <input type="date" name="date" id="date" value="{{ request('date') }}" class="form-control">
      </div>
      <button type="submit" class="btn btn-secondary">Filter</button>
      @if(request()->hasAny(['search', 'date']))
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">No. Invoice</th>
          <th scope="col">Tanggal & Waktu</th>
          <th scope="col">Kasir</th>
          <th scope="col">Metode Bayar</th>
          <th scope="col"  class="view-style-13cbe03b9">Subtotal</th>
          <th scope="col"  class="view-style-13cbe03b9">Pajak (11%)</th>
          <th scope="col"  class="view-style-13cbe03b9">Total</th>
          <th scope="col"  class="view-style-72a68ac34">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $ord)
        <tr>
          <td class="font-mono font-weight-bold view-style-d0269b0fc" >
            {{ $ord->invoice_number }}
          </td>
          <td class="font-mono view-style-eefff2f8d" >
            {{ $ord->transaction_date->format('d/m/Y H:i') }}
          </td>
          <td  class="view-style-af5bb0afd">{{ $ord->user->name }}</td>
          <td><span class="badge badge-secondary">{{ $ord->paymentMethod->name }}</span></td>
          <td  class="font-mono view-style-13cbe03b9">Rp {{ number_format($ord->subtotal, 0, ',', '.') }}</td>
          <td  class="font-mono view-style-13cbe03b9">Rp {{ number_format($ord->tax, 0, ',', '.') }}</td>
          <td  class="font-mono font-weight-bold view-style-13cbe03b9">Rp {{ number_format($ord->total, 0, ',', '.') }}</td>
          <td  class="view-style-72a68ac34">
            <a href="{{ route('orders.receipt', $ord->id) }}" class="btn btn-secondary btn-sm"> Struk</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8"  class="view-style-53dcf8967">
            Belum ada transaksi ditemukan.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div  class="view-style-d265a6b9b">
    {{ $orders->links() }}
  </div>
</div>
@endsection
