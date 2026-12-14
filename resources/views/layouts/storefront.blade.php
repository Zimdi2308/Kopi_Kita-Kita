<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Menu Pelanggan') | KopiKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}"><link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}"><link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}"><link rel="stylesheet" href="{{ asset('assets/css/pos.css') }}">
  @stack('head')
</head>
<body class="pos-store">
  @if(session('success') || session('error') || $errors->any())
    <div class="container-xxl pt-3">
      @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
      @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
      @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    </div>
  @endif
  @yield('content')
  @stack('page-js')
</body>
</html>
