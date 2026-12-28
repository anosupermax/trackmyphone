<footer class="bg-navy-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                @include('partials.brand')
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-slate-500">Platform</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">About</a></li>
                    <li><a href="{{ route('reports.create') }}" class="transition hover:text-white">Start Tracking</a></li>
                    <li><a href="{{ route('track') }}" class="transition hover:text-white">Track Your Report</a></li>
                    <li><a href="{{ route('faq') }}" class="transition hover:text-white">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-slate-500">Quick Links</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('reports.create') }}" class="transition hover:text-white">Start Tracking</a></li>
                    <li><a href="{{ route('track') }}" class="transition hover:text-white">Find My Tracking ID</a></li>
                    <li><a href="{{ route('faq') }}" class="transition hover:text-white">How it works</a></li>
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

        <div class="mt-12 border-t border-white/10 pt-6 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} TRACK MY PHONE.</p>
        </div>
    </div>
</footer>
