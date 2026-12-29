<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Danish Kada</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: '#ff4c3b', secondary: '#1a1a1a' } } } };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .sidebar-link.active { background: #ff4c3b; color: white; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="bg-secondary text-white w-full lg:w-64 lg:min-h-screen lg:fixed">
            <div class="h-20 px-6 flex items-center border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold">
                    Danish<span class="text-primary">Kada</span>
                    <span class="block text-xs font-medium text-slate-400 uppercase tracking-widest">Admin Panel</span>
                </a>
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <span>Users</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 lg:ml-64">
            <header class="h-20 bg-white border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between">
                <h1 class="text-xl font-bold">@yield('title', 'Dashboard')</h1>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-primary">View Website</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-sm font-semibold text-red-600">Logout</button>
                    </form>
                </div>
            </header>

            <div class="p-4 sm:p-8">
                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
