@extends('layouts.app')

@section('title', 'Blood Inventory')
@section('breadcrumbs', 'Inventory Management')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bloodlink-ui.css') }}">

<div class="bl-wrap">
    <div class="bl-page-header">
        <div>
            <div class="bl-eyebrow">
                <span class="bl-eyebrow-dot"></span>
                Facility Blood Banks
            </div>
            <h2 class="bl-title">Blood Inventory Management</h2>
            <p class="bl-subtitle">Monitor and adjust real-time blood bag counts across all {{ $hospitals->count() }} Valencia City facilities.</p>
        </div>
        <div class="bl-header-actions">
            <button type="button" class="bl-btn bl-btn-blood" onclick="window.location.reload()">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                Refresh Matrix
            </button>
        </div>
    </div>

    <div id="alert-container" class="bl-alert bl-alert-success" style="display: none;"></div>

    <!-- Search & Status Filter Bar -->
    <div class="bl-card">
        <div class="bl-toolbar" style="border-bottom: none; border-radius: 16px;">
            <div class="bl-field" style="flex: 2; min-width: 220px;">
                <label class="bl-label" for="invHospitalSearch">Search Facility</label>
                <input type="text" id="invHospitalSearch" class="bl-input" placeholder="Filter by hospital name or address..." oninput="filterInventory()">
            </div>
            <div class="bl-field" style="flex: 1; min-width: 170px;">
                <label class="bl-label" for="invStatusFilter">Stock Level</label>
                <select id="invStatusFilter" class="bl-select" onchange="filterInventory()">
                    <option value="">All Stock Levels</option>
                    <option value="critical">Critical (0 Bags)</option>
                    <option value="low">Low Stock (1–5 Bags)</option>
                    <option value="optimal">Optimal (6+ Bags)</option>
                </select>
            </div>
            <button type="button" class="bl-btn bl-btn-outline" style="height: 41px;" onclick="resetInventoryFilters()">Reset</button>
        </div>
    </div>

    @foreach($hospitals as $hospital)
        <div class="bl-card hospital-inventory-section"
             data-hospital-search="{{ strtolower($hospital->name . ' ' . ($hospital->address ?? '') . ' ' . ($hospital->barangay ?? '')) }}">
            <div class="bl-card-header">
                <div>
                    <h3 class="bl-card-title">{{ $hospital->name }}</h3>
                    <p class="bl-card-desc">{{ $hospital->address ?? ($hospital->barangay ?? 'Valencia City, Bukidnon') }}</p>
                </div>
                <span class="bl-badge bl-badge-slate bl-mono">
                    {{ $hospital->bloodStocks->sum('bags_available') }} Total Units
                </span>
            </div>

            <div class="bl-card-body">
                <div class="bl-stock-grid">
                    @foreach($hospital->bloodStocks as $stock)
                        @php
                            $maxCapacity = 50;
                            $percentage = min(($stock->bags_available / $maxCapacity) * 100, 100);

                            if ($stock->bags_available == 0) {
                                $stateKey = 'critical';
                                $statusText = 'Critical';
                                $badgeClass = 'bl-badge-danger';
                                $barColor = '#E11D48';
                            } elseif ($stock->bags_available <= 5) {
                                $stateKey = 'low';
                                $statusText = 'Low Stock';
                                $badgeClass = 'bl-badge-warning';
                                $barColor = '#F59E0B';
                            } else {
                                $stateKey = 'optimal';
                                $statusText = 'Optimal';
                                $badgeClass = 'bl-badge-success';
                                $barColor = '#10B981';
                            }
                        @endphp

                        <div class="bl-stock-card state-{{ $stateKey }}" id="card-{{ $stock->id }}" data-state="{{ $stateKey }}">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="bl-mono" style="font-size: 20px; font-weight: 800; color: #0F172A;">{{ $stock->blood_type }}</span>
                                <span id="status-{{ $stock->id }}" class="bl-badge {{ $badgeClass }}">{{ $statusText }}</span>
                            </div>

                            <div>
                                <div style="display: flex; align-items: baseline; gap: 6px;">
                                    <span id="stock-{{ $stock->id }}" style="font-size: 28px; font-weight: 800; color: #0F172A; font-variant-numeric: tabular-nums;">{{ $stock->bags_available }}</span>
                                    <span style="font-size: 12px; color: #64748B; font-weight: 600;">bags available</span>
                                </div>
                                <div class="bl-progress-track" style="margin-top: 8px;">
                                    <div id="progress-{{ $stock->id }}" class="bl-progress-fill" style="width: {{ $percentage }}%; background: {{ $barColor }};"></div>
                                </div>
                            </div>

                            <div class="bl-stock-actions">
                                <button type="button" class="bl-step-btn" onclick="sendStockAdjustment({{ $stock->id }}, -1)">&minus;</button>
                                <button type="button" class="bl-step-btn is-add" onclick="sendStockAdjustment({{ $stock->id }}, 1)">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
    function showInventoryNotice(msg, isError = false) {
        const box = document.getElementById('alert-container');
        if (!box) return;
        box.className = isError ? 'bl-alert bl-alert-error' : 'bl-alert bl-alert-success';
        box.textContent = msg;
        box.style.display = 'flex';
        clearTimeout(window._invToastTimer);
        window._invToastTimer = setTimeout(() => { box.style.display = 'none'; }, 3000);
    }

    function sendStockAdjustment(stockId, amount) {
        const stockEl = document.getElementById('stock-' + stockId);
        const progressBar = document.getElementById('progress-' + stockId);
        const statusEl = document.getElementById('status-' + stockId);
        const cardEl = document.getElementById('card-' + stockId);

        let currentStock = parseInt(stockEl.innerText, 10) || 0;
        let newStock = Math.max(0, currentStock + amount);

        fetch("{{ route('stock.update') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                hospital_id: null,
                stock_id: stockId,
                blood_type: null,
                bags: amount
            })
        })
        .then(() => {
            stockEl.innerText = newStock;
            progressBar.style.width = Math.min((newStock / 50) * 100, 100) + '%';

            let stateKey = 'optimal', label = 'Optimal', badge = 'bl-badge bl-badge-success', color = '#10B981';
            if (newStock === 0) {
                stateKey = 'critical'; label = 'Critical'; badge = 'bl-badge bl-badge-danger'; color = '#E11D48';
            } else if (newStock <= 5) {
                stateKey = 'low'; label = 'Low Stock'; badge = 'bl-badge bl-badge-warning'; color = '#F59E0B';
            }

            progressBar.style.background = color;
            statusEl.className = badge;
            statusEl.innerText = label;
            cardEl.className = 'bl-stock-card state-' + stateKey;
            cardEl.dataset.state = stateKey;

            showInventoryNotice(`Stock updated to ${newStock} bag(s).`);
        })
        .catch(err => {
            console.error("Stock update failed:", err);
            showInventoryNotice("Unable to save inventory adjustment. Please try again.", true);
        });
    }

    function filterInventory() {
        const query = (document.getElementById('invHospitalSearch').value || '').toLowerCase().trim();
        const level = document.getElementById('invStatusFilter').value;

        document.querySelectorAll('.hospital-inventory-section').forEach(section => {
            const matchName = !query || (section.dataset.hospitalSearch || '').includes(query);
            let visibleCards = 0;

            section.querySelectorAll('.bl-stock-card').forEach(card => {
                const matchLevel = !level || card.dataset.state === level;
                card.style.display = matchLevel ? '' : 'none';
                if (matchLevel) visibleCards++;
            });

            section.style.display = (matchName && visibleCards > 0) ? '' : 'none';
        });
    }

    function resetInventoryFilters() {
        document.getElementById('invHospitalSearch').value = '';
        document.getElementById('invStatusFilter').value = '';
        filterInventory();
    }
</script>
@endsection
