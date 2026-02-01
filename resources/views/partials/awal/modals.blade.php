    <!-- ================= LOGIN MODAL ================= -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; background: none; overflow: hidden;">
                            @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                                <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                            @else
                                <i class="fas fa-cloud"></i>
                            @endif
                        </div>
                        <h4>Selamat Datang Kembali</h4>
                        <p class="text-muted">Silakan masuk untuk melanjutkan</p>
                    </div>

                    <!-- Email atau Username -->
                    <div class="mb-3">
                        <label class="form-label">Email atau Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text"
                                   name="login"
                                   class="form-control @error('login') is-invalid @enderror"
                                   placeholder="Masukkan email atau username"
                                   value="{{ old('login') }}"
                                   required
                                   autofocus>
                        </div>
                        @error('login')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password"
                                   required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Ingat saya</label>
                        </div>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-primary text-decoration-none">Lupa password?</a>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn-primary-custom w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk Sekarang
                    </button>
                    <p class="text-center mt-3 mb-0">
                        Belum punya akun?
                        <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Daftar disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- ================= REGISTER MODAL ================= -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>Daftar Akun Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; background: none; overflow: hidden;">
                            @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                                <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                            @else
                                <i class="fas fa-user-plus"></i>
                            @endif
                        </div>
                        <h4>Bergabung Bersama Kami</h4>
                        <p class="text-muted">Isi data berikut untuk mendaftar</p>
                    </div>

                    <div class="row">
                        <!-- Nama Lengkap -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Nama lengkap"
                                       value="{{ old('name') }}"
                                       required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-at"></i></span>
                                <input type="text"
                                       name="username"
                                       class="form-control @error('username') is-invalid @enderror"
                                       placeholder="username"
                                       value="{{ old('username') }}"
                                       required>
                            </div>
                            @error('username')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com"
                                       value="{{ old('email') }}"
                                       required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min. 8 karakter"
                                       required>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Ulangi password"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="form-check mb-4">
                        <input class="form-check-input @error('terms') is-invalid @enderror"
                               type="checkbox"
                               name="terms"
                               id="termsCheck"
                               required>
                        <label class="form-check-label" for="termsCheck" style="margin-top: 5px;">
                            Saya menyetujui <a href="#" class="text-primary">syarat dan ketentuan</a>
                        </label>
                        @error('terms')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn-primary-custom w-100">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Daftar Sekarang
                    </button>
                    <p class="text-center mt-3 mb-0">
                        Sudah punya akun?
                        <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Masuk disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
