<!DOCTYPE html>
<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Login Inventaris ATK</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favikon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />
    
    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    <!-- Config -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
      /* Fallback styling jika CSS external gagal load */
      body {
        font-family: 'Public Sans', sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 0;
      }
      
      .container-xxl {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 15px;
      }
      
      .authentication-wrapper {
        display: flex;
        flex-basis: 100%;
        min-height: 100vh;
        width: 100%;
        align-items: center;
        justify-content: center;
        padding: 20px;
      }
      
      .authentication-inner {
        max-width: 400px;
        width: 100%;
      }
      
      .card {
        background: #fff;
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(161, 172, 184, 0.4);
        margin-bottom: 1.5rem;
        border: 0;
      }
      
      .card-body {
        padding: 2rem;
      }
      
      .app-brand {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
      }
      
      .app-brand-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        color: inherit;
      }
      
      .app-brand-text {
        font-size: 1.5rem;
        font-weight: 600;
      }
      
      h4 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        text-align: center;
      }
      
      p {
        text-align: center;
        margin-bottom: 2rem;
        color: #6c757d;
      }
      
      .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
      }
      
      .form-control {
        display: block;
        width: 100%;
        padding: 0.5rem 0.75rem;
        font-size: 0.9375rem;
        font-weight: 400;
        line-height: 1.53;
        color: #697a8d;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #d9dee3;
        border-radius: 0.375rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
      }
      
      .form-control:focus {
        color: #697a8d;
        background-color: #fff;
        border-color: #696cff;
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(105, 108, 255, 0.25);
      }
      
      .is-invalid {
        border-color: #ff3e1d;
      }
      
      .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875rem;
        color: #ff3e1d;
      }
      
      .mb-2 {
        margin-bottom: 0.5rem !important;
      }
      
      .mb-3 {
        margin-bottom: 1rem !important;
      }
      
      .mb-4 {
        margin-bottom: 1.5rem !important;
      }
      
      .alert {
        position: relative;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: 0.375rem;
      }
      
      .alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
      }
      
      .form-password-toggle {
        position: relative;
      }
      
      .input-group {
        position: relative;
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        width: 100%;
      }
      
      .input-group-merge .form-control {
        border-right: 0;
      }
      
      .input-group-merge .input-group-text {
        border-left: 0;
      }
      
      .input-group-text {
        display: flex;
        align-items: center;
        padding: 0.5rem 0.75rem;
        font-size: 0.9375rem;
        font-weight: 400;
        line-height: 1.53;
        color: #697a8d;
        text-align: center;
        white-space: nowrap;
        background-color: #fff;
        border: 1px solid #d9dee3;
        border-radius: 0.375rem;
        cursor: pointer;
      }
      
      .form-check {
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      
      .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0;
        cursor: pointer;
      }
      
      .form-check-label {
        cursor: pointer;
      }
      
      .btn {
        display: inline-block;
        font-weight: 400;
        line-height: 1.53;
        color: #697a8d;
        text-align: center;
        vertical-align: middle;
        cursor: pointer;
        user-select: none;
        background-color: transparent;
        border: 1px solid transparent;
        padding: 0.5rem 1rem;
        font-size: 0.9375rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease-in-out;
      }
      
      .btn-primary {
        color: #fff;
        background-color: #696cff;
        border-color: #696cff;
      }
      
      .btn-primary:hover {
        color: #fff;
        background-color: #5f61e6;
        border-color: #5f61e6;
      }
      
      .d-grid {
        display: grid !important;
      }
      
      .w-100 {
        width: 100% !important;
      }
      
      .text-center {
        text-align: center !important;
      }
      
      .d-flex {
        display: flex !important;
      }
      
      .justify-content-between {
        justify-content: space-between !important;
      }
      
      .justify-content-center {
        justify-content: center !important;
      }
      
      .cursor-pointer {
        cursor: pointer;
      }
      
      .gap-2 {
        gap: 0.5rem !important;
      }
      
      .container-p-y {
        padding-top: 1.5rem !important;
        padding-bottom: 1.5rem !important;
      }
      
      .authentication-basic {
        background-color: #f5f5f9;
      }
      
      .d-none {
        display: none !important;
      }
    </style>
  </head>

  <body>
    <!-- Content -->
    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Login Card -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="{{ url('/') }}" class="app-brand-link gap-2">
                  <span class="app-brand-logo demo">
                    @if(file_exists(public_path('assets/img/logo/logo1.png')))
                      <img src="{{ asset('assets/img/logo/logo1.png') }}" alt="Logo" width="60" />
                    @else
                      <div style="width: 60px; height: 60px; background: #696cff; color: white; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: bold;">
                        ATK
                      </div>
                    @endif
                  </span>
                  <span class="app-brand-text demo text-body fw-bolder">Login Admin</span>
                </a>
              </div>
              <!-- /Logo -->
              
              <h4 class="mb-2">Website Inventaris ATK</h4>
              <p class="mb-4">Please sign-in!!</p>

              <!-- Session Status -->
              @if (session('status'))
                <div class="alert alert-success mb-4" role="alert">
                  {{ session('status') }}
                </div>
              @endif

              <!-- Validation Errors -->
              @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form id="formAuthentication" class="mb-3" method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email Address -->
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                  />
                  @error('email')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>
                
                <!-- Password -->
                <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                    @if (Route::has('password.request'))
                      <a href="{{ route('password.request') }}" style="text-decoration: none; font-size: 0.875rem;">
                        Forgot Password?
                      </a>
                    @endif
                  </div>
                  <div class="input-group input-group-merge">
                    <input
                      type="password"
                      id="password"
                      class="form-control @error('password') is-invalid @enderror"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password"
                      required
                      autocomplete="current-password"
                    />
                    <span class="input-group-text cursor-pointer" id="togglePassword">
                      <i class="bx bx-hide"></i>
                    </span>
                    @error('password')
                      <div class="invalid-feedback">
                        {{ $message }}
                      </div>
                    @enderror
                  </div>
                </div>
                
                <!-- Remember Me -->
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember_me" name="remember" />
                    <label class="form-check-label" for="remember_me"> Remember Me </label>
                  </div>
                </div>
                
                <div class="mb-3">
                  <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                </div>
              </form>

              @if (Route::has('register'))
                <p class="text-center">
                  <span>New on our platform?</span>
                  <a href="{{ route('register') }}" style="text-decoration: none; margin-left: 0.5rem;">
                    Create an account
                  </a>
                </p>
              @endif
            </div>
          </div>
          <!-- /Login Card -->
        </div>
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Fallback JavaScript jika assets tidak ada -->
    <script>
      // Cek jika jQuery gagal dimuat
      if (typeof jQuery === 'undefined') {
        // Load jQuery dari CDN sebagai fallback
        document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
      }
      
      // Cek jika Bootstrap gagal dimuat
      if (typeof bootstrap === 'undefined') {
        // Load Bootstrap dari CDN sebagai fallback
        document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">');
        document.write('<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"><\/script>');
      }
      
      // Cek jika boxicons gagal dimuat
      if (!document.querySelector('.bx')) {
        document.write('<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">');
      }
    </script>

    <!-- Page JS -->
    <script>
      // Password visibility toggle
      document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        
        if (togglePassword && passwordInput) {
          togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            const icon = this.querySelector('i');
            if (icon) {
              if (type === 'password') {
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
              } else {
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
              }
            }
          });
        }
        
        // Form validation
        const form = document.getElementById('formAuthentication');
        if (form) {
          form.addEventListener('submit', function(e) {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            
            if (email && email.value.trim() === '') {
              e.preventDefault();
              alert('Please enter your email');
              email.focus();
              return false;
            }
            
            if (password && password.value.trim() === '') {
              e.preventDefault();
              alert('Please enter your password');
              password.focus();
              return false;
            }
          });
        }
      });
    </script>
  </body>
</html>