<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Battle - Verify Email</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .battle-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .pet-icon {
            width: 60px;
            height: 60px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23667eea"><path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 1H5C3.89 1 3 1.89 3 3V21C3 22.11 3.89 23 5 23H19C20.11 23 21 22.11 21 21V9M19 9H14V4H19V9Z"/></svg>') no-repeat center;
            background-size: contain;
        }
    </style>
</head>

<body>
    <div class="battle-card p-8 w-full max-w-md text-center">
        <div class="pet-icon mx-auto mb-4"></div>
        <h1 class="text-3xl font-bold text-gray-800">Verify Your Email</h1>
        <p class="text-gray-600 mb-6">
            Before you can enter the Pet Battle arena, you need to verify your email address.
            We've sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
        </p>
        <p class="text-sm text-gray-500 mb-6">
            Didn't receive the email? Check your spam folder or
            <a href="{{ route('verification.send') }}" class="text-indigo-600 hover:text-indigo-500">click here to resend</a>.
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                Logout
            </button>
        </form>
    </div>
</body>

</html>
=======
@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="battle-card p-8 w-full max-w-md text-center">
            <div class="pet-icon mx-auto mb-4"></div>
            <h1 class="text-3xl font-bold text-gray-800">Verify Your Email</h1>
            <p class="text-gray-600 mb-6">
                Before you can enter the Pet Battle arena, you need to verify your email address.
                We've sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
            </p>
            <p class="text-sm text-gray-500 mb-6">
                Didn't receive the email? Check your spam folder or
                <a href="{{ route('verification.send') }}" class="text-indigo-600 hover:text-indigo-500">click here to resend</a>.
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary">
                    Logout
                </button>
            </form>
        </div>
    </div>
@endsection
