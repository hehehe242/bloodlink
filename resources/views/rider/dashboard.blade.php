<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink — Dispatch Rider Console</title>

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

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .leaflet-container { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; z-index: 1; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

    @php
        $isOnline = !empty($location) && (bool) $location->is_online;
        $initialLat = !empty($location->latitude) ? (float) $location->latitude : 7.9064;
        $initialLng = !empty($location->longitude) ? (float) $location->longitude : 125.0942;

        $nameParts = preg_split('/\s+/', trim($riderName));
        $initials = strtoupper(substr($nameParts[0] ?? 'R', 0, 1) . substr($nameParts[1] ?? '', 0, 1));

        $totalActiveJobs = $assignedQueueJobs->count() + $activeDispatches->count();
        $totalCompletedJobs = $completedQueueJobs->count() + $completedDeliveries->count();
    @endphp

    <!-- Sticky Clinical Command Header -->
    <header class="sticky top-0 z-30 bg-slate-950/95 backdrop-blur border-b border-slate-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blood-600 to-blood-800 flex items-center justify-center shadow-lg shadow-blood-900/40 ring-1 ring-white/15 shrink-0">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Zm0 15.75a3.75 3.75 0 0 1-3.75-3.75.75.75 0 0 1 1.5 0A2.25 2.25 0 0 0 12 16.5a.75.75 0 0 1 0 1.5Z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-base font-extrabold tracking-tight text-white truncate">BloodLink</span>
                        <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-800 text-slate-300 border border-slate-700">
                            Logistics Console
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 truncate">Valencia City Emergency Blood Dispatch Network</p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <!-- Duty Status Pill -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold border {{ $isOnline ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30' : 'bg-slate-800 text-slate-400 border-slate-700' }}">
                    <span class="relative flex h-2 w-2">
                        @if($isOnline)
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        @endif
                        <span class="relative inline-flex rounded-full h-2 w-2 {{ $isOnline ? 'bg-emerald-400' : 'bg-slate-500' }}"></span>
                    </span>
                    {{ $isOnline ? 'ON DUTY • LIVE' : 'OFF DUTY' }}
                </div>

                <!-- Rider Identity -->
                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-slate-800">
                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-xs font-bold text-slate-200">
                        {{ $initials }}
                    </div>
                    <div class="leading-tight">
                        <p class="text-xs font-bold text-white max-w-[140px] truncate">{{ $riderName }}</p>
                        <p class="text-[11px] text-slate-400 max-w-[140px] truncate">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-slate-800 hover:bg-blood-700 text-slate-200 hover:text-white border border-slate-700 hover:border-blood-600 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">

        <!-- Page Heading & Live Clock -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-semibold text-blood-700 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-blood-600"></span>
                    Dispatch Operations
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    Welcome back, {{ explode(' ', $riderName)[0] }}
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Manage active blood transport runs and broadcast live GPS telemetry to the Hospital Command Center.
                </p>
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <div class="bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-xs flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span id="liveClock" class="font-mono text-xs font-bold text-slate-700">--:--:--</span>
                </div>
                <a href="{{ route('rider.dashboard') }}"
                   class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-xl shadow-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                    Refresh
                </a>
            </div>
        </div>

        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3.5 rounded-xl shadow-xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <div class="text-sm font-semibold">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-900 px-4 py-3.5 rounded-xl shadow-xs">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <div class="text-sm font-semibold">{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-900 px-4 py-3.5 rounded-xl text-sm">
                <p class="font-bold mb-1">Please check your submission:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KPI Metrics Row -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Assigned Queue</span>
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $assignedQueueJobs->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Direct tasks from Priority Queue</p>
            </div>

            <div class="bg-white border border-blood-200/80 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blood-700">Active SOS Runs</span>
                    <div class="w-9 h-9 rounded-xl bg-blood-50 text-blood-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-blood-700 tabular-nums">{{ $activeDispatches->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Urgent hospital emergency dispatches</p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pending Queue</span>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-amber-600 tabular-nums">{{ $pendingQueueCount + $pendingEmergencyCount }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $pendingQueueCount }} queue &bull; {{ $pendingEmergencyCount }} SOS awaiting dispatch</p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Completed Runs</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $totalCompletedJobs }}</p>
                <p class="mt-1 text-xs text-slate-500">Verified blood deliveries logged</p>
            </div>
        </section>

        <!-- Live Fleet GPS Beacon + Interactive Valencia City Map -->
        <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Live Fleet Telemetry &amp; GPS Beacon</h2>
                        <p class="text-xs text-slate-500">Click anywhere on the map or auto-detect GPS to update your marker on the Hospital Command Center radar.</p>
                    </div>
                </div>

                <span id="gpsFeedback" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                    <span class="w-1.5 h-1.5 rounded-full {{ $location ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                    @if($location)
                        Last synced: <span class="font-mono">{{ number_format((float) $location->latitude, 5) }}, {{ number_format((float) $location->longitude, 5) }}</span>
                    @else
                        Awaiting first GPS ping
                    @endif
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Interactive Map -->
                <div class="lg:col-span-7 p-4 sm:p-5 bg-slate-50/70 border-b lg:border-b-0 lg:border-r border-slate-100">
                    <div id="riderMap" class="h-64 sm:h-72 w-full rounded-xl border border-slate-200 shadow-inner"></div>
                    <p class="mt-2.5 text-[11px] text-slate-500 flex items-center justify-between">
                        <span>Tip: Click anywhere on the Valencia City map to reposition your telemetry pin.</span>
                        <span class="font-mono text-slate-400">OpenStreetMap</span>
                    </p>
                </div>

                <!-- Telemetry Controls -->
                <div class="lg:col-span-5 p-5 sm:p-6 flex flex-col justify-between">
                    <form id="locationForm" action="{{ route('rider.location.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="latInput" class="block text-xs font-bold text-slate-600 mb-1.5">Latitude</label>
                                <input type="text" id="latInput" name="latitude" required
                                       value="{{ $initialLat }}"
                                       class="w-full font-mono text-xs bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2.5 outline-none transition">
                            </div>
                            <div>
                                <label for="lngInput" class="block text-xs font-bold text-slate-600 mb-1.5">Longitude</label>
                                <input type="text" id="lngInput" name="longitude" required
                                       value="{{ $initialLng }}"
                                       class="w-full font-mono text-xs bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2.5 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label for="dutyStatus" class="block text-xs font-bold text-slate-600 mb-1.5">Operational Duty Status</label>
                            <select id="dutyStatus" name="is_online"
                                    class="w-full text-sm font-semibold bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2.5 outline-none transition">
                                <option value="1" {{ empty($location) || $location->is_online ? 'selected' : '' }}>Online — Ready for Dispatch</option>
                                <option value="0" {{ !empty($location) && !$location->is_online ? 'selected' : '' }}>Offline — Off Duty</option>
                            </select>
                        </div>

                        <div class="pt-1 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button type="button" onclick="detectBrowserGPS()"
                                    class="inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold px-4 py-3 rounded-xl border border-slate-200 transition">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.364 0a6.364 6.364 0 1 1-12.728 0 6.364 6.364 0 0 1 12.728 0Z"/>
                                </svg>
                                Auto-Locate GPS
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 bg-blood-700 hover:bg-blood-800 text-white text-xs font-bold px-4 py-3 rounded-xl shadow-sm shadow-blood-700/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                                </svg>
                                Broadcast Beacon
                            </button>
                        </div>
                    </form>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Radar sync target</span>
                        <span class="font-semibold text-slate-700">Hospital Command Center</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Assigned Priority Queue Jobs -->
        <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-bold text-slate-900">Assigned Priority Queue Jobs</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $assignedQueueJobs->count() }} Active
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Dispatches specifically assigned to your unit from the hospital Priority Queue.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-3.5">Dispatch ID</th>
                            <th class="px-6 py-3.5">Requester &amp; Payload</th>
                            <th class="px-6 py-3.5">Route Details</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($assignedQueueJobs as $job)
                            @php
                                $requesterName = trim(($job->user->first_name ?? '') . ' ' . ($job->user->last_name ?? ''));
                                if ($requesterName === '') {
                                    $requesterName = $job->patient_name ?? $job->user->name ?? $job->user->email ?? ('User #' . ($job->user_id ?? $job->id));
                                }
                                $jobPriority = strtoupper((string) ($job->priority ?? $job->urgency ?? 'STANDARD'));
                                $isUrgentJob = in_array($jobPriority, ['CRITICAL', 'P1', 'HIGH'], true);
                                $jobBloodType = $job->blood_type ?? ($job->user->blood_type ?? null);
                                $jobUnits = $job->units_needed ?? $job->bags_needed ?? $job->quantity ?? $job->units ?? null;
                                $jobHospital = $job->hospital_name ?? $job->pickup_location ?? null;
                                $jobDestination = $job->delivery_address ?? $job->address ?? $job->location ?? $job->destination ?? null;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4 align-top whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900 text-sm">DSP-{{ str_pad($job->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <span class="mt-1 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wide {{ $isUrgentJob ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200' }}">
                                        @if($isUrgentJob)
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                        @endif
                                        {{ $jobPriority }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="font-bold text-slate-900">{{ $requesterName }}</div>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                        @if($jobBloodType)
                                            <span class="font-mono font-bold px-2 py-0.5 rounded bg-blood-50 text-blood-700 border border-blood-200">
                                                {{ $jobBloodType }}
                                            </span>
                                        @endif
                                        @if($jobUnits)
                                            <span class="font-semibold text-slate-700">{{ $jobUnits }} unit(s)</span>
                                        @elseif(!$jobBloodType)
                                            <span class="text-slate-500">Assigned dispatch package</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex items-start gap-2">
                                        <span class="mt-1.5 w-2 h-2 rounded-full bg-indigo-500 shrink-0"></span>
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $jobHospital ?: 'Valencia City Hospital Network' }}</div>
                                            <div class="text-xs text-slate-500 mt-0.5">{{ $jobDestination ?: ($job->notes ?? 'Coordinate drop-off with hospital desk') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $job->status === 'In Transit' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-indigo-50 text-indigo-800 border border-indigo-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $job->status === 'In Transit' ? 'bg-amber-500' : 'bg-indigo-500' }}"></span>
                                        {{ $job->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if($job->status !== 'In Transit')
                                            <form action="{{ route('rider.dispatch.status', $job->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="status" value="In Transit">
                                                <button type="submit" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-3 py-2 rounded-lg shadow-xs transition">
                                                    Start Transit
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('rider.dispatch.status', $job->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="status" value="Delivered">
                                            <button type="submit" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-lg shadow-xs transition">
                                                Mark Delivered
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-700">No Priority Queue jobs assigned</p>
                                    <p class="text-xs text-slate-500 mt-1">Tasks assigned to you from the hospital Priority Queue will appear here automatically.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Active Emergency SOS Dispatches -->
        <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-bold text-slate-900">Active Emergency SOS Dispatches</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blood-50 text-blood-700 border border-blood-100">
                            {{ $activeDispatches->count() }} Active
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Live blood rescue orders released from the Hospital Command Center.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-3.5">Request ID</th>
                            <th class="px-6 py-3.5">Patient &amp; Blood Units</th>
                            <th class="px-6 py-3.5">Pickup &amp; Drop-off</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($activeDispatches as $req)
                            @php
                                $isCritical = strtoupper($req->priority) === 'CRITICAL';
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4 align-top whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900">REQ-{{ str_pad($req->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <span class="mt-1 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wide {{ $isCritical ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        @if($isCritical)
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                        @endif
                                        {{ strtoupper($req->priority) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="font-bold text-slate-900">{{ $req->patient_name }}</div>
                                    <div class="mt-1 flex items-center gap-2 text-xs">
                                        <span class="font-mono font-bold px-2 py-0.5 rounded bg-blood-50 text-blood-700 border border-blood-200">
                                            {{ $req->blood_type }}
                                        </span>
                                        <span class="font-semibold text-slate-700">{{ $req->units_needed }} {{ (int) $req->units_needed === 1 ? 'bag' : 'bags' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-800">
                                            <span class="w-2 h-2 rounded-full bg-blood-600 shrink-0"></span>
                                            <span>{{ $req->hospital_name ?: 'Assigned Hospital' }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs text-slate-500">
                                            <span class="w-2 h-2 rounded-full bg-slate-300 shrink-0"></span>
                                            <span>Deliver to: {{ $req->delivery_address ?: 'Valencia City' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $req->status === 'In Transit' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-sky-50 text-sky-800 border border-sky-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $req->status === 'In Transit' ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if($req->status !== 'In Transit')
                                            <form action="{{ route('rider.emergency.status', $req->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="status" value="In Transit">
                                                <button type="submit" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-3 py-2 rounded-lg shadow-xs transition">
                                                    Start Transit
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('rider.emergency.status', $req->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="status" value="Delivered">
                                            <button type="submit" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-lg shadow-xs transition">
                                                Mark Delivered
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-700">All emergency SOS dispatches are clear</p>
                                    <p class="text-xs text-slate-500 mt-1">New emergency blood runs will appear here once dispatched by hospital staff.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Completed Deliveries Log -->
        <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Recent Completed Deliveries</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Verified delivery log across Priority Queue and Emergency SOS dispatches.</p>
                </div>
                <span class="text-xs font-bold text-slate-500 tabular-nums">{{ $totalCompletedJobs }} total</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-3">Dispatch Reference</th>
                            <th class="px-6 py-3">Recipient &amp; Payload</th>
                            <th class="px-6 py-3">Hospital / Destination</th>
                            <th class="px-6 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($completedQueueJobs as $doneJob)
                            @php
                                $doneRequester = trim(($doneJob->user->first_name ?? '') . ' ' . ($doneJob->user->last_name ?? ''));
                                if ($doneRequester === '') {
                                    $doneRequester = $doneJob->patient_name ?? $doneJob->user->name ?? $doneJob->user->email ?? ('User #' . ($doneJob->user_id ?? $doneJob->id));
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="px-2 py-0.5 mr-2 rounded text-[10px] font-extrabold uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">Queue</span>
                                    <span class="font-mono font-bold text-slate-800">DSP-{{ str_pad($doneJob->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-800">
                                    {{ $doneRequester }}
                                    @if(!empty($doneJob->blood_type))
                                        <span class="ml-1.5 font-mono text-xs font-bold text-blood-700">({{ $doneJob->blood_type }})</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-slate-500 text-xs">
                                    {{ $doneJob->hospital_name ?? $doneJob->delivery_address ?? $doneJob->location ?? 'Valencia City' }}
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $doneJob->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                        @foreach($completedDeliveries as $done)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="px-2 py-0.5 mr-2 rounded text-[10px] font-extrabold uppercase bg-blood-50 text-blood-700 border border-blood-200">SOS</span>
                                    <span class="font-mono font-bold text-slate-800">REQ-{{ str_pad($done->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-800">
                                    {{ $done->patient_name }}
                                    <span class="ml-1.5 font-mono text-xs font-bold text-blood-700">({{ $done->units_needed }}x {{ $done->blood_type }})</span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-500 text-xs">{{ $done->hospital_name }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $done->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                        @if($completedQueueJobs->isEmpty() && $completedDeliveries->isEmpty())
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-500">
                                    No completed deliveries recorded yet.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
            <span>BloodLink Emergency Blood Logistics &bull; Valencia City, Bukidnon</span>
            <span class="font-mono">Rider Telemetry Portal</span>
        </div>
    </footer>

    <script>
        // Live Local Clock
        function updateClock() {
            const el = document.getElementById('liveClock');
            if (el) {
                el.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            }
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Interactive Rider Telemetry Map
        const initialLat = {{ $initialLat }};
        const initialLng = {{ $initialLng }};

        const riderMap = L.map('riderMap', { zoomControl: true }).setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(riderMap);

        const riderPin = L.circleMarker([initialLat, initialLng], {
            radius: 10,
            fillColor: '#BE123C',
            color: '#FFFFFF',
            weight: 3,
            opacity: 1,
            fillOpacity: 0.95
        }).addTo(riderMap).bindPopup('<strong>Your Current Beacon</strong><br>Valencia City Grid');

        function movePin(lat, lng, statusMessage) {
            const cleanLat = Number(lat).toFixed(6);
            const cleanLng = Number(lng).toFixed(6);
            document.getElementById('latInput').value = cleanLat;
            document.getElementById('lngInput').value = cleanLng;
            riderPin.setLatLng([cleanLat, cleanLng]);
            riderMap.panTo([cleanLat, cleanLng]);

            if (statusMessage) {
                document.getElementById('gpsFeedback').innerHTML =
                    `<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> ${statusMessage}`;
            }
        }

        riderMap.on('click', function (e) {
            movePin(e.latlng.lat, e.latlng.lng, 'Pin updated — click "Broadcast Beacon" to sync.');
        });

        function detectBrowserGPS() {
            const feedback = document.getElementById('gpsFeedback');
            if (!navigator.geolocation) {
                movePin(7.9064, 125.0942, 'Geolocation unavailable — centered on Valencia City.');
                return;
            }

            feedback.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span> Locking GPS signal...';

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    movePin(
                        position.coords.latitude,
                        position.coords.longitude,
                        'GPS locked — click "Broadcast Beacon" to sync.'
                    );
                },
                function () {
                    movePin(7.9064, 125.0942, 'Location blocked — loaded Valencia City center pin.');
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        }
    </script>

</body>
</html>
