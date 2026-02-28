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
                                <h1 class="h2 auth-title mb-2">Create Account</h1>
                                <p class="auth-subtitle mb-4">Join Laracoffee and save your details for faster ordering.</p>

                                @if(session()->has('message'))
                                {!! session("message") !!}
                                @endif

                                <form class="user" method="post" action="/auth/register" autocomplete="off">
                                    @csrf

                                    <input type="text" name="fake_username" autocomplete="username" tabindex="-1" class="d-none" aria-hidden="true">
                                    <input type="password" name="fake_password" autocomplete="current-password" tabindex="-1" class="d-none" aria-hidden="true">

                                    <div class="form-group mb-3">
                                        <label class="auth-label" for="fullname">Full Name</label>
                                        <input type="text" class="form-control @error('fullname') is-invalid @enderror" id="fullname"
                                            name="fullname" placeholder="Enter your full name" value="{{ old('fullname') }}">
                                        @error('fullname')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="auth-label" for="username">Username</label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                                            name="username" placeholder="Choose a username" value="{{ old('username') }}"
                                            autocomplete="off" autocapitalize="off" spellcheck="false"
                                            readonly onfocus="this.removeAttribute('readonly');">
                                        @error('username')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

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

                                    <div class="form-group row mb-3">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label class="auth-label" for="password">Password</label>
                                            <div class="auth-password-wrap">
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                                                    name="password" placeholder="Create a password"
                                                    autocomplete="current-password"
                                                    readonly onfocus="this.removeAttribute('readonly');">
                                                <button class="auth-password-toggle" type="button" id="togglePasswordRegister" aria-label="Show password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('password')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="auth-label" for="password_confirmation">Confirm Password</label>
                                            <div class="auth-password-wrap">
                                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                                    id="password_confirmation" name="password_confirmation" placeholder="Re-enter password"
                                                    autocomplete="current-password"
                                                    readonly onfocus="this.removeAttribute('readonly');">
                                                <button class="auth-password-toggle" type="button" id="togglePasswordConfirmation" aria-label="Show password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('password_confirmation')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="auth-label d-block mb-2">Gender</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="male" value="M" {{ old('gender') == 'M' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="male">Male</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="female" value="F" {{ old('gender') == 'F' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="female">Female</label>
                                        </div>
                                        @error('gender')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="auth-label" for="phone">Phone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                                            placeholder="Enter your phone number" value="{{ old('phone') }}">
                                        @error('phone')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="auth-label" for="address">Address</label>
                                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address"
                                            name="address" placeholder="Enter your address" value="{{ old('address') }}">
                                        @error('address')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-info btn-block auth-login-btn">
                                        Create Account
                                    </button>
                                </form>

                                <div class="text-center mt-4">
                                    <a class="small auth-register-link" href="/auth/login">Already have an account? Sign in now.</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-flex auth-hero-col">
                            <div class="auth-register-hero" role="img" aria-label="Different coffee cup composition"></div>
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
        function bindPasswordToggle(buttonId, inputId) {
            $(buttonId).on('click', function() {
                const passwordInput = $(inputId);
                const icon = $(this).find('i');
                const isPassword = passwordInput.attr('type') === 'password';

                passwordInput.attr('type', isPassword ? 'text' : 'password');
                icon.toggleClass('fa-eye fa-eye-slash');
                $(this).attr('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        }

        bindPasswordToggle('#togglePasswordRegister', '#password');
        bindPasswordToggle('#togglePasswordConfirmation', '#password_confirmation');
    });
</script>
@endpush
