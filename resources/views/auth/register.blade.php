<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Donor Account — BloodLink Valencia City</title>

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
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

    <!-- Compact Clinical Header -->
    <header class="bg-slate-950 text-white border-b border-slate-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('login') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blood-600 to-blood-800 flex items-center justify-center shadow-md ring-1 ring-white/15">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-extrabold tracking-tight leading-none">BloodLink</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">Valencia City Blood Network</div>
                </div>
            </a>

            <a href="{{ route('login') }}"
               class="text-xs font-bold text-slate-300 hover:text-white px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-800 transition">
                Already have an account? Sign In
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
        <div class="w-full max-w-2xl bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 sm:px-8 py-6 border-b border-slate-100 bg-slate-50/70">
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blood-700 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-blood-600"></span>
                    Donor &amp; Patient Enrollment
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Create Your BloodLink Account</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Check live blood stocks across 12 Valencia City hospitals, book donation slots, or submit emergency blood requests.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-900 px-4 py-3.5 rounded-xl text-xs">
                        <p class="font-bold mb-1">Please fix the following errors:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.process') }}" class="space-y-5">
                    @csrf

                    <!-- Personal Details -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">1. Personal Information</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-xs font-bold text-slate-700 mb-1.5">First Name</label>
                                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required
                                       placeholder="Juan"
                                       class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                            </div>
                            <div>
                                <label for="last_name" class="block text-xs font-bold text-slate-700 mb-1.5">Last Name</label>
                                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required
                                       placeholder="Dela Cruz"
                                       class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                            </div>
                        </div>
                    </div>

                    <!-- Clinical Profile -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">2. Medical &amp; Contact Profile</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="blood_type" class="block text-xs font-bold text-slate-700 mb-1.5">Blood Type</label>
                                <select id="blood_type" name="blood_type" required
                                        class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm font-bold outline-none transition">
                                    <option value="">Select type...</option>
                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                        <option value="{{ $bt }}" {{ old('blood_type') === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="gender" class="block text-xs font-bold text-slate-700 mb-1.5">Gender</label>
                                <select id="gender" name="gender" required
                                        class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                                    <option value="">Select...</option>
                                    @foreach(['Male', 'Female', 'Other'] as $g)
                                        <option value="{{ $g }}" {{ old('gender') === $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="contact_number" class="block text-xs font-bold text-slate-700 mb-1.5">Mobile Number</label>
                                <input id="contact_number" type="text" name="contact_number" value="{{ old('contact_number') }}" required
                                       placeholder="09XX-XXX-XXXX"
                                       class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">3. Valencia City Address</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="purok" class="block text-xs font-bold text-slate-700 mb-1.5">Purok / Street (Optional)</label>
                                <input id="purok" type="text" name="purok" value="{{ old('purok') }}"
                                       placeholder="e.g., Purok 4A"
                                       class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                            </div>
                            <div>
                                <label for="barangay" class="block text-xs font-bold text-slate-700 mb-1.5">Barangay</label>
                                <input id="barangay" list="valencia-barangays" type="text" name="barangay" value="{{ old('barangay') }}" required
                                       placeholder="e.g., Poblacion"
                                       class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                                <datalist id="valencia-barangays">
                                    <option value="Poblacion">
                                    <option value="Bagontaas">
                                    <option value="Batangan">
                                    <option value="Lumbo">
                                    <option value="Guinoyuran">
                                    <option value="Mt. Nebo">
                                    <option value="Tongantongan">
                                    <option value="Kahaponan">
                                    <option value="Mailag">
                                    <option value="Sinayawan">
                                    <option value="Sugod">
                                    <option value="Hindangon">
                                </datalist>
                            </div>
                        </div>
                    </div>

                    <!-- Account Credentials -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">4. Account Credentials</h2>
                        <div class="space-y-4">
                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                       placeholder="juan.delacruz@example.com"
                                       class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password (min. 6 chars)</label>
                                    <input id="password" type="password" name="password" required minlength="6"
                                           placeholder="Create password"
                                           class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Confirm Password</label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6"
                                           placeholder="Re-enter password"
                                           class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-blood-700 hover:bg-blood-800 text-white font-bold py-3.5 rounded-xl text-sm shadow-sm shadow-blood-700/25 transition">
                        Create Donor Account &amp; Enter Portal
                    </button>
                </form>
            </div>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-slate-400">
        BloodLink Emergency Blood Logistics &bull; Valencia City, Bukidnon
    </footer>
</body>
</html>
