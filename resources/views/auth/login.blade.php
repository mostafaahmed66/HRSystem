@extends('job_board.layout')

@section('title', 'Sign In — Applicant Portal')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 text-center pt-5 pb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-lock fs-3"></i>
                    </div>
                    <h3 class="fw-bold">Welcome Back</h3>
                    <p class="text-muted mb-0">Sign in to your applicant account</p>
                </div>
                
                <div class="card-body p-4 p-md-5 pt-0">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label small fw-semibold text-muted text-uppercase">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" class="form-control bg-light border-start-0 py-2 @error('email') is-invalid @enderror" 
                                    id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold text-muted text-uppercase mb-0">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
                                @endif
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control bg-light border-start-0 py-2 @error('password') is-invalid @enderror" 
                                    id="password" name="password" required placeholder="••••••••">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted small" for="remember">
                                    Keep me signed in
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-apply w-100 py-3 mb-4">
                            Sign In <i class="bi bi-box-arrow-in-right ms-2"></i>
                        </button>

                        <div class="text-center text-muted small">
                            Don't have an account? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Create one</a>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer border-0 bg-light text-center py-3">
                    <a href="{{ route('admin.login') }}" class="text-muted small text-decoration-none">
                        <i class="bi bi-shield-lock me-1"></i> HR / Admin Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
