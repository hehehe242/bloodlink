@extends('layouts.app')

@section('title', 'Live Shipment Tracking')
@section('breadcrumbs', 'Live Tracking')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bloodlink-ui.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="bl-wrap">
    <div class="bl-page-header">
        <div>
            <div class="bl-eyebrow">
                <span class="bl-eyebrow-dot"></span>
                Real-Time Logistics Radar
            </div>
            <h2 class="bl-title">Live Shipment Tracking</h2>
            <p class="bl-subtitle">Monitor active blood transport riders across Valencia City. Click any courier to lock camera.</p>
        </div>

        <div class="bl-header-actions">
            <span class="bl-badge bl-badge-success"><span class="bl-dot bl-dot-pulse" style="background: #10B981;"></span> Signal Active</span>
            <span class="bl-badge bl-badge-slate"><span class="bl-dot" style="background: #94A3B8;"></span> Offline / Idle</span>
            <button type="button" class="bl-btn bl-btn-outline bl-btn-sm" onclick="resetMapView()">Center Valencia City</button>
        </div>
    </div>

    <div class="bl-split" style="grid-template-columns: minmax(0, 2.2fr) minmax(300px, 1fr);">
        <div class="bl-card" style="margin-bottom: 0;">
            <div style="height: 580px; position: relative;">
                <div id="map" style="height: 100%; width: 100%; z-index: 1;"></div>
            </div>
        </div>

        <div class="bl-card" style="margin-bottom: 0;">
            <div class="bl-card-header">
                <div>
                    <h3 class="bl-card-title">Active Couriers</h3>
                    <p class="bl-card-desc">Auto-syncs every 5 seconds</p>
                </div>
                <span id="online-badge" class="bl-badge bl-badge-slate">0 Online</span>
            </div>
            <div id="dynamic-tracking-list" class="bl-track-list">
                <div class="bl-empty">Scanning database for active riders...</div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const VALENCIA_CENTER = [7.9064, 125.0870];
    var map = L.map('map').setView(VALENCIA_CENTER, 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var bloodIcon = L.divIcon({
        className: 'custom-div-icon',
        html: "<div style='background:#BE123C;width:14px;height:14px;border-radius:50%;border:3px solid #FFFFFF;box-shadow:0 0 12px rgba(190,18,60,0.65);'></div>",
        iconSize: [14, 14],
        iconAnchor: [7, 7]
    });

    var activeMarkers = {};
    const POLL_INTERVAL = 5000;

    function fetchAllLiveLocations() {
        fetch('/api/all-active-locations')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    const riders = data.data;
                    let sidebarHtml = '';
                    let trueOnlineCount = 0;

                    if (riders.length === 0) {
                        sidebarHtml = `<div class="bl-empty">No rider GPS beacons logged yet.</div>`;
                    }

                    riders.forEach(rider => {
                        const lat = parseFloat(rider.latitude);
                        const lng = parseFloat(rider.longitude);
                        const userId = rider.user_id;
                        const riderName = rider.full_name;
                        const isOnline = Boolean(rider.is_online);

                        if (isOnline) trueOnlineCount++;

                        const itemClass = isOnline ? 'is-online' : '';
                        const badgeHtml = isOnline
                            ? `<span class="bl-badge bl-badge-success"><span class="bl-dot bl-dot-pulse" style="background:#10B981;"></span>Online</span>`
                            : `<span class="bl-badge bl-badge-danger"><span class="bl-dot" style="background:#DC2626;"></span>Offline</span>`;

                        sidebarHtml += `
                            <div class="bl-track-item ${itemClass}" onclick="focusShipment(${lat}, ${lng})">
                                <div>
                                    <div style="font-weight:700;color:#0F172A;font-size:13.5px;">${riderName}</div>
                                    <div class="bl-mono" style="font-size:11px;color:#64748B;margin-top:2px;">${lat.toFixed(4)}, ${lng.toFixed(4)}</div>
                                </div>
                                <div style="text-align:right;">
                                    ${badgeHtml}
                                    <div style="font-size:11px;color:#64748B;margin-top:4px;">Focus GPS</div>
                                </div>
                            </div>`;

                        const opacity = isOnline ? 1.0 : 0.45;
                        const popupText = `<b>${riderName}</b><br>${isOnline ? 'Signal Active' : 'Offline'}`;

                        if (!activeMarkers[userId]) {
                            activeMarkers[userId] = L.marker([lat, lng], { icon: bloodIcon, opacity: opacity })
                                .addTo(map)
                                .bindPopup(popupText);
                        } else {
                            activeMarkers[userId].setLatLng([lat, lng]);
                            activeMarkers[userId].setOpacity(opacity);
                            activeMarkers[userId].setPopupContent(popupText);
                        }
                    });

                    const badge = document.getElementById('online-badge');
                    badge.className = trueOnlineCount > 0 ? 'bl-badge bl-badge-success' : 'bl-badge bl-badge-slate';
                    badge.innerText = `${trueOnlineCount} Online`;

                    document.getElementById('dynamic-tracking-list').innerHTML = sidebarHtml;
                }
            })
            .catch(err => console.error('Tracking API error:', err));
    }

    fetchAllLiveLocations();
    setInterval(fetchAllLiveLocations, POLL_INTERVAL);

    function focusShipment(lat, lng) {
        map.flyTo([lat, lng], 16, { animate: true, duration: 1.2 });
    }

    function resetMapView() {
        map.flyTo(VALENCIA_CENTER, 13, { animate: true, duration: 1.0 });
    }
</script>
@endsection
