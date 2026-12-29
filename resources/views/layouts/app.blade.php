
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IMS Dashboard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-950 text-white flex flex-col">

            <div class="px-6 py-7 border-b border-slate-800">
                <h1 class="text-2xl font-bold tracking-wide">
                    IMS<span class="text-teal-400">.</span>
                </h1>
                <p class="text-xs text-slate-400 mt-1">
                    Inventory Management
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Main Menu
                </p>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Dashboard
                </a>

                <p class="px-3 pt-6 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Management
                </p>

                <a href="{{ route('products.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Products
                </a>

                <a href="{{ route('categories.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Categories
                </a>

                <a href="{{ route('suppliers.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Suppliers
                </a>

                <a href="{{ route('customers.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Customers
                </a>

                <a href="{{ route('purchases.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Purchases
                </a>

                <a href="{{ route('sales.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Sales
                </a>

                <p class="px-3 pt-6 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Analytics
                </p>

                <a href="{{ route('reports.index') }}"
                   class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                    Reports
                </a>

            </nav>

            <div class="p-5 border-t border-slate-800">
                <p class="text-sm font-medium">IMS System</p>
                <p class="text-xs text-slate-500 mt-1">Management Portal</p>
            </div>

        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0">

            <!-- Top Navbar -->
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">

                <div>
                    <h2 class="font-semibold text-lg">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-xs text-slate-400">Welcome to your workspace</p>
                </div>

             
<div class="flex items-center gap-4">

    <div class="text-right">
        <p class="text-sm font-semibold">
            {{ Auth::user()->name }}
        </p>

        <p class="text-xs text-slate-400 capitalize">
            {{ Auth::user()->role }}
        </p>
    </div>

    <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            type="submit"
            class="rounded-lg bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100">
            Logout
        </button>
    </form>

</div>


            </header>

            <!-- Page Content -->
            <main class="p-8">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
