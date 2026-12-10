@extends('layouts.app')

@section('title', 'Kelola Satuan (Uom) - Toko Material A')
@section('page-header', 'Kelola Satuan (Uom)')

@section('content')
<div class="grid grid-cols-3">
  <!-- List -->
  <div  class="view-style-1f61f2986">
    <div class="card">
      <div class="card-title view-style-045aac899" >Daftar Satuan (UoM)</div>
      <div class="table-responsive">
        <table class="table">
          <th scope="col"ead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Nama Satuan</th>
              <th scope="col">Simbol</th>
              <th scope="col">Penggunaan (Item)</th>
              <th scope="col"  class="view-style-72a68ac34">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($uoms as $u)
            <tr>
              <td class="font-mono">{{ $u->id }}</td>
              <td  class="view-style-5c05f4afa">{{ $u->name }}</td>
              <td class="font-mono"><span class="badge badge-secondary">{{ $u->symbol ?? '-' }}</span></td>
              <td class="font-mono">{{ $u->items_count }} Item</td>
              <td  class="view-style-72a68ac34">
                <button onclick="editUom({{ json_encode($u) }})" class="btn btn-secondary btn-sm">Edit</button>
                @if($u->items_count == 0)
                <form action="{{ route('uoms.destroy', $u->id) }}" method="POST"  onsubmit="return confirm('Hapus UoM ini?')" class="view-style-9548f4c53">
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
      <div class="card-title view-style-045aac899" id="formTitle" >Tambah Satuan Baru</div>
      <form id="uomForm" action="{{ route('uoms.store') }}" method="POST">
        @csrf
        <div id="methodContainer"></div>

        <div class="form-group">
          <label class="form-label">Nama Satuan</label>
          <input type="text" name="name" id="uom_name" class="form-control" placeholder="Contoh: Kilogram" required>
        </div>

        <div class="form-group">
          <label class="form-label">Simbol / Singkatan</label>
          <input type="text" name="symbol" id="uom_symbol" class="form-control font-mono" placeholder="Contoh: kg">
        </div>

        <div  class="view-style-c2a68eb78">
          <button type="button" onclick="resetForm()" id="btnReset" class="btn btn-secondary view-style-f2892a2e8" >Batal</button>
          <button type="submit" class="btn btn-primary btn-block">Simpan UoM</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function editUom(uom) {
    document.getElementById('formTitle').innerText = 'Edit Satuan (UoM)';
    document.getElementById('uomForm').action = "/uoms/" + uom.id;
    document.getElementById('methodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('uom_name').value = uom.name;
    document.getElementById('uom_symbol').value = uom.symbol || '';
    document.getElementById('btnReset').style.display = 'inline-block';
  }

  function resetForm() {
    document.getElementById('formTitle').innerText = 'Tambah Satuan Baru';
    document.getElementById('uomForm').action = "{{ route('uoms.store') }}";
    document.getElementById('methodContainer').innerHTML = '';
    document.getElementById('uom_name').value = '';
    document.getElementById('uom_symbol').value = '';
    document.getElementById('btnReset').style.display = 'none';
  }
</script>
@endpush
