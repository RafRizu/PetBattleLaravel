@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card shadow-lg border-0 rounded-4"
            style="max-width: 500px; width: 100%; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="pet-icon mx-auto mb-4"></div>
                    <h1 class="display-5 fw-bold text-dark mb-3">Join Pet Battle</h1>
                    <p class="lead text-muted">Create your trainer account!</p>
                    <hr class="w-25 mx-auto"
                        style="height: 3px; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); border: none;">
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">Trainer Name</label>
                        <div class="input-group">
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                autofocus class="form-control form-control-lg border-2 rounded-pill"
                                placeholder="Ash Ketchum" style="background: rgba(255, 255, 255, 0.8);">
                            <span class="input-group-text bg-transparent border-0">
                                <svg class="text-muted" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </span>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                class="form-control form-control-lg border-2 rounded-pill" placeholder="trainer@example.com"
                                style="background: rgba(255, 255, 255, 0.8);">
                            <span class="input-group-text bg-transparent border-0">
                                <svg class="text-muted" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                    </path>
                                </svg>
                            </span>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input id="password" type="password" name="password" required
                                class="form-control form-control-lg border-2 rounded-pill" placeholder="••••••••"
                                style="background: rgba(255, 255, 255, 0.8);">
                            <span class="input-group-text bg-transparent border-0">
                                <svg class="text-muted" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </span>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                        <div class="input-group">
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="form-control form-control-lg border-2 rounded-pill" placeholder="••••••••"
                                style="background: rgba(255, 255, 255, 0.8);">
                            <span class="input-group-text bg-transparent border-0">
                                <svg class="text-muted" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                        </div>
                        @error('password_confirmation')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold mb-4"
                        style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; padding: 12px;">
                        <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                        Join the Battle
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold ms-1">Enter the Arena</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
