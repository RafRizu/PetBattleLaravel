@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .hover-scale {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }

        .custom-gradient-green {
            background: linear-gradient(to right, #68d391, #4299e1);
        }

        .custom-gradient-yellow {
            background: linear-gradient(to right, #fbbf24, #f97316);
        }

        .custom-gradient-purple {
            background: linear-gradient(to right, #a855f7, #ec4899);
        }

        .custom-gradient-green:hover {
            background: linear-gradient(to right, #48bb78, #3182ce);
        }

        .custom-gradient-yellow:hover {
            background: linear-gradient(to right, #f59e0b, #ea580c);
        }

        .custom-gradient-purple:hover {
            background: linear-gradient(to right, #9333ea, #db2777);
        }
    </style>
@endpush

@section('content')
    <div class="container py-5 px-3 px-sm-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-12" style="max-width: 1280px;">
                <!-- Header -->
                <div class="battle-card p-4 p-md-5 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="pet-icon me-3"></div>
                            <div>
                                <h1 class="h3 fw-bold text-dark">Welcome to Pet Battle Arena, {{ Auth::user()->name }}!</h1>
                                <p class="text-muted mb-0">Ready to battle? Choose your challenge below.</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-secondary px-3 py-2 rounded">Logout</button>
                        </form>
                    </div>
                </div>

                <!-- Game Options -->
                <div class="row g-4">
                    <!-- Quick Match -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="battle-card p-4 text-center hover-scale">
                            <div class="d-flex justify-content-center align-items-center mx-auto mb-3 rounded-circle custom-gradient-green"
                                style="width: 64px; height: 64px;">
                                <svg class="text-white" style="width: 32px; height: 32px;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="h5 fw-bold text-dark mb-2">Quick Match</h3>
                            <p class="text-muted mb-3">Jump into a battle with a random opponent</p>
                            <button class="btn custom-gradient-green text-white fw-bold py-2 px-4 rounded w-100">Find
                                Match</button>
                        </div>
                    </div>

                    <!-- Ranked Match -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="battle-card p-4 text-center hover-scale">
                            <div class="d-flex justify-content-center align-items-center mx-auto mb-3 rounded-circle custom-gradient-yellow"
                                style="width: 64px; height: 64px;">
                                <svg class="text-white" style="width: 32px; height: 32px;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="h5 fw-bold text-dark mb-2">Ranked Match</h3>
                            <p class="text-muted mb-3">Compete for ranking and rewards</p>
                            <button class="btn custom-gradient-yellow text-white fw-bold py-2 px-4 rounded w-100">Start
                                Ranked</button>
                        </div>
                    </div>

                    <!-- Pet Collection -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="battle-card p-4 text-center hover-scale">
                            <div class="d-flex justify-content-center align-items-center mx-auto mb-3 rounded-circle custom-gradient-purple"
                                style="width: 64px; height: 64px;">
                                <svg class="text-white" style="width: 32px; height: 32px;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="h5 fw-bold text-dark mb-2">Pet Collection</h3>
                            <p class="text-muted mb-3">Manage your battle pets and deck</p>
                            <button class="btn custom-gradient-purple text-white fw-bold py-2 px-4 rounded w-100">View
                                Collection</button>
                        </div>
                    </div>
                </div>

                <!-- Stats Section -->
                <div class="battle-card p-4 p-md-5 mt-4">
                    <h2 class="h4 fw-bold text-dark mb-4">Battle Statistics</h2>
                    <div class="row g-3">
                        <div class="col-12 col-md-3 text-center">
                            <div class="fs-1 fw-bold text-success">0</div>
                            <div class="text-muted">Wins</div>
                        </div>
                        <div class="col-12 col-md-3 text-center">
                            <div class="fs-1 fw-bold text-danger">0</div>
                            <div class="text-muted">Losses</div>
                        </div>
                        <div class="col-12 col-md-3 text-center">
                            <div class="fs-1 fw-bold text-primary">0</div>
                            <div class="text-muted">Draws</div>
                        </div>
                        <div class="col-12 col-md-3 text-center">
                            <div class="fs-1 fw-bold text-warning">0</div>
                            <div class="text-muted">Rank</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
