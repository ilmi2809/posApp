@extends('layouts.app')

@section('title', 'Struk Transaksi - ' . $order->invoice_number)
@section('page-header', 'Struk Transaksi Selesai')

@section('content')
<div class="page-tools no-print" >
  <a href="{{ route('orders.index') }}" class="btn btn-secondary"> Kembali ke Riwayat</a>
  <div  class="view-style-d5f7d6ccc">
    <button onclick="window.print()" class="btn btn-primary"><svg class="ico" aria-hidden="true"><use href="#i-print"/></svg> Cetak struk</button>
    <a href="{{ route('orders.create') }}" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-cart"/></svg> Order baru</a>
  </div>
</div>

<div class="receipt" >
  <div  class="view-style-2d1729705">
    <div  class="view-style-337446b0f">TOKO MATERIAL A</div>
    <div  class="view-style-5b155501a">Jl. Raya Bahan Bangunan No. 88, Jakarta</div>
    <div  class="view-style-5e6969ea6">Telp: (021) 555-0199</div>
  </div>

  <div  class="view-style-0ce0581d2">
    <div  class="view-style-581a0c990">
      <span  class="view-style-f0e9c0247">No. Invoice</span>
      <span class="font-mono view-style-de1b56672" >{{ $order->invoice_number }}</span>
    </div>
    <div  class="view-style-581a0c990">
      <span  class="view-style-f0e9c0247">Tanggal & Waktu</span>
      <span class="font-mono">{{ $order->transaction_date->format('d/m/Y H:i') }}</span>
    </div>
    <div  class="view-style-581a0c990">
      <span  class="view-style-f0e9c0247">Kasir</span>
      <span>{{ $order->user->name }}</span>
    </div>
    <div  class="view-style-6d94a70f6">
      <span  class="view-style-f0e9c0247">Metode Bayar</span>
      <span class="badge badge-secondary">{{ $order->paymentMethod->name }}</span>
    </div>
  </div>

  <!-- Items Table -->
  <table  class="view-style-35fd48316">
    <th scope="col"ead>
      <tr  class="view-style-74908f453">
        <th scope="col"  class="view-style-a2525a266">Item</th>
        <th scope="col"  class="view-style-ded64351e">Qty</th>
        <th scope="col"  class="view-style-06a34ce17">Harga</th>
        <th scope="col"  class="view-style-06a34ce17">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->orderDetails as $detail)
      <tr  class="view-style-9b58cf264">
        <td  class="view-style-c40ce09c5">
          {{ $detail->item->name }}
          <div class="font-mono view-style-9ef9b37ea" >{{ $detail->item->sku }}</div>
        </td>
        <td  class="font-mono view-style-152784f61">
          {{ number_format($detail->qty, 0) }} {{ $detail->item->uom->symbol ?? '' }}
        </td>
        <td  class="font-mono view-style-d7f5c4236">
          {{ number_format($detail->price, 0, ',', '.') }}
        </td>
        <td  class="font-mono font-weight-bold view-style-d7f5c4236">
          {{ number_format($detail->subtotal, 0, ',', '.') }}
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- Financial Summary -->
  <div  class="view-style-5d6f219c7">
    <div  class="view-style-0c50af4df">
      <span  class="view-style-f0e9c0247">Subtotal</span>
      <span class="font-mono">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
    </div>
    <div  class="view-style-e112bb69e">
      <span  class="view-style-f0e9c0247">Pajak PPn (11%)</span>
      <span class="font-mono">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
    </div>
    <div  class="view-style-f5a7ec6ec">
      <span>TOTAL BAYAR</span>
      <span class="font-mono view-style-d0269b0fc" >Rp {{ number_format($order->total, 0, ',', '.') }}</span>
    </div>
  </div>

  <div  class="view-style-acaa74a27">
    Terima kasih telah berbelanja di Toko Material A!<br>
    Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
  </div>
</div>
@endsection
