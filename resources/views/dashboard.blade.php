@extends('layouts.app')

@section('title', 'Command Center')
@section('breadcrumbs', 'Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bloodlink-ui.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="bl-wrap">
    <div class="bl-page-header">
        <div>
            <div class="bl-eyebrow">
                <span class="bl-eyebrow-dot"></span>
                Valencia City Medical Network
            </div>
            <h2 class="bl-title">Hospital Command Center</h2>
            <p class="bl-subtitle">Live blood emergency dispatch, fleet telemetry, and aggregated inventory across Valencia City.</p>
        </div>
        <div class="bl-header-actions">
            <span class="bl-badge bl-badge-success">
                <span class="bl-dot bl-dot-pulse" style="background: #10B981;"></span>
                Live Feed Active
            </span>
        </div>
    </div>

    @if(session('global_success'))
        <div class="bl-alert bl-alert-success">{{ session('global_success') }}</div>
    @endif
    @if(session('global_error'))
        <div class="bl-alert bl-alert-error">{{ session('global_error') }}</div>
    @endif

    <!-- KPI Grid -->
    <div class="bl-kpi-grid">
        <div class="bl-kpi">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label">Pending Requests</span>
                <span class="bl-kpi-icon" style="background: #F1F5F9; color: #0F172A;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value">{{ $pendingRequestsCount ?? 0 }}</div>
            <div class="bl-kpi-foot">Across all priorities</div>
        </div>

        <div class="bl-kpi is-danger">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label" style="color: #BE123C;">Critical Alerts (P1)</span>
                <span class="bl-kpi-icon" style="background: #FFF1F2; color: #E11D48;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value" style="color: #BE123C;">{{ $criticalAlertsCount ?? 0 }}</div>
            <div class="bl-kpi-foot" style="color: #E11D48;">Immediate dispatch required</div>
        </div>

        <div class="bl-kpi">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label">Total Blood Units</span>
                <span class="bl-kpi-icon" style="background: #ECFDF5; color: #059669;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.25c-.41 0-.79.21-1.01.56C8.82 6.23 5.25 10.67 5.25 14.25a6.75 6.75 0 1 0 13.5 0c0-3.58-3.57-8.02-5.74-11.44A1.2 1.2 0 0 0 12 2.25Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value">{{ $totalBloodUnits ?? 0 }}</div>
            <div class="bl-kpi-foot" style="color: #059669;">Aggregated live stocks</div>
        </div>

        <div class="bl-kpi is-warning">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label" style="color: #B45309;">Low Stock Alerts</span>
                <span class="bl-kpi-icon" style="background: #FFFBEB; color: #D97706;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value" style="color: #B45309;">{{ $lowStockCount ?? 0 }}</div>
            <div class="bl-kpi-foot" style="color: #D97706;">Below safety threshold</div>
        </div>
    </div>

    <!-- Live Fleet Radar -->
    <div class="bl-card">
        <div class="bl-card-header">
            <div>
                <h3 class="bl-card-title">Live Fleet Radar</h3>
                <p class="bl-card-desc">Real-time GPS telemetry of active BloodLink dispatch riders across Valencia City.</p>
            </div>
            <span id="radarActiveCount" class="bl-badge bl-badge-slate">Scanning fleet...</span>
        </div>
        <div class="bl-card-body" style="padding: 16px;">
            <div id="adminMap" style="height: 380px; width: 100%; border-radius: 12px; border: 1px solid #E2E8F0; z-index: 1;"></div>
        </div>
    </div>

    <!-- Incoming Blood Inventory Form -->
    <div class="bl-card">
        <div class="bl-card-header">
            <div>
                <h3 class="bl-card-title">Add Incoming Blood Inventory Stock</h3>
                <p class="bl-card-desc">Log newly screened blood units arriving at any Valencia City partner facility.</p>
            </div>
        </div>
        <div class="bl-card-body">
            @if(session('success'))
                <div class="bl-alert bl-alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('stock.update') }}" method="POST" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
                @csrf
                <div class="bl-field" style="flex: 2; min-width: 220px;">
                    <label class="bl-label">Target Hospital</label>
                    <select name="hospital_id" required class="bl-select">
                        <option value="" disabled selected>Select facility...</option>
                        @foreach($hospitals as $hospital)
                            <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="bl-field" style="flex: 1; min-width: 130px;">
                    <label class="bl-label">Blood Type</label>
                    <select name="blood_type" required class="bl-select">
                        <option value="" disabled selected>Select type...</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="bl-field" style="flex: 1; min-width: 120px;">
                    <label class="bl-label">Quantity (Bags)</label>
                    <input type="number" name="bags" required min="-50" max="100" placeholder="e.g. 5" class="bl-input">
                </div>

                <button type="submit" class="bl-btn bl-btn-blood" style="height: 41px;">
                    Update Inventory
                </button>
            </form>
        </div>
    </div>

    <!-- Live Request Feed + Critical Watchlist -->
    <div class="bl-split">
        <div id="live-feed-section" class="bl-card" style="margin-bottom: 0;">
            <div class="bl-card-header">
                <div>
                    <h3 class="bl-card-title">Live Request Feed</h3>
                    <p class="bl-card-desc">Emergency SOS dispatches automatically deduct matching hospital inventory.</p>
                </div>
            </div>
            <div class="bl-table-wrap">
                <table class="bl-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Request ID</th>
                            <th>Patient &amp; Facility</th>
                            <th style="text-align: right;">Status / Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\EmergencyRequest::latest()->get() as $request)
                            @php
                                $isCritical = strtoupper($request->priority) === 'CRITICAL';
                                $reqBadge = match(strtolower((string) $request->status)) {
                                    'delivered', 'completed' => 'bl-badge-success',
                                    'in transit'             => 'bl-badge-warning',
                                    'dispatched'             => 'bl-badge-info',
                                    default                  => 'bl-badge-slate',
                                };
                            @endphp
                            <tr>
                                <td style="font-size: 12.5px; color: #64748B; white-space: nowrap;">
                                    {{ $request->created_at ? $request->created_at->diffForHumans() : 'Just now' }}
                                </td>
                                <td style="white-space: nowrap;">
                                    <div class="bl-mono" style="font-weight: 700; color: #0F172A;">REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <span class="bl-badge {{ $isCritical ? 'bl-badge-danger' : 'bl-badge-slate' }}" style="margin-top: 4px; font-size: 10px; padding: 2px 7px;">
                                        @if($isCritical)<span class="bl-dot bl-dot-pulse" style="background: #DC2626;"></span>@endif
                                        {{ strtoupper($request->priority) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: #0F172A;">{{ $request->patient_name }}</div>
                                    <div style="margin-top: 4px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        <span class="bl-badge bl-badge-blood">{{ $request->blood_type }}</span>
                                        <span style="font-size: 12px; font-weight: 600; color: #475569;">{{ $request->units_needed }} Bag(s)</span>
                                    </div>
                                    <div style="font-size: 12px; color: #64748B; margin-top: 4px;">
                                        {{ $request->hospital_name ?: 'Unassigned Hospital' }}
                                        @if(!empty($request->delivery_address))
                                            &bull; {{ $request->delivery_address }}
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    @if($request->status === 'Pending')
                                        <form action="/admin/emergency/{{ $request->id }}/dispatch" method="POST" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="bl-btn bl-btn-blood bl-btn-sm">
                                                Dispatch Rescue
                                            </button>
                                        </form>
                                    @else
                                        <span class="bl-badge {{ $reqBadge }}">{{ $request->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="bl-empty">No active emergency requests in the dispatch queue.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bl-card" style="margin-bottom: 0;">
            <div class="bl-card-header">
                <div>
                    <h3 class="bl-card-title">Critical Watchlist</h3>
                    <p class="bl-card-desc">Lowest inventory items across facilities.</p>
                </div>
            </div>
            <div class="bl-card-body">
                @forelse($criticalStocks as $stock)
                    <div style="margin-bottom: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 6px;">
                            <div>
                                <span class="bl-badge bl-badge-blood">{{ $stock->blood_type }}</span>
                                <div style="font-size: 12px; color: #64748B; margin-top: 4px;">{{ $stock->hospital->name ?? 'Unknown Hospital' }}</div>
                            </div>
                            <span style="font-size: 12.5px; font-weight: 800; color: #BE123C; white-space: nowrap;">
                                {{ $stock->bags_available }} Left
                            </span>
                        </div>
                        <div class="bl-progress-track">
                            <div class="bl-progress-fill" style="width: {{ min(($stock->bags_available / 20) * 100, 100) }}%; background: #E11D48;"></div>
                        </div>
                    </div>
                @empty
                    <div class="bl-empty" style="padding: 28px 10px;">All blood stock levels are currently above critical thresholds.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Scheduled Donor Appointments -->
    <div class="bl-card">
        <div class="bl-card-header">
            <div>
                <h3 class="bl-card-title">Scheduled Donor Appointments</h3>
                <p class="bl-card-desc">Review and verify upcoming donor screening schedules.</p>
            </div>
        </div>
        <div class="bl-table-wrap">
            <table class="bl-table">
                <thead>
                    <tr>
                        <th>Preferred Date</th>
                        <th>Donor Full Name</th>
                        <th>Allocated Hospital Facility</th>
                        <th style="text-align: right;">Status / Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Appointment::latest()->get() as $appointment)
                        <tr>
                            <td class="bl-mono" style="font-weight: 700; color: #0F172A; font-size: 13px;">
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                            </td>
                            <td style="font-weight: 600; color: #0F172A;">{{ $appointment->donor_name }}</td>
                            <td style="color: #475569;">{{ $appointment->hospital_name ?: 'Partner Center' }}</td>
                            <td style="text-align: right;">
                                @if(in_array($appointment->status, ['Pending', 'Scheduled']))
                                    <form action="/admin/appointment/{{ $appointment->id }}/approve" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="bl-btn bl-btn-dark bl-btn-sm">
                                            Approve Allocation
                                        </button>
                                    </form>
                                @else
                                    <span class="bl-badge bl-badge-success">Verified</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="bl-empty">No donor appointments scheduled yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let knownPendingCount = {{ \App\Models\EmergencyRequest::where('status', 'Pending')->count() }};
    let knownAppointmentCount = {{ \App\Models\Appointment::whereIn('status', ['Pending', 'Scheduled'])->count() }};

    window.onload = function() {
        if (sessionStorage.getItem('scrollToFeed') === 'true') {
            sessionStorage.removeItem('scrollToFeed');
            const targetElement = document.getElementById('live-feed-section');
            if (targetElement) targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    function scanForDashboardUpdates() {
        fetch('/api/emergency/pending')
            .then(r => r.json())
            .then(data => {
                if (data.pending_count > knownPendingCount) {
                    triggerAlertToast("New Emergency SOS Received!", "emergency");
                }
                knownPendingCount = data.pending_count;
            })
            .catch(err => console.error('SOS poll error:', err));

        fetch('/api/appointments/pending-count')
            .then(r => r.json())
            .then(data => {
                if (data.pending_appointments_count > knownAppointmentCount) {
                    triggerAlertToast("New Donation Appointment Scheduled!", "appointment");
                }
                knownAppointmentCount = data.pending_appointments_count;
            })
            .catch(err => console.error('Appointments poll error:', err));
    }

    function triggerAlertToast(message, type) {
        let audio = new Audio('https://actions.google.com/sounds/v1/ui/beep_short.ogg');
        let playPromise = audio.play();
        if (playPromise !== undefined) playPromise.catch(() => {});

        let dropdownList = document.getElementById('notification-menu-list');
        if (dropdownList) {
            let emptyState = document.getElementById('empty-notif-state');
            if (emptyState) emptyState.remove();
            let icon = type === 'emergency' ? 'SOS' : 'APT';
            let iconBg = type === 'emergency' ? '#FFF1F2' : '#EFF6FF';
            let iconColor = type === 'emergency' ? '#BE123C' : '#1D4ED8';
            dropdownList.innerHTML = `
                <div style="display:flex;align-items:center;padding:12px 16px;border-bottom:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;" onclick="document.getElementById('live-feed-section').scrollIntoView({behavior:'smooth'});">
                    <div style="width:40px;height:40px;border-radius:10px;background:${iconBg};color:${iconColor};display:flex;align-items:center;justify-content:center;margin-right:12px;font-size:11px;font-weight:800;flex-shrink:0;">${icon}</div>
                    <div style="flex-grow:1;">
                        <div style="color:#0F172A;font-size:13px;"><strong>System Alert:</strong> ${message}</div>
                        <div style="color:#BE123C;font-size:11px;font-weight:700;">Just now</div>
                    </div>
                </div>` + dropdownList.innerHTML;
        }

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 10000,
            timerProgressBar: true,
            background: '#FFFFFF',
            color: '#0F172A',
            iconColor: type === 'emergency' ? '#BE123C' : '#1D4ED8',
            showCloseButton: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
                toast.addEventListener('click', () => {
                    sessionStorage.setItem('scrollToFeed', 'true');
                    window.location.reload();
                });
            }
        });

        Toast.fire({
            icon: type === 'emergency' ? 'warning' : 'info',
            title: message,
            text: 'Click to jump to live feed.'
        });
    }

    setInterval(scanForDashboardUpdates, 3000);

    // Admin Live Leaflet Radar
    var adminMap = L.map('adminMap').setView([7.9064, 125.0937], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(adminMap);

    var riderMarkers = {};
    var riderIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/1986/1986937.png',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -32]
    });

    function fetchLiveRiders() {
        fetch('/api/all-active-locations')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    let onlineCount = 0;
                    data.data.forEach(rider => {
                        if (rider.is_online) onlineCount++;
                        let opacity = rider.is_online ? 1.0 : 0.45;
                        let statusText = rider.is_online ? 'ONLINE' : 'OFFLINE';

                        if (riderMarkers[rider.user_id]) {
                            riderMarkers[rider.user_id].setLatLng([rider.latitude, rider.longitude]);
                            riderMarkers[rider.user_id].setOpacity(opacity);
                            riderMarkers[rider.user_id].setPopupContent(`<b>${rider.full_name}</b><br>${statusText}`);
                        } else {
                            riderMarkers[rider.user_id] = L.marker([rider.latitude, rider.longitude], { icon: riderIcon, opacity: opacity })
                                .addTo(adminMap)
                                .bindPopup(`<b>${rider.full_name}</b><br>${statusText}`);
                        }
                    });
                    const badge = document.getElementById('radarActiveCount');
                    if (badge) {
                        badge.className = onlineCount > 0 ? 'bl-badge bl-badge-success' : 'bl-badge bl-badge-slate';
                        badge.innerHTML = `<span class="bl-dot ${onlineCount > 0 ? 'bl-dot-pulse' : ''}" style="background:${onlineCount > 0 ? '#10B981' : '#94A3B8'};"></span> ${onlineCount} Rider(s) Online`;
                    }
                }
            })
            .catch(err => console.error('Fleet fetch error:', err));
    }

    setInterval(fetchLiveRiders, 3000);
    fetchLiveRiders();
</script>
@endsection
