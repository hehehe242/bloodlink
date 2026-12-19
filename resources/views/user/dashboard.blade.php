<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink — Donor &amp; Patient Portal</title>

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

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

    @php
        $userBloodType = $user->blood_type ?? '';
        $nameParts = preg_split('/\s+/', trim($donorName));
        $initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
        $defaultAddress = trim(($user->purok ? $user->purok . ', ' : '') . ($user->barangay ?? ''));

        $myTypeBags = $userBloodType !== ''
            ? $bloodStocks->where('blood_type', $userBloodType)->sum('bags_available')
            : $bloodStocks->sum('bags_available');

        $myTypeHospitals = $userBloodType !== ''
            ? $bloodStocks->where('blood_type', $userBloodType)->where('bags_available', '>', 0)->count()
            : $hospitals->count();

        $allBloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    @endphp

    <!-- Sticky Clinical Portal Header -->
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
                            Donor &amp; Patient Portal
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 truncate">Valencia City Blood Network &bull; Live Inventory</p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <!-- Blood Type Pill -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold bg-blood-900/50 text-blood-100 border border-blood-700/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-blood-600"></span>
                    <span>Type</span>
                    <span class="font-mono font-extrabold text-white">{{ $userBloodType ?: 'N/A' }}</span>
                </div>

                <!-- User Identity -->
                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-slate-800">
                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-xs font-bold text-slate-200">
                        {{ $initials }}
                    </div>
                    <div class="leading-tight">
                        <p class="text-xs font-bold text-white max-w-[150px] truncate">{{ $donorName }}</p>
                        <p class="text-[11px] text-slate-400 max-w-[150px] truncate">{{ $user->barangay ?? 'Valencia City' }}</p>
                    </div>
                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="m-0">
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

        <!-- Alerts -->
        @if(session('success'))
            <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3.5 rounded-xl shadow-xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <div class="text-sm font-semibold">{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-900 px-4 py-3.5 rounded-xl shadow-xs">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <div class="text-sm">
                    <p class="font-bold mb-1">Please fix the following:</p>
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Profile Hero Card -->
        <section class="bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 text-xs font-semibold text-blood-700 uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-blood-600"></span>
                    Verified Member Profile
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    Welcome, {{ $user->first_name ?? $donorName }}
                </h1>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500 pt-0.5">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                        {{ $defaultAddress !== '' ? $defaultAddress . ', Valencia City' : 'Valencia City' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                        </svg>
                        {{ $user->contact_number ?? 'Contact not set' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="#donate-section"
                   class="inline-flex items-center gap-1.5 bg-blood-700 hover:bg-blood-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                    </svg>
                    Book Donation
                </a>
                <a href="#emergency-section"
                   class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4 text-blood-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                    </svg>
                    Emergency SOS
                </a>
                <div class="bg-blood-50 border border-blood-200 px-4 py-2 rounded-xl text-center min-w-[92px]">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-blood-700">Blood Type</span>
                    <span class="font-mono text-2xl font-extrabold text-blood-800 leading-tight">{{ $userBloodType ?: '—' }}</span>
                </div>
            </div>
        </section>

        <!-- KPI Metrics Row -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-blood-200/80 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blood-700">
                        {{ $userBloodType ? $userBloodType . ' Supply' : 'Total Supply' }}
                    </span>
                    <div class="w-9 h-9 rounded-xl bg-blood-50 text-blood-600 flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-blood-700 tabular-nums">{{ $myTypeBags }}</p>
                <p class="mt-1 text-xs text-slate-500">
                    Bags across {{ $myTypeHospitals }} {{ $myTypeHospitals === 1 ? 'facility' : 'facilities' }}
                </p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Partner Hospitals</span>
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $hospitals->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Connected in Valencia City</p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">My Appointments</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $appointments->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Donation bookings logged</p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">SOS Requests</span>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-amber-600 tabular-nums">{{ $emergencyRequests->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Private emergency dispatches</p>
            </div>
        </section>

        <!-- Live Hospital Blood Stocks with Instant Filters -->
        <section id="inventory-section" class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Available Blood Stocks by Hospital</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Real-time blood bank inventory across Valencia City partner facilities.</p>
                </div>
                <span id="stockResultCount" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 tabular-nums">
                    Showing {{ $bloodStocks->count() }} of {{ $bloodStocks->count() }} records
                </span>
            </div>

            <!-- Filter Bar -->
            <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-200/80 flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[210px]">
                    <label for="filterHospital" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Hospital</label>
                    <select id="filterHospital"
                            class="w-full bg-white border border-slate-300 focus:border-blood-600 focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2 text-sm text-slate-800 outline-none transition">
                        <option value="">All Hospitals ({{ $hospitals->count() }})</option>
                        @foreach($hospitals as $hospital)
                            <option value="{{ $hospital->name }}">{{ $hospital->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-40">
                    <label for="filterBloodType" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Blood Type</label>
                    <select id="filterBloodType"
                            class="w-full bg-white border border-slate-300 focus:border-blood-600 focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2 text-sm font-semibold text-slate-800 outline-none transition">
                        <option value="">All Types</option>
                        @foreach($allBloodTypes as $bt)
                            <option value="{{ $bt }}">{{ $bt }}</option>
                        @endforeach
                    </select>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 pb-2.5 px-1 cursor-pointer select-none">
                    <input id="filterInStock" type="checkbox"
                           class="w-4 h-4 rounded border-slate-300 accent-blood-700 cursor-pointer">
                    In stock only
                </label>

                <div class="flex items-center gap-2 ml-auto">
                    @if($userBloodType !== '')
                        <button type="button" id="btnMyBloodType" data-my-type="{{ $userBloodType }}"
                                class="px-3.5 py-2 text-xs font-bold rounded-xl border border-blood-200 bg-blood-50 text-blood-700 hover:bg-blood-100 transition">
                            My Type ({{ $userBloodType }})
                        </button>
                    @endif

                    <button type="button" id="btnResetFilters"
                            class="px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition">
                        Reset
                    </button>
                </div>
            </div>

            @if($bloodStocks->isEmpty())
                <div class="px-6 py-12 text-center text-sm text-slate-500">
                    No blood stock records available yet.
                </div>
            @else
                <div class="overflow-x-auto max-h-[420px] overflow-y-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead class="sticky top-0 z-10 bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-3.5 px-6">Hospital</th>
                                <th class="py-3.5 px-4">Barangay</th>
                                <th class="py-3.5 px-4">Contact</th>
                                <th class="py-3.5 px-4">Blood Type</th>
                                <th class="py-3.5 px-4">Bags Available</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-6 text-right">Quick Action</th>
                            </tr>
                        </thead>
                        <tbody id="bloodStockTableBody" class="divide-y divide-slate-100">
                            @foreach($bloodStocks as $stock)
                                <tr class="stock-row hover:bg-slate-50/80 transition-colors"
                                    data-hospital="{{ $stock->hospital_name }}"
                                    data-blood-type="{{ $stock->blood_type }}"
                                    data-bags="{{ (int) $stock->bags_available }}">
                                    <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $stock->hospital_name }}</td>
                                    <td class="py-3.5 px-4 text-xs text-slate-600">{{ $stock->hospital_barangay ?? '—' }}</td>
                                    <td class="py-3.5 px-4 text-xs font-mono text-slate-500">{{ $stock->hospital_contact ?? '—' }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-mono font-bold text-xs px-2.5 py-1 rounded-md bg-blood-50 text-blood-700 border border-blood-200">
                                            {{ $stock->blood_type }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">{{ $stock->bags_available }}</td>
                                    <td class="py-3.5 px-4">
                                        @if($stock->bags_available > 5)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Available
                                            </span>
                                        @elseif($stock->bags_available > 0)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Low Stock
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Out of Stock
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-6 text-right">
                                        @if($stock->bags_available > 0)
                                            <button type="button"
                                                    class="quick-request-btn text-xs font-bold text-blood-700 hover:text-white bg-blood-50 hover:bg-blood-700 border border-blood-200 hover:border-blood-700 px-3 py-1.5 rounded-lg transition"
                                                    data-hospital="{{ $stock->hospital_name }}"
                                                    data-blood-type="{{ $stock->blood_type }}">
                                                Request
                                            </button>
                                        @else
                                            <span class="text-xs text-slate-400">Unavailable</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="noFilterMatchRow" class="hidden">
                                <td colspan="7" class="py-10 px-6 text-center text-sm text-slate-500">
                                    No blood stock records match your selected filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <!-- Action Forms Grid -->
        <div class="grid lg:grid-cols-2 gap-6">

            <!-- Book Blood Donation -->
            <section id="donate-section" class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blood-50 text-blood-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Book Blood Donation Appointment</h2>
                        <p class="text-xs text-slate-500">Scheduling under verified donor <strong>{{ $donorName }}</strong>.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.appointments.store') }}" class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Select Partner Hospital</label>
                            <select name="hospital_name" required
                                    class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                                <option value="">-- Choose Hospital --</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->name }}">{{ $hospital->name }} ({{ $hospital->barangay }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Preferred Donation Date</label>
                            <input type="date" name="appointment_date" required min="{{ date('Y-m-d') }}"
                                   class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                        </div>

                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-600 leading-relaxed">
                            Bring a valid ID and ensure you have had a light meal and plenty of water before your scheduled screening.
                        </div>
                    </div>

                    @csrf
                    <button type="submit"
                            class="w-full mt-4 bg-blood-700 hover:bg-blood-800 text-white font-bold py-3 rounded-xl text-sm shadow-sm shadow-blood-700/20 transition">
                        Submit Donation Appointment
                    </button>
                </form>
            </section>

            <!-- Request Emergency Blood -->
            <section id="emergency-section" class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-blood-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Request Emergency Blood</h2>
                        <p class="text-xs text-slate-500">Dispatch urgent blood units directly through the Hospital Command Center.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.emergency.store') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Patient Full Name</label>
                        <input type="text" name="patient_name" value="{{ old('patient_name', $donorName) }}" required
                               class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Fulfilling Hospital</label>
                        <select id="emergencyHospitalSelect" name="hospital_name" required
                                class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                            <option value="">-- Choose Hospital --</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{ $hospital->name }}">{{ $hospital->name }} ({{ $hospital->barangay }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Blood Type</label>
                            <select id="emergencyBloodTypeSelect" name="blood_type" required
                                    class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none transition">
                                @foreach($allBloodTypes as $bt)
                                    <option value="{{ $bt }}" {{ $userBloodType === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Units</label>
                            <input type="number" name="units_needed" value="1" min="1" max="20" required
                                   class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Priority</label>
                            <select name="priority" required
                                    class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none transition">
                                <option value="Critical">Critical</option>
                                <option value="High">High</option>
                                <option value="Normal">Normal</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Delivery Address / Ward</label>
                        <input type="text" name="delivery_address" value="{{ old('delivery_address', $defaultAddress) }}"
                               placeholder="e.g., Purok 3, Poblacion or ER Bed 4" required
                               class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                    </div>

                    <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 rounded-xl text-sm shadow-sm transition">
                        Send Emergency Blood Request
                    </button>
                </form>
            </section>
        </div>

        <!-- Personal History & Live Tracking -->
        <div class="grid lg:grid-cols-2 gap-6">
            <!-- My Donation Appointments -->
            <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">My Donation Appointments</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Private record of your scheduled blood donations.</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 tabular-nums">
                        {{ $appointments->count() }}
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($appointments as $appt)
                        @php
                            $apptStatus = strtolower((string) $appt->status);
                            $apptBadge = match ($apptStatus) {
                                'approved', 'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'cancelled', 'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                default                 => 'bg-amber-50 text-amber-800 border-amber-200',
                            };
                        @endphp
                        <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $appt->hospital_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Scheduled Date: <span class="font-mono font-semibold text-slate-700">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}</span>
                                </p>
                            </div>
                            <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide border {{ $apptBadge }}">
                                {{ $appt->status }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center">
                            <p class="text-sm font-bold text-slate-700">No appointments booked yet</p>
                            <p class="text-xs text-slate-500 mt-1">Schedule a donation above to see your upcoming slots here.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Recent Emergency Blood Requests -->
            <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">My Emergency Blood Requests</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Live dispatch and rider delivery tracking for your requests.</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blood-50 text-blood-700 tabular-nums">
                        {{ $emergencyRequests->count() }}
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($emergencyRequests as $req)
                        @php
                            $reqStatus = strtolower((string) $req->status);
                            $reqBadge = match ($reqStatus) {
                                'delivered', 'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'in transit'             => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'dispatched'             => 'bg-sky-50 text-sky-700 border-sky-200',
                                default                  => 'bg-amber-50 text-amber-800 border-amber-200',
                            };
                            $isCritical = strtoupper((string) $req->priority) === 'CRITICAL';
                        @endphp
                        <div class="px-6 py-4 flex items-start justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if(!empty($req->id))
                                        <span class="font-mono text-xs font-bold text-slate-500">REQ-{{ str_pad($req->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    @endif
                                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-blood-50 text-blood-700 border border-blood-200">
                                        {{ $req->blood_type }}
                                    </span>
                                    <span class="text-sm font-bold text-slate-900 truncate">{{ $req->patient_name }}</span>
                                    <span class="text-xs font-semibold text-slate-600">({{ $req->units_needed }} {{ (int) $req->units_needed === 1 ? 'unit' : 'units' }})</span>
                                </div>
                                <p class="text-xs text-slate-500">
                                    {{ $req->hospital_name }} &bull; {{ $req->delivery_address }}
                                </p>
                                <div>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wide {{ $isCritical ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-slate-100 text-slate-600' }}">
                                        @if($isCritical)
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                        @endif
                                        {{ strtoupper($req->priority) }} Priority
                                    </span>
                                </div>
                            </div>

                            <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide border {{ $reqBadge }}">
                                {{ $req->status }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center">
                            <p class="text-sm font-bold text-slate-700">No emergency requests submitted</p>
                            <p class="text-xs text-slate-500 mt-1">Emergency requests you submit will appear here with live dispatch status.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
            <span>BloodLink Emergency Blood Logistics &bull; Valencia City, Bukidnon</span>
            <span class="font-mono">Donor &amp; Patient Portal</span>
        </div>
    </footer>

    <script>
        (function () {
            const hospitalSelect = document.getElementById('filterHospital');
            const bloodTypeSelect = document.getElementById('filterBloodType');
            const inStockCheckbox = document.getElementById('filterInStock');
            const myTypeBtn = document.getElementById('btnMyBloodType');
            const resetBtn = document.getElementById('btnResetFilters');
            const countLabel = document.getElementById('stockResultCount');
            const noMatchRow = document.getElementById('noFilterMatchRow');
            const rows = Array.from(document.querySelectorAll('.stock-row'));

            function applyFilters() {
                if (!rows.length) return;

                const selectedHospital = hospitalSelect ? hospitalSelect.value : '';
                const selectedType = bloodTypeSelect ? bloodTypeSelect.value : '';
                const inStockOnly = inStockCheckbox ? inStockCheckbox.checked : false;

                let visibleCount = 0;

                rows.forEach((row) => {
                    const rowHospital = row.dataset.hospital || '';
                    const rowType = row.dataset.bloodType || '';
                    const rowBags = parseInt(row.dataset.bags || '0', 10);

                    const matchHospital = !selectedHospital || rowHospital === selectedHospital;
                    const matchType = !selectedType || rowType === selectedType;
                    const matchStock = !inStockOnly || rowBags > 0;

                    const show = matchHospital && matchType && matchStock;
                    row.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (countLabel) {
                    countLabel.textContent = `Showing ${visibleCount} of ${rows.length} records`;
                }
                if (noMatchRow) {
                    noMatchRow.classList.toggle('hidden', visibleCount > 0);
                }
            }

            if (hospitalSelect) hospitalSelect.addEventListener('change', applyFilters);
            if (bloodTypeSelect) bloodTypeSelect.addEventListener('change', applyFilters);
            if (inStockCheckbox) inStockCheckbox.addEventListener('change', applyFilters);

            if (myTypeBtn && bloodTypeSelect) {
                myTypeBtn.addEventListener('click', function () {
                    bloodTypeSelect.value = myTypeBtn.dataset.myType || '';
                    applyFilters();
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (hospitalSelect) hospitalSelect.value = '';
                    if (bloodTypeSelect) bloodTypeSelect.value = '';
                    if (inStockCheckbox) inStockCheckbox.checked = false;
                    applyFilters();
                });
            }

            // One-click pre-fill from inventory row to Emergency Blood Request form
            const emergencyHospital = document.getElementById('emergencyHospitalSelect');
            const emergencyBloodType = document.getElementById('emergencyBloodTypeSelect');
            const emergencySection = document.getElementById('emergency-section');

            document.querySelectorAll('.quick-request-btn').forEach((btn) => {
                btn.addEventListener('click', function () {
                    if (emergencyHospital && btn.dataset.hospital) {
                        emergencyHospital.value = btn.dataset.hospital;
                    }
                    if (emergencyBloodType && btn.dataset.bloodType) {
                        emergencyBloodType.value = btn.dataset.bloodType;
                    }
                    if (emergencySection) {
                        emergencySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        })();
    </script>
</body>
</html>
