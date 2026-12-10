@extends('layouts.app')

@section('title', 'Atur Privilege - ' . $role->name)
@section('page-header', 'Pengaturan Privilege Role: ' . $role->name)

@section('content')
<div  class="view-style-955ab49b8">
  <form action="{{ route('roles.update', $role->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Role: {{ $role->name }}</div>
          <div  class="view-style-5b155501a">
            Centang fitur yang dapat diakses oleh pengguna dengan role ini.
          </div>
        </div>
        <div  class="view-style-d5f7d6ccc">
          <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
          <button type="submit" class="btn btn-primary"> Simpan Perubahan Privilege</button>
        </div>
      </div>

      <div class="form-group view-style-8d703344e" >
        <label for="name" class="form-label">Nama Role</label>
        <input
          type="text"
          name="name"
          id="name"
          value="{{ old('name', $role->name) }}"
          class="form-control"
          required
        >
      </div>

      <div  class="view-style-54d1242ea">
        <h4  class="view-style-bfd0a5721">Pengaturan Hak Akses (Privileges)</h4>
        <button type="button" class="btn btn-secondary btn-sm" onclick="toggleAllCheckboxes()">Centang Semua / Hapus Semua</button>
      </div>

      <div class="grid grid-cols-2">
        @foreach($allPermissions as $group => $permissions)
        <div  class="view-style-dff2c36ac">
          <div  class="view-style-10dd8ff11">
            Modul: {{ strtoupper($group) }}
          </div>

          @foreach($permissions as $perm)
          @php $hasPerm = $role->hasPermissionTo($perm->name); @endphp
          <div  class="view-style-7f3cbaf64">
            <label  class="view-style-662fee459">
              <input
                type="checkbox"
                name="permissions[]"
                value="{{ $perm->name }}"
                class="perm-checkbox"
                {{ $hasPerm ? 'checked' : '' }}
              >
              <span>{{ $perm->name }}</span>
            </label>
          </div>
          @endforeach
        </div>
        @endforeach
      </div>

      <div  class="view-style-e3dd1f649">
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary"> Simpan Perubahan Privilege</button>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  function toggleAllCheckboxes() {
    const checkboxes = document.querySelectorAll('.perm-checkbox');
    const firstState = checkboxes[0] ? !checkboxes[0].checked : true;
    checkboxes.forEach(cb => cb.checked = firstState);
  }
</script>
@endpush
