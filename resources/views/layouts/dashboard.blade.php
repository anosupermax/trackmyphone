<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Track My Phone</title>
    <meta name="theme-color" content="#071B33">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mist-50">
    <a href="#main-content" class="sr-only z-[60] rounded-lg bg-white px-4 py-2 text-sm font-bold text-navy-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

    <div class="min-h-screen lg:flex">
        <div class="fixed inset-0 z-30 hidden bg-navy-950/60 backdrop-blur-sm lg:hidden" data-drawer-backdrop="user-sidebar"></div>

        <aside id="user-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col overflow-y-auto bg-navy-900 bg-grid-light text-white shadow-2xl transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:self-start lg:shadow-none">
            <div class="flex items-center justify-between gap-3 px-5 pb-5 pt-6">
                @include('partials.brand', ['size' => 'h-9 w-9'])
                <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/10 hover:text-white lg:hidden" data-drawer-close="user-sidebar" aria-label="Close menu">
                    @include('partials.icon', ['name' => 'x-mark', 'class' => 'h-5 w-5'])
                </button>
            </div>

            @auth
                <div class="mx-5 flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 text-sm font-extrabold text-white shadow-lg shadow-brand-500/25">{{ auth()->user()->initials }}</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-white">{{ auth()->user()->full_name }}</span>
                        <span class="block truncate text-xs text-slate-400">{{ auth()->user()->email }}</span>
                    </span>
                </div>
            @endauth

            <nav class="mt-6 flex-1 space-y-1.5 px-4" aria-label="Dashboard navigation">
                <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Workspace</p>

                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'home', 'class' => 'h-5 w-5 shrink-0'])
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('reports.create') }}" class="sidebar-link {{ request()->routeIs('reports.create') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'phone', 'class' => 'h-5 w-5 shrink-0'])
                    <span>TRACK MY PHONE</span>
                </a>
                <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.index', 'reports.show') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'queue-list', 'class' => 'h-5 w-5 shrink-0'])
                    <span>MY REPORTS</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'sidebar-link-active' : '' }}">
                    @include('partials.icon', ['name' => 'user', 'class' => 'h-5 w-5 shrink-0'])
                    <span>PROFILE</span>
                </a>
            </nav>

            <div class="p-4 pt-5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link w-full border border-white/10 bg-white/5 text-white hover:border-rose-400/30 hover:bg-rose-500/15">
                        @include('partials.icon', ['name' => 'logout', 'class' => 'h-5 w-5 shrink-0'])
                        <span>LOGOUT</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 border-b border-mist-100 bg-white/85 backdrop-blur-xl">
                <div class="flex items-center gap-3 px-4 py-4 sm:px-6 lg:px-8">
                    <button type="button" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-mist-200 bg-white text-navy-900 shadow-sm transition hover:bg-mist-50 lg:hidden" data-drawer-toggle="user-sidebar" aria-controls="user-sidebar" aria-expanded="false" aria-label="Open menu">
                        @include('partials.icon', ['name' => 'bars-3', 'class' => 'h-5 w-5'])
                    </button>

                    <div class="min-w-0 flex-1">
                        <h1 class="truncate text-lg font-extrabold tracking-tight text-navy-900 sm:text-xl">@yield('header', 'Dashboard')</h1>
                        @hasSection('subheader')
                            <p class="mt-0.5 hidden truncate text-xs text-slate-500 sm:block">@yield('subheader')</p>
                        @endif
                    </div>

                    @auth
                        <div class="hidden items-center gap-3 rounded-2xl border border-mist-100 bg-white py-1.5 pl-1.5 pr-4 shadow-sm sm:flex">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-navy-900 text-xs font-extrabold text-white">{{ auth()->user()->initials }}</span>
                            <span class="leading-tight">
                                <span class="block max-w-[160px] truncate text-xs font-bold text-navy-900">{{ auth()->user()->full_name }}</span>
                                <span class="block text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Report owner</span>
                            </span>
                        </div>
                    @endauth
                </div>
            </header>

            <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="border-t border-mist-100 bg-white/60 px-4 py-4 text-center text-[11px] text-slate-500 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} TRACK MY PHONE &mdash; instant phone-tracking demo platform. Sample locations are not real device locations.
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
