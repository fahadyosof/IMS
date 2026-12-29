
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">

        <div class="mb-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-teal-600 text-2xl font-bold text-white">
                I
            </div>

            <h1 class="mt-4 text-2xl font-bold text-gray-900">IMS</h1>
            <p class="mt-2 text-sm text-gray-500">Inventory Management System</p>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">Welcome Back</h2>
            <p class="mt-1 text-sm text-gray-500">Sign in to access your account.</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="Enter your email"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    placeholder="Enter your password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div class="mb-5 flex items-center gap-2">
                <input type="checkbox" name="remember" value="1" id="remember"
                       class="rounded border-gray-300 text-teal-600">
                <label for="remember" class="text-sm text-gray-600">
                    Remember me
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-teal-600 py-3 text-sm font-semibold text-white hover:bg-teal-700"
            >
                Sign In
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}"
               class="font-semibold text-teal-600 hover:text-teal-700">
                Register
            </a>
        </p>

        <p class="mt-8 text-center text-xs text-gray-400">
            © 2026 IMS. All rights reserved.
        </p>

    </div>

</body>
</html>
