@extends('layouts.app')
@section('title', 'Dashboard - Toko Material A')
@section('page-header', 'Dashboard')
@section('content')
<p class="label"><b>01</b> Hari ini</p>
<div class="grid grid-cols-4 dashboard-stats">
  <article class="card stat"><div class="stat-k">Penjualan hari ini</div><div class="stat-v is-accent num">Rp {{ number_format($totalSalesToday, 0, ',', '.') }}</div></article>
  <article class="card stat"><div class="stat-k">Transaksi hari ini</div><div class="stat-v num">{{ $totalOrdersToday }}<small>Order</small></div></article>
  <article class="card stat"><div class="stat-k">Total item</div><div class="stat-v num">{{ $totalItems }}<small>Item</small></div></article>
  <article class="card stat"><div class="stat-k">Stok menipis</div><div class="stat-v num {{ count($lowStockItems) > 0 ? 'is-warn' : 'is-ok' }}">{{ count($lowStockItems) }}</div></article>
</div>
<p class="label"><b>02</b> Perlu perhatian</p>
<div class="grid grid-cols-2 dashboard-tables">
  <section class="card card-flush">
    <header class="card-header"><h2 class="card-title">Stok di bawah 10</h2><a href="{{ route('items.index') }}" class="more">Kelola stok <svg class="ico" aria-hidden="true"><use href="#i-arrow-ne"/></svg></a></header>
    <div class="table-responsive"><table class="table"><th scope="col"ead><tr><th scope="col">SKU</th><th scope="col">Nama barang</th><th scope="col" class="t-right">Stok</th><th scope="col">Status</th></tr></thead><tbody>
      @forelse($lowStockItems as $stk)<tr><td class="code">{{ $stk->item->sku }}</td><td class="t-strong">{{ $stk->item->name }}</td><td class="t-right num">{{ number_format($stk->quantity, 0) }} {{ $stk->item->uom->symbol ?? $stk->item->uom->name }}</td><td>@if($stk->quantity <= 0)<span class="badge badge-danger">Habis</span>@else<span class="badge badge-warning">Menipis</span>@endif</td></tr>
      @empty<tr><td colspan="4" class="t-empty">Semua stok barang dalam kondisi aman.</td></tr>@endforelse
    </tbody></table></div>
  </section>
  <section class="card card-flush">
    <header class="card-header"><h2 class="card-title">Transaksi terbaru</h2><a href="{{ route('orders.index') }}" class="more">Lihat semua <svg class="ico" aria-hidden="true"><use href="#i-arrow-ne"/></svg></a></header>
    <div class="table-responsive"><table class="table"><th scope="col"ead><tr><th scope="col">No. invoice</th><th scope="col">Kasir</th><th scope="col" class="t-right">Total</th><th scope="col">Waktu</th></tr></thead><tbody>
      @forelse($recentOrders as $ord)<tr><td class="code"><a class="invoice-link" href="{{ route('orders.receipt', $ord->id) }}">{{ $ord->invoice_number }}</a></td><td>{{ $ord->user->name }}</td><td class="t-right num">Rp {{ number_format($ord->total, 0, ',', '.') }}</td><td class="num">{{ $ord->created_at->format('d/m/Y H:i') }}</td></tr>
      @empty<tr><td colspan="4" class="t-empty">Belum ada transaksi hari ini.</td></tr>@endforelse
    </tbody></table></div>
  </section>
</div>
@endsection
