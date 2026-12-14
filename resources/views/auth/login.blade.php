<!doctype html>
<html lang="id" class="layout-wide customizer-hide">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk | KopiKita</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pos.css') }}">
</head>
<body class="pos-login">
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
        <div class="card">
          <div class="card-body">
            <div class="app-brand justify-content-center mb-4">
              <span class="app-brand-logo demo text-primary"><i class="bx bx-coffee fs-2"></i></span>
              <span class="app-brand-text demo text-body fw-bold ms-2 fs-3">KopiKita</span>
            </div>

            <h4 class="mb-2">Selamat Datang di KopiKita</h4>
            <p class="mb-4 text-muted">Silakan masuk menggunakan akun Anda untuk mengelola operasional kafe.</p>

            @if(session('success'))
              <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
              </div>
            @endif
            @if($errors->any())
              <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST">
              @csrf
              <fieldset class="mb-3">
                <legend class="form-label mb-2">Masuk sebagai <span class="text-danger">*</span></legend>
                <div class="pos-role-options" role="radiogroup" aria-label="Pilih peran akun">
                  @foreach([
                    ['admin', 'Admin', 'bx-cog'],
                    ['kasir', 'Kasir', 'bx-receipt'],
                    ['dapur', 'Dapur', 'bx-bowl-hot'],
                  ] as [$role, $label, $icon])
                    <label class="pos-role-choice {{ old('role', 'admin') === $role ? 'is-selected' : '' }}">
                      <input type="radio" name="role" value="{{ $role }}" @checked(old('role', 'admin') === $role) required>
                      <i class="bx {{ $icon }}" aria-hidden="true"></i>
                      <span>{{ $label }}</span>
                    </label>
                  @endforeach
                </div>
              </fieldset>

              <div class="mb-3">
                <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                  value="{{ old('email') }}" placeholder="nama@kopikita.id" autocomplete="username" autofocus required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="mb-3 form-password-toggle">
                <label class="form-label" for="password">Kata Sandi <span class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                  <button class="input-group-text cursor-pointer" id="toggle-password" type="button" aria-label="Tampilkan kata sandi">
                    <i class="bx bx-hide" aria-hidden="true"></i>
                  </button>
                </div>
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
              </div>

              <div class="mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="remember-me" name="remember" value="1" @checked(old('remember'))>
                  <label class="form-check-label" for="remember-me">Ingat Saya di Perangkat Ini</label>
                </div>
              </div>

              <button class="btn btn-primary d-grid w-100" type="submit">
                <i class="bx bx-log-in me-1"></i> Masuk ke Sistem
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
  <script>
    document.querySelectorAll('.pos-role-choice input').forEach((input) => {
      input.addEventListener('change', () => {
        document.querySelectorAll('.pos-role-choice').forEach((choice) => choice.classList.remove('is-selected'));
        input.closest('.pos-role-choice').classList.add('is-selected');
      });
    });
    document.getElementById('toggle-password')?.addEventListener('click', function () {
      const input = document.getElementById('password');
      const icon = this.querySelector('i');
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      icon.classList.toggle('bx-hide', !isHidden);
      icon.classList.toggle('bx-show', isHidden);
      this.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  </script>
</body>
</html>
