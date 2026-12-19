<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BloodLink — Valencia City Emergency Blood Logistics</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        blood: {
                            50: '#FFF1F2',
                            100: '#FFE4E6',
                            200: '#FECDD3',
                            600: '#E11D48',
                            700: '#BE123C',
                            800: '#9F1239',
                            900: '#881337',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-950 text-white antialiased min-h-screen flex flex-col">

    @php
        $portalUrl = url('/login');
        if (Auth::check()) {
            $portalUrl = match (Auth::user()->role) {
                'admin'    => url('/admin'),
                'hospital' => url('/dashboard'),
                'rider'    => url('/rider/dashboard'),
                default    => url('/user/dashboard'),
            };
        }
    @endphp

    <!-- Top Navigation -->
    <header class="border-b border-slate-800/80 bg-slate-950/90 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blood-600 to-blood-800 flex items-center justify-center shadow-lg shadow-blood-900/40 ring-1 ring-white/15">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Zm0 15.75a3.75 3.75 0 0 1-3.75-3.75.75.75 0 0 1 1.5 0A2.25 2.25 0 0 0 12 16.5a.75.75 0 0 1 0 1.5Z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-base font-extrabold tracking-tight">BloodLink</span>
                    <span class="hidden sm:inline-block ml-2 text-[11px] font-mono uppercase tracking-wider text-slate-400">Valencia City</span>
                </div>
            </div>

            <nav class="flex items-center gap-2.5">
                @auth
                    <a href="{{ $portalUrl }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold bg-blood-700 hover:bg-blood-600 text-white transition">
                        Open My Portal
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold text-slate-200 hover:text-white hover:bg-slate-800 transition">
                        Sign In
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-xl text-xs font-bold bg-blood-700 hover:bg-blood-600 text-white shadow-sm shadow-blood-900/40 transition">
                            Register as Donor
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <main class="flex-1">
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(190,18,60,0.22),_transparent_55%)] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 grid lg:grid-cols-12 gap-12 items-center relative">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blood-900/50 text-blood-200 border border-blood-700/60">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        12 Connected Healthcare Facilities in Valencia City, Bukidnon
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight text-white">
                        Real-time blood inventory &amp; emergency dispatch, built for faster care.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-400 max-w-2xl leading-relaxed">
                        BloodLink unifies donors, hospital blood banks, and GPS-tracked medical couriers across Valencia City—turning critical blood shortages into coordinated, traceable deliveries.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @auth
                            <a href="{{ $portalUrl }}"
                               class="px-6 py-3.5 rounded-xl text-sm font-bold bg-blood-700 hover:bg-blood-600 text-white shadow-lg shadow-blood-900/40 transition">
                                Enter BloodLink Workspace
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-6 py-3.5 rounded-xl text-sm font-bold bg-blood-700 hover:bg-blood-600 text-white shadow-lg shadow-blood-900/40 transition">
                                Portal Sign In
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="px-6 py-3.5 rounded-xl text-sm font-bold bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 transition">
                                    Create Donor Account
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Live Network Overview Panel -->
                <div class="lg:col-span-5">
                    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-2xl space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                            <div>
                                <p class="text-xs font-mono uppercase tracking-wider text-slate-400">Network Architecture</p>
                                <h2 class="text-lg font-bold text-white mt-0.5">Unified Role Portals</h2>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-300 border border-emerald-500/30">
                                Operational
                            </span>
                        </div>

                        <div class="space-y-3">
                            <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex items-start gap-3.5">
                                <span class="w-9 h-9 rounded-lg bg-blood-900/60 text-blood-200 flex items-center justify-center font-mono text-xs font-bold shrink-0">01</span>
                                <div>
                                    <h3 class="text-sm font-bold text-white">Donor &amp; Patient Portal</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Filter live hospital blood stocks by type, schedule donations, and track private SOS requests.</p>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex items-start gap-3.5">
                                <span class="w-9 h-9 rounded-lg bg-indigo-900/60 text-indigo-200 flex items-center justify-center font-mono text-xs font-bold shrink-0">02</span>
                                <div>
                                    <h3 class="text-sm font-bold text-white">Hospital Command Center</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Auto-deducting SOS dispatch, critical stock watchlists, priority triage queue, and RBAC admin.</p>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex items-start gap-3.5">
                                <span class="w-9 h-9 rounded-lg bg-emerald-900/60 text-emerald-200 flex items-center justify-center font-mono text-xs font-bold shrink-0">03</span>
                                <div>
                                    <h3 class="text-sm font-bold text-white">Dispatch Rider Fleet</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Real-time GPS telemetry beacons synced directly to the live OpenStreetMap command radar.</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3 pt-2 border-t border-slate-800 text-center">
                            <div>
                                <div class="font-mono text-xl font-extrabold text-white">12</div>
                                <div class="text-[11px] text-slate-400">Facilities</div>
                            </div>
                            <div>
                                <div class="font-mono text-xl font-extrabold text-blood-200">8</div>
                                <div class="text-[11px] text-slate-400">Blood Types</div>
                            </div>
                            <div>
                                <div class="font-mono text-xl font-extrabold text-emerald-400">24/7</div>
                                <div class="text-[11px] text-slate-400">GPS Radar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-800/80 py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <span>BloodLink Emergency Blood Logistics &bull; Valencia City, Bukidnon</span>
            <span class="font-mono">RBAC Secured Portal</span>
        </div>
    </footer>
</body>
</html>
