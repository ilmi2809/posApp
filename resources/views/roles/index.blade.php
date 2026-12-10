@extends('layouts.app')

@section('title', 'Kelola Role & Privilege - Toko Material A')
@section('page-header', 'Kelola Role & Privilege')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Daftar Role & Privilege</div>
    <button onclick="openModal('createRoleModal')" class="btn btn-primary">
      + Tambah Role
    </button>
  </div>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">Nama Role</th>
          <th scope="col">Jumlah Privilege</th>
          <th scope="col">Daftar Hak Akses</th>
          <th scope="col"  class="view-style-72a68ac34">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($roles as $role)
        <tr>
          <td  class="view-style-3e0ebc63f">
            @if($role->name === 'Superadmin')
              <span class="badge badge-danger">Superadmin</span>
            @elseif($role->name === 'Admin Stock')
              <span class="badge badge-warning">Admin Stock</span>
            @else
              <span class="badge badge-success">Kasir</span>
            @endif
          </td>
          <td class="font-mono">{{ $role->permissions->count() }} Hak Akses</td>
          <td>
            <div  class="view-style-59d3bc80e">
              @foreach($role->permissions->take(8) as $perm)
                <span class="badge badge-secondary view-style-cdc34a99c" >{{ $perm->name }}</span>
              @endforeach
              @if($role->permissions->count() > 8)
                <span class="badge badge-secondary view-style-cdc34a99c" >+{{ $role->permissions->count() - 8 }} lainnya</span>
              @endif
            </div>
          </td>
          <td  class="view-style-2ad17b1c9">
            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary btn-sm">Atur Privilege</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Create Role -->
<div id="createRoleModal"  class="modal view-style-e281769eb">
  <div  role="dialog" aria-modal="true" aria-labelledby="dialogTitle" class="modal-panel view-style-82c5c2a4b">
    <div  class="view-style-fcce5372e">
      <h3 id="dialogTitle"  class="view-style-199aecf0a">Tambah Role Baru</h3>
      <button aria-label="Tutup" onclick="closeModal('createRoleModal')"  class="view-style-33fccb0cc"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
    </div>

    <form action="{{ route('roles.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Role</label>
        <input type="text" name="name" class="form-control" placeholder="Contoh: Supervisor" required>
      </div>

      <div  class="view-style-b92b7d9f5">
        <button aria-label="Tutup" type="button" onclick="closeModal('createRoleModal')" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        <button type="submit" class="btn btn-primary">Simpan Role</button>
      </div>
    </form>
  </div>
</div>
@endsection
