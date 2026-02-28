@extends('/layouts/auth')

@push('css-dependencies')
<link href="/css/auth.css" rel="stylesheet" />
<link href="/css/auth_login.css" rel="stylesheet" />
@endpush

@section('content')
<main class="auth-login-page">
    <div class="container py-4 py-md-5">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12">
                <div class="auth-login-split card border-0 shadow-lg overflow-hidden">
                    <div class="row no-gutters">
                        <div class="col-12 col-lg-6">
                            <div class="auth-login-panel p-4 p-md-5">
                                <h1 class="h2 auth-title mb-2">Welcome Back</h1>
                                <p class="auth-subtitle mb-4">"Great coffee is a hug in a mug. Sign in and start your day with Laracoffee."</p>

                                @if(session()->has('message'))
                                {!! session("message") !!}
                                @endif

                                <form class="user" method="post" action="/auth/login" autocomplete="off">
                                    @csrf

                                    <input type="text" name="fake_username" autocomplete="username" tabindex="-1" class="d-none" aria-hidden="true">
                                    <input type="password" name="fake_password" autocomplete="current-password" tabindex="-1" class="d-none" aria-hidden="true">

                                    <div class="form-group mb-3">
                                        <label class="auth-label" for="email">Email Address</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                            placeholder="Enter your email address" value="{{ old('email') }}"
                                            autocomplete="username" autocapitalize="off" spellcheck="false"
                                            readonly onfocus="this.removeAttribute('readonly');">
                                        @error('email')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="auth-label" for="password">Password</label>
                                        <div class="auth-password-wrap">
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                                                name="password" placeholder="Enter your password"
                                                autocomplete="current-password"
                                                readonly onfocus="this.removeAttribute('readonly');">
                                            <button class="auth-password-toggle" type="button" id="togglePassword" aria-label="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-info btn-block auth-login-btn">
                                        Log In
                                    </button>
                                </form>

                                <div class="text-center mt-4">
                                    <a class="small auth-register-link" href="/auth/register">Don&apos;t have an account? Create one now.</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-flex auth-hero-col">
                            <div class="auth-login-hero" role="img" aria-label="Cup of coffee on a table"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts-dependencies')
<script>
    $(function() {
        $('#togglePassword').on('click', function() {
            const passwordInput = $('#password');
            const icon = $(this).find('i');
            const isPassword = passwordInput.attr('type') === 'password';

            passwordInput.attr('type', isPassword ? 'text' : 'password');
            icon.toggleClass('fa-eye fa-eye-slash');
            $(this).attr('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });
</script>
@endpush
