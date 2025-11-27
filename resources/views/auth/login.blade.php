<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PropertyCRM') }} — Admin Login</title>

    <!-- Favicon-->
    <link rel="icon" href="{{ asset('assets/favicon.ico') }}" type="image/x-icon">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/authentication.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/color_skins.css') }}">

    <style>
        /* Small helpers for Laravel validation output inside the theme */
        .invalid-feedback{display:block;font-size:.85rem}
        .has-error .form-control{border-color:#dc3545}
        .status-badge{background:#e6fffa;color:#065f46;border-radius:6px;padding:.5rem .75rem;display:inline-block}
    </style>
</head>

<body class="theme-purple authentication sidebar-collapse">
<div class="page-header">
    <div class="page-header-image" style="background-image:url({{ asset('assets/images/login.jpg') }})"></div>
    <div class="container">
        <div class="col-md-12 content-center">
            <div class="card-plain">
                <form class="form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="header text-center">
                        <div class="logo-container mb-2">
                            <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo">
                        </div>
                        <h5>Admin Log in</h5>

                        {{-- Session Status (e.g., password reset link sent) --}}
                        @if (session('status'))
                            <div class="mt-2">
                                <span class="status-badge">{{ session('status') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="content">
                        {{-- Email --}}
                        <div class="input-group input-lg @error('email') has-error @enderror">
                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Email address"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                autofocus
                            >
                            <span class="input-group-addon">
                                <i class="zmdi zmdi-account-circle"></i>
                            </span>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- Password --}}
                        <div class="input-group input-lg mt-3 @error('password') has-error @enderror">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Password"
                                required
                                autocomplete="current-password"
                            >
                            <span class="input-group-addon">
                                <i class="zmdi zmdi-lock"></i>
                            </span>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- Remember Me --}}
                        <div class="form-check mt-3 text-start">
                            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                            <label class="form-check-label" for="remember_me">Remember me</label>
                        </div>
                    </div>

                    <div class="footer text-center">
                        <button type="submit" class="btn l-cyan btn-round btn-lg btn-block waves-effect waves-light">
                            SIGN IN
                        </button>

                        @if (Route::has('password.request'))
                            <h6 class="m-t-20">
                                <a href="{{ route('password.request') }}" class="link">Forgot Password?</a>
                            </h6>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <nav>
                <ul>
                    <li><a href="" target="_blank">Contact Us</a></li>
                    <li><a href="" target="_blank">About Us</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </nav>
            <div class="copyright">
                &copy; <script>document.write(new Date().getFullYear())</script>,
                <span>developed and design by <a href="" target="_blank">2025</a></span>
            </div>
        </div>
    </footer>
</div>

<!-- Scripts -->
<script src="{{ asset('assets/bundles/libscripts.bundle.js') }}"></script>
<script src="{{ asset('assets/bundles/vendorscripts.bundle.js') }}"></script>

<script>
    document.querySelector(".navbar-toggler")?.addEventListener('click', function() {
        document.documentElement.classList.toggle("nav-open");
    });

    document.querySelectorAll('.form-control').forEach(function(el){
        el.addEventListener('focus', function(){ el.closest('.input-group')?.classList.add('input-group-focus'); });
        el.addEventListener('blur', function(){ el.closest('.input-group')?.classList.remove('input-group-focus'); });
    });
</script>
</body>
</html>
