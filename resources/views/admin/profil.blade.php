@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-5">
                <h4 class="mb-4 fw-bold text-primary">Edit Profil Admin</h4>
                
                <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            @if($user->foto_profil)
                                <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil" class="rounded-circle object-fit-cover shadow" style="width: 150px; height: 150px;">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 150px; height: 150px;">
                                    <i class="bi bi-person-fill text-secondary display-1"></i>
                                </div>
                            @endif
                            <label for="foto_profil" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 cursor-pointer shadow-sm" style="cursor: pointer;" title="Ganti Foto">
                                <i class="bi bi-camera-fill"></i>
                                <input type="file" id="foto_profil" name="foto_profil" class="d-none" accept="image/*" onchange="this.form.submit()">
                            </label>
                        </div>
                        <p class="text-muted mt-2 small">Klik ikon kamera untuk mengganti foto</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-3 py-2" value="{{ $user->name }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control rounded-3 py-2" value="{{ $user->username }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control rounded-3 py-2" value="{{ $user->email }}" required>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3 fw-bold text-dark">Ganti Password <span class="text-muted fw-normal fs-6">(Opsional)</span></h5>

                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control rounded-3 py-2">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="new_password" class="form-control rounded-3 py-2">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" class="form-control rounded-3 py-2">
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary-custom px-5 py-2 rounded-pill fw-bold shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
