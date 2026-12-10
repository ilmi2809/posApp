@extends('layouts.app')

@section('title', 'Kelola Metode Pembayaran - Toko Material A')
@section('page-header', 'Kelola Metode Pembayaran')

@section('content')
<div class="grid grid-cols-3">
  <!-- List -->
  <div  class="view-style-1f61f2986">
    <div class="card">
      <div class="card-title view-style-045aac899" >Daftar Metode Pembayaran</div>
      <div class="table-responsive">
        <table class="table">
          <th scope="col"ead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Nama Metode Pembayaran</th>
              <th scope="col">Jumlah Transaksi</th>
              <th scope="col"  class="view-style-72a68ac34">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($methods as $pm)
            <tr>
              <td class="font-mono">{{ $pm->id }}</td>
              <td  class="view-style-5c05f4afa">
                <span class="badge badge-secondary view-style-eefff2f8d" >{{ $pm->name }}</span>
              </td>
              <td class="font-mono">{{ $pm->orders_count }} Transaksi</td>
              <td  class="view-style-72a68ac34">
                <button onclick="editPm({{ json_encode($pm) }})" class="btn btn-secondary btn-sm">Edit</button>
                @if($pm->orders_count == 0)
                <form action="{{ route('payment-methods.destroy', $pm->id) }}" method="POST"  onsubmit="return confirm('Hapus metode ini?')" class="view-style-9548f4c53">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Form Create / Edit -->
  <div>
    <div class="card">
      <div class="card-title view-style-045aac899" id="pmFormTitle" >Tambah Metode Pembayaran</div>
      <form id="pmForm" action="{{ route('payment-methods.store') }}" method="POST">
        @csrf
        <div id="pmMethodContainer"></div>

        <div class="form-group">
          <label class="form-label">Nama Metode Pembayaran</label>
          <input type="text" name="name" id="pm_name" class="form-control" placeholder="Contoh: QRIS / Transfer BCA" required>
        </div>

        <div  class="view-style-c2a68eb78">
          <button type="button" onclick="resetPmForm()" id="pmBtnReset" class="btn btn-secondary view-style-f2892a2e8" >Batal</button>
          <button type="submit" class="btn btn-primary btn-block">Simpan Metode</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function editPm(pm) {
    document.getElementById('pmFormTitle').innerText = 'Edit Metode Pembayaran';
    document.getElementById('pmForm').action = "/payment-methods/" + pm.id;
    document.getElementById('pmMethodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('pm_name').value = pm.name;
    document.getElementById('pmBtnReset').style.display = 'inline-block';
  }

  function resetPmForm() {
    document.getElementById('pmFormTitle').innerText = 'Tambah Metode Pembayaran';
    document.getElementById('pmForm').action = "{{ route('payment-methods.store') }}";
    document.getElementById('pmMethodContainer').innerHTML = '';
    document.getElementById('pm_name').value = '';
    document.getElementById('pmBtnReset').style.display = 'none';
  }
</script>
@endpush
