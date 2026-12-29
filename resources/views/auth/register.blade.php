
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-gray-100 px-4 py-8">

    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">

        <div class="mb-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-teal-600 text-2xl font-bold text-white">
                I
            </div>

            <h1 class="mt-4 text-2xl font-bold text-gray-900">IMS</h1>
            <p class="mt-2 text-sm text-gray-500">Inventory Management System</p>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">Create Account</h2>
            <p class="mt-1 text-sm text-gray-500">
                Register to access IMS.
            </p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Enter your name"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div class="mb-4">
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

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    placeholder="Minimum 8 characters"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                >
                <p class="mt-1 text-xs text-gray-400">
                    Password must contain at least 8 characters.
                </p>
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    placeholder="Confirm your password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-teal-600 py-3 text-sm font-semibold text-white hover:bg-teal-700"
            >
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}"
               class="font-semibold text-teal-600 hover:text-teal-700">
                Sign In
            </a>
        </p>

        <p class="mt-8 text-center text-xs text-gray-400">
            © 2026 IMS. All rights reserved.
        </p>

    </div>

</body>
</html>
