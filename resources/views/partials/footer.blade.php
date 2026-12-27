<footer class="bg-navy-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                @include('partials.brand')
                <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-400">
                    Track My Phone is a phone recovery reporting platform for reporting stolen or missing phones and viewing a sample recovery journey on a map. It is built to showcase a modern reporting workflow, not to locate real devices.
                </p>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-slate-500">Platform</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">About</a></li>
                    <li><a href="{{ route('start-tracking') }}" class="transition hover:text-white">Start Tracking</a></li>
                    <li><a href="{{ route('track') }}" class="transition hover:text-white">Track Your Report</a></li>
                    <li><a href="{{ route('faq') }}" class="transition hover:text-white">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-slate-500">Account</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-white">My Dashboard</a></li>
                        <li><a href="{{ route('reports.create') }}" class="transition hover:text-white">Report a Phone</a></li>
                        <li><a href="{{ route('reports.index') }}" class="transition hover:text-white">My Reports</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="transition hover:text-white">Profile</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="transition hover:text-white">Log in</a></li>
                        <li><a href="{{ route('register') }}" class="transition hover:text-white">Create account</a></li>
                        <li><a href="{{ route('password.request') }}" class="transition hover:text-white">Forgot password</a></li>
                    @endauth
                    <li><a href="{{ route('admin.login') }}" class="transition hover:text-white">Admin console</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-slate-500">Coverage</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-300">@include('partials.icon', ['name' => 'globe', 'class' => 'h-4 w-4'])</span>
                        <span><span class="font-bold text-white">36 states + FCT</span><br><span class="text-xs text-slate-400">Nationwide coverage</span></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-300">@include('partials.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])</span>
                        <span><span class="font-bold text-white">{{ (int) config('tracking.update_interval_minutes', 30) }}-minute updates</span><br><span class="text-xs text-slate-400">Server-side update engine</span></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-300">@include('partials.icon', ['name' => 'database', 'class' => 'h-4 w-4'])</span>
                        <span><span class="font-bold text-white">Saved history</span><br><span class="text-xs text-slate-400">Every sample update is stored</span></span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} TRACK MY PHONE. Phone recovery reporting platform &mdash; not a real phone-tracking service.</p>
            <p class="flex items-center gap-2">
                @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-4 w-4 text-brand-400'])
                Built with Laravel, MySQL, Tailwind CSS &amp; Leaflet / OpenStreetMap
            </p>
        </div>
    </div>
</footer>
