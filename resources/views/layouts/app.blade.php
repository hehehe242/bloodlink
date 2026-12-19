<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Command Center') — BloodLink</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bloodlink-ui.css') }}">

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #F8FAFC;
            color: #0F172A;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .bl-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .bl-sidebar {
            width: 264px;
            background: #020617;
            border-right: 1px solid #1E293B;
            color: #E2E8F0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 40;
            transition: transform 0.25s ease;
        }

        .bl-brand {
            height: 68px;
            padding: 0 20px;
            border-bottom: 1px solid #0F172A;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #FFFFFF;
        }

        .bl-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #E11D48, #9F1239);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(190, 18, 60, 0.35);
            flex-shrink: 0;
        }

        .bl-brand-name {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .bl-brand-sub {
            font-size: 11px;
            color: #94A3B8;
            font-weight: 500;
        }

        .bl-nav-section {
            padding: 18px 14px 8px 14px;
            flex: 1;
            overflow-y: auto;
        }

        .bl-nav-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748B;
            padding: 0 10px 8px 10px;
        }

        .bl-nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            margin-bottom: 4px;
            border-radius: 10px;
            text-decoration: none;
            color: #94A3B8;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .bl-nav-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.85;
        }

        .bl-nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #F8FAFC;
        }

        .bl-nav-link.is-active {
            background: linear-gradient(90deg, rgba(190, 18, 60, 0.95), rgba(159, 18, 57, 0.9));
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(190, 18, 60, 0.28);
        }

        .bl-nav-link.is-active svg {
            opacity: 1;
        }

        .bl-sidebar-footer {
            padding: 14px;
            border-top: 1px solid #0F172A;
            background: rgba(15, 23, 42, 0.55);
        }

        .bl-user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .bl-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #1E293B;
            border: 1px solid #334155;
            color: #F8FAFC;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .bl-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #F8FAFC;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 165px;
        }

        .bl-user-role {
            font-size: 11px;
            color: #94A3B8;
        }

        .bl-logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid #1E293B;
            background: #0F172A;
            color: #CBD5E1;
            font-size: 12.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .bl-logout-btn:hover {
            background: #BE123C;
            border-color: #E11D48;
            color: #FFFFFF;
        }

        /* Main Area */
        .bl-main {
            flex: 1;
            margin-left: 264px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .bl-topbar {
            height: 68px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #E2E8F0;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .bl-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .bl-menu-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #0F172A;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .bl-breadcrumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #64748B;
            font-weight: 500;
        }

        .bl-breadcrumbs strong {
            color: #0F172A;
            font-weight: 700;
        }

        .bl-topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
        }

        .bl-clock-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
        }

        .bl-notif-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 11px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .bl-notif-btn:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
            color: #BE123C;
        }

        .bl-notif-dropdown {
            display: none;
            position: absolute;
            top: 50px;
            right: 0;
            width: 340px;
            max-width: calc(100vw - 32px);
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 20px 40px -12px rgba(15, 23, 42, 0.22);
            overflow: hidden;
            z-index: 50;
        }

        .bl-notif-dropdown.is-open {
            display: block;
        }

        .bl-notif-head {
            padding: 13px 16px;
            border-bottom: 1px solid #E2E8F0;
            background: #F8FAFC;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 800;
            color: #0F172A;
        }

        .bl-content {
            padding: 28px;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .bl-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.6);
            z-index: 35;
        }

        @media (max-width: 1024px) {
            .bl-sidebar {
                transform: translateX(-100%);
            }
            .bl-sidebar.is-open {
                transform: translateX(0);
            }
            .bl-sidebar-overlay.is-open {
                display: block;
            }
            .bl-main {
                margin-left: 0;
            }
            .bl-menu-toggle {
                display: inline-flex;
            }
            .bl-topbar {
                padding: 0 16px;
            }
            .bl-content {
                padding: 18px 16px;
            }
            .bl-clock-pill {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $authUser = Auth::user();
        $displayName = 'Medical Staff';
        if ($authUser) {
            $combined = trim(($authUser->first_name ?? '') . ' ' . ($authUser->last_name ?? ''));
            $displayName = $combined !== '' ? $combined : ($authUser->name ?? $authUser->email);
        }
        $nameParts = preg_split('/\s+/', $displayName);
        $initials = strtoupper(substr($nameParts[0] ?? 'B', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
        $roleLabel = match ($authUser->role ?? '') {
            'admin'    => 'System Administrator',
            'hospital' => 'Hospital Command Staff',
            'rider'    => 'Dispatch Rider',
            default    => 'Portal Member',
        };
    @endphp

    <div class="bl-shell">
        <div id="sidebarOverlay" class="bl-sidebar-overlay" onclick="toggleSidebar(false)"></div>

        <!-- Dark Clinical Sidebar -->
        <aside id="appSidebar" class="bl-sidebar">
            <a href="{{ url('/dashboard') }}" class="bl-brand">
                <div class="bl-brand-mark">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Zm0 15.75a3.75 3.75 0 0 1-3.75-3.75.75.75 0 0 1 1.5 0A2.25 2.25 0 0 0 12 16.5a.75.75 0 0 1 0 1.5Z"/>
                    </svg>
                </div>
                <div>
                    <div class="bl-brand-name">BloodLink</div>
                    <div class="bl-brand-sub">Valencia City Grid</div>
                </div>
            </a>

            <nav class="bl-nav-section">
                <div class="bl-nav-label">Operations</div>

                <a href="{{ url('/dashboard') }}" class="bl-nav-link {{ request()->is('dashboard') ? 'is-active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                    </svg>
                    <span>Command Center</span>
                </a>

                <a href="{{ url('/queue') }}" class="bl-nav-link {{ request()->is('queue') ? 'is-active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                    <span>Priority Queue</span>
                </a>

                <a href="{{ url('/inventory') }}" class="bl-nav-link {{ request()->is('inventory') ? 'is-active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                    <span>Blood Inventory</span>
                </a>

                <a href="{{ url('/tracking') }}" class="bl-nav-link {{ request()->is('tracking') ? 'is-active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                    <span>Live Tracking</span>
                </a>

                @if($authUser && $authUser->role === 'admin')
                    <div class="bl-nav-label" style="margin-top: 16px;">Governance</div>

                    <a href="{{ url('/admin') }}" class="bl-nav-link {{ request()->is('admin') ? 'is-active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                        </svg>
                        <span>System Admin</span>
                    </a>

                    <a href="{{ url('/rider/dashboard') }}" class="bl-nav-link {{ request()->is('rider/*') ? 'is-active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                        </svg>
                        <span>Rider Console</span>
                    </a>
                @endif
            </nav>

            <!-- Staff Profile & Logout -->
            <div class="bl-sidebar-footer">
                <div class="bl-user-box">
                    <div class="bl-avatar">{{ $initials }}</div>
                    <div style="min-width: 0;">
                        <div class="bl-user-name">{{ $displayName }}</div>
                        <div class="bl-user-role">{{ $roleLabel }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="bl-logout-btn">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="bl-main">
            <header class="bl-topbar">
                <div class="bl-topbar-left">
                    <button type="button" class="bl-menu-toggle" onclick="toggleSidebar(true)" aria-label="Open menu">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                    <div class="bl-breadcrumbs">
                        <span>BloodLink</span>
                        <span style="color: #CBD5E1;">/</span>
                        <strong>@yield('breadcrumbs', 'Dashboard')</strong>
                    </div>
                </div>

                <div class="bl-topbar-right">
                    <div class="bl-clock-pill">
                        <span style="width: 7px; height: 7px; border-radius: 999px; background: #10B981;"></span>
                        <span id="topBarClock">--:--:--</span>
                    </div>

                    <button type="button" class="bl-notif-btn" id="notifBellBtn" onclick="toggleNotifications()" aria-label="Notifications">
                        <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                        </svg>
                    </button>

                    <div id="notifDropdown" class="bl-notif-dropdown">
                        <div class="bl-notif-head">
                            <span>Live System Alerts</span>
                            <span style="font-size: 11px; color: #64748B; font-weight: 600;">Real-Time</span>
                        </div>
                        <div id="notification-menu-list" style="max-height: 320px; overflow-y: auto;">
                            <div id="empty-notif-state" style="padding: 28px 16px; text-align: center; font-size: 12.5px; color: #64748B;">
                                No new emergency or appointment alerts yet.
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="bl-content">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function updateTopBarClock() {
            const el = document.getElementById('topBarClock');
            if (el) {
                el.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            }
        }
        updateTopBarClock();
        setInterval(updateTopBarClock, 1000);

        function toggleSidebar(open) {
            document.getElementById('appSidebar').classList.toggle('is-open', open);
            document.getElementById('sidebarOverlay').classList.toggle('is-open', open);
        }

        function toggleNotifications() {
            document.getElementById('notifDropdown').classList.toggle('is-open');
        }

        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('notifDropdown');
            const bell = document.getElementById('notifBellBtn');
            if (dropdown && bell && !dropdown.contains(e.target) && !bell.contains(e.target)) {
                dropdown.classList.remove('is-open');
            }
        });
    </script>
</body>
</html>
