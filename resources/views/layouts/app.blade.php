<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Inventaris Gudang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex min-h-screen">
        @auth
            @php
                $icons = [
                    'dashboard'           => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
                    'barang.index'        => 'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9',
                    'kategori.index'      => 'M3 6h7l2 2h9v11H3z',
                    'supplier.index'      => 'M2 6h12v10H2zM14 10h4l4 4v2h-8M6 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM18 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3z',
                    'barang-masuk.index'  => 'M12 3v12M7 10l5 5 5-5M4 20h16',
                    'barang-keluar.index' => 'M12 15V3M7 8l5-5 5 5M4 20h16',
                ];
                $menu = ['dashboard' => 'Dashboard', 'barang.index' => 'Data Barang'];
                if (auth()->user()->isAdmin()) {
                    $menu += ['kategori.index' => 'Kategori', 'supplier.index' => 'Supplier'];
                }
                $menu += ['barang-masuk.index' => 'Barang Masuk', 'barang-keluar.index' => 'Barang Keluar'];
            @endphp
            <aside id="sidebar" class="shrink-0 border-r border-slate-200 bg-white p-3">
                <div class="sidebar-head flex items-center gap-2">
                    <button type="button" aria-label="Buka atau tutup menu"
                            onclick="const c = document.getElementById('sidebar').classList.toggle('collapsed'); try { localStorage.setItem('sidebar', c ? '1' : '') } catch (e) {}">&#9776;</button>

                    <details class="relative">
                        <summary aria-label="Menu akun" class="flex cursor-pointer list-none items-center gap-2">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-600 font-bold text-white">
                                {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="label font-medium">{{ Str::ucfirst(auth()->user()->role) }}</span>
                        </summary>
                        <div class="absolute left-0 z-10 mt-2 w-48 rounded-lg border border-slate-200 bg-white p-3 shadow-lg">
                            <p class="mb-0 font-semibold">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-slate-500">Role: {{ Str::ucfirst(auth()->user()->role) }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full">Logout</button>
                            </form>
                        </div>
                    </details>
                </div>

                <div class="menu mt-4 w-48">
                    @foreach ($menu as $route => $label)
                        <a href="{{ route($route) }}" title="{{ $label }}"
                           class="menu-item {{ request()->routeIs(Str::before($route, '.') . '*') ? 'menu-active' : '' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$route] }}"/></svg>
                            <span class="label">{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </aside>
            <script>
                try { if (localStorage.getItem('sidebar')) document.getElementById('sidebar').classList.add('collapsed') } catch (e) {}
            </script>
        @endauth

        <main class="min-w-0 flex-1 overflow-x-auto p-6 @guest mx-auto mt-16 !max-w-sm @endguest">
            @yield('content')
        </main>
    </div>
</body>
</html>
