<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — BloodLink Valencia City</title>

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
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex">

    <!-- Left Brand Panel (Desktop) -->
    <div class="hidden lg:flex lg:w-[46%] bg-slate-950 text-white relative overflow-hidden flex-col justify-between p-12">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(225,29,72,0.28),_transparent_55%)] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_rgba(15,23,42,0.9),_transparent_60%)] pointer-events-none"></div>

        <div class="relative z-10 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blood-600 to-blood-800 flex items-center justify-center shadow-lg shadow-blood-900/50 ring-1 ring-white/15">
                <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Zm0 15.75a3.75 3.75 0 0 1-3.75-3.75.75.75 0 0 1 1.5 0A2.25 2.25 0 0 0 12 16.5a.75.75 0 0 1 0 1.5Z"/>
                </svg>
            </div>
            <div>
                <div class="text-lg font-extrabold tracking-tight">BloodLink</div>
                <div class="text-xs text-slate-400">Valencia City Blood Network</div>
            </div>
        </div>

        <div class="relative z-10 space-y-6 max-w-md">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blood-900/50 text-blood-200 border border-blood-700/60">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Unified Multi-Role Access Portal
            </div>

            <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight leading-tight">
                One clinical platform for donors, hospitals, and dispatch riders.
            </h1>

            <p class="text-sm text-slate-400 leading-relaxed">
                Sign in with your BloodLink credentials to access real-time Valencia City blood inventories, emergency SOS dispatch queues, or live GPS fleet telemetry.
            </p>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800">
                    <div class="font-mono text-lg font-extrabold text-white">12</div>
                    <div class="text-xs text-slate-400">Valencia City Hospitals</div>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800">
                    <div class="font-mono text-lg font-extrabold text-blood-200">4 Roles</div>
                    <div class="text-xs text-slate-400">Admin, Staff, Rider, Donor</div>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-xs text-slate-500 flex items-center justify-between">
            <span>Valencia City, Bukidnon</span>
            <span class="font-mono">RBAC Protected</span>
        </div>
    </div>

    <!-- Right Sign-In Form -->
    <div class="flex-1 flex flex-col justify-center items-center px-5 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <!-- Mobile Brand Header -->
            <div class="lg:hidden flex items-center justify-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blood-600 to-blood-800 flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-lg font-extrabold text-slate-900 leading-none">BloodLink</div>
                    <div class="text-xs text-slate-500 mt-0.5">Donor, Patient &amp; Hospital Portal</div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm p-7 sm:p-8">
                <div class="mb-6">
                    <div class="text-xs font-bold uppercase tracking-wider text-blood-700 mb-1">Portal Authentication</div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Sign in to BloodLink</h2>
                    <p class="text-sm text-slate-500 mt-1">You will be routed automatically to your assigned workspace.</p>
                </div>

                @if(session('success'))
                    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="you@example.com"
                               class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl px-3.5 py-2.5 text-sm outline-none transition">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                   placeholder="Enter your password"
                                   class="w-full bg-slate-50 border border-slate-300 focus:border-blood-600 focus:bg-white focus:ring-2 focus:ring-blood-100 rounded-xl pl-3.5 pr-12 py-2.5 text-sm outline-none transition">
                            <button type="button" onclick="togglePassword('password', this)"
                                    class="absolute inset-y-0 right-0 px-3.5 text-xs font-bold text-slate-500 hover:text-slate-800">
                                Show
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full mt-2 bg-blood-700 hover:bg-blood-800 text-white font-bold py-3 rounded-xl text-sm shadow-sm shadow-blood-700/25 transition">
                        Secure Login
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500 mb-3">New donor or patient in Valencia City?</p>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl text-xs font-bold border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 transition">
                        Create Donor Account
                    </a>
                </div>
            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                BloodLink Emergency Blood Logistics &bull; Valencia City, Bukidnon
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Hide' : 'Show';
        }
    </script>
</body>
</html>
