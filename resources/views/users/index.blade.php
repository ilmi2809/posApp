@extends('layouts.app')

@section('title', 'Kelola User - Toko Material A')
@section('page-header', 'Kelola User')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Daftar User</div>
    <button onclick="openModal('createUserModal')" class="btn btn-primary">
      + Tambah User
    </button>
  </div>

  <div class="table-responsive">
    <table class="table">
      <th scope="col"ead>
        <tr>
          <th scope="col">Nama Lengkap</th>
          <th scope="col">Username</th>
          <th scope="col">Email</th>
          <th scope="col">Role / Jabatan</th>
          <th scope="col">Tanggal Dibuat</th>
          <th scope="col"  class="view-style-72a68ac34">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $usr)
        <tr>
          <td  class="view-style-5c05f4afa">{{ $usr->name }}</td>
          <td class="font-mono">{{ $usr->username }}</td>
          <td>{{ $usr->email ?? '-' }}</td>
          <td>
            @php $roleName = $usr->getRoleNames()->first() ?? 'Tidak ada'; @endphp
            @if($roleName === 'Superadmin')
              <span class="badge badge-danger">Superadmin</span>
            @elseif($roleName === 'Admin Stock')
              <span class="badge badge-warning">Admin Stock</span>
            @else
              <span class="badge badge-success">Kasir</span>
            @endif
          </td>
          <td  class="view-style-801bd41bb">{{ $usr->created_at->format('d/m/Y') }}</td>
          <td  class="view-style-72a68ac34">
            <button
              onclick="openEditUserModal({{ json_encode($usr) }}, '{{ $roleName }}')"
              class="btn btn-secondary btn-sm"
            >
              Edit
            </button>
            @if($usr->id !== auth()->id())
            <form action="{{ route('users.destroy', $usr->id) }}" method="POST"  onsubmit="return confirm('Yakin hapus user ini?')" class="view-style-9548f4c53">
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

<!-- Modal Create User -->
<div id="createUserModal"  class="modal view-style-e281769eb">
  <div  role="dialog" aria-modal="true" aria-labelledby="dialogTitle" class="modal-panel view-style-b250e6452">
    <div  class="view-style-fcce5372e">
      <h3 id="dialogTitle"  class="view-style-199aecf0a">Tambah User Baru</h3>
      <button aria-label="Tutup" onclick="closeModal('createUserModal')"  class="view-style-33fccb0cc"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
    </div>

    <form action="{{ route('users.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
      </div>

      <div class="form-group">
        <label class="form-label">Username (Untuk Login)</label>
        <input type="text" name="username" class="form-control font-mono" placeholder="budi_kasir" required>
      </div>

      <div class="form-group">
        <label class="form-label">Email (Opsional)</label>
        <input type="email" name="email" class="form-control" placeholder="budi@material.com">
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>

      <div class="form-group">
        <label class="form-label">Role Akses</label>
        <select name="role" class="form-select" required>
          @foreach($roles as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
          @endforeach
        </select>
      </div>

      <div  class="view-style-b92b7d9f5">
        <button aria-label="Tutup" type="button" onclick="closeModal('createUserModal')" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        <button type="submit" class="btn btn-primary">Simpan User</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div id="editUserModal"  class="modal view-style-e281769eb">
  <div  role="dialog" aria-modal="true" aria-labelledby="dialogTitle" class="modal-panel view-style-b250e6452">
    <div  class="view-style-fcce5372e">
      <h3 id="dialogTitle"  class="view-style-199aecf0a">Edit User</h3>
      <button aria-label="Tutup" onclick="closeModal('editUserModal')"  class="view-style-33fccb0cc"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
    </div>

    <form id="editUserForm" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" id="edit_user_name" name="name" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" id="edit_user_username" name="username" class="form-control font-mono" required>
      </div>

      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" id="edit_user_email" name="email" class="form-control">
      </div>

      <div class="form-group">
        <label class="form-label">Password Baru (Kosongkan jika tidak diganti)</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••">
      </div>

      <div class="form-group">
        <label class="form-label">Role Akses</label>
        <select id="edit_user_role" name="role" class="form-select" required>
          @foreach($roles as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
          @endforeach
        </select>
      </div>

      <div  class="view-style-b92b7d9f5">
        <button aria-label="Tutup" type="button" onclick="closeModal('editUserModal')" class="btn btn-secondary"><svg class="ico" aria-hidden="true"><use href="#i-x"/></svg></button>
        <button type="submit" class="btn btn-primary">Update User</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openEditUserModal(user, currentRole) {
    document.getElementById('editUserForm').action = "/users/" + user.id;
    document.getElementById('edit_user_name').value = user.name;
    document.getElementById('edit_user_username').value = user.username;
    document.getElementById('edit_user_email').value = user.email || '';
    document.getElementById('edit_user_role').value = currentRole;
    openModal('editUserModal');
  }
</script>
@endpush
