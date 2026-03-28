@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item">Data Pengguna</li>
        <li class="breadcrumb-item active">Edit Pengguna</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Edit Pengguna: {{ $user->nama_lengkap }}</div>
            </div>
            <div class="card-body">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row gutters">
                        <div class="col-xl-6 col-l-6 col-m-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" name="username" value="{{ old('username', $user->username) }}" required>
                            </div>
                        </div>
                        <div class="col-xl-6 col-l-6 col-m-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="password">Password <small class="text-muted">(Kosongkan jika tidak ingin ganti)</small></label>
                                <input type="password" class="form-control" name="password" placeholder="********">
                            </div>
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select class="form-control" name="role" required>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="verifikator" {{ $user->role == 'verifikator' ? 'selected' : '' }}>Verifikator</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" name="alamat" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                                <button type="submit" class="btn btn-primary">Update Data</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
