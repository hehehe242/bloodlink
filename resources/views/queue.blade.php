@extends('layouts.app')

@section('title', 'Priority Queue')
@section('breadcrumbs', 'Priority Queue')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bloodlink-ui.css') }}">

<div class="bl-wrap">
    <div class="bl-page-header">
        <div>
            <div class="bl-eyebrow">
                <span class="bl-eyebrow-dot"></span>
                Triage &amp; Rider Allocation
            </div>
            <h2 class="bl-title">Live Triage &amp; Request Queue</h2>
            <p class="bl-subtitle">Review pending dispatch requests and assign them directly to available Valencia City riders.</p>
        </div>
        <div class="bl-header-actions">
            <span class="bl-badge bl-badge-warning">
                {{ $dispatchRequests->count() }} Pending Review
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bl-alert bl-alert-success">{{ session('success') }}</div>
    @endif

    <div class="bl-card">
        <div class="bl-toolbar">
            <div class="bl-field" style="flex: 2; min-width: 220px;">
                <label class="bl-label" for="queueSearchInput">Search Request or Patient</label>
                <input type="text" id="queueSearchInput" class="bl-input" placeholder="Search REQ-0001 or patient name..." oninput="filterQueue()">
            </div>
            <div class="bl-field" style="flex: 1; min-width: 150px;">
                <label class="bl-label" for="queueBloodFilter">Blood Type</label>
                <select id="queueBloodFilter" class="bl-select" onchange="filterQueue()">
                    <option value="">All Blood Types</option>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                        <option value="{{ $bt }}">{{ $bt }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="bl-btn bl-btn-outline" style="height: 41px;" onclick="resetQueueFilters()">Reset</button>
        </div>

        <div class="bl-table-wrap">
            <table class="bl-table">
                <thead>
                    <tr>
                        <th>Time Elapsed</th>
                        <th>Request ID</th>
                        <th>Required Blood</th>
                        <th>Priority Level</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dispatchRequests as $request)
                        @php
                            $patientFull = trim(($request->user->first_name ?? '') . ' ' . ($request->user->last_name ?? ''));
                            if ($patientFull === '') { $patientFull = 'Unknown Patient'; }
                            $reqCode = 'REQ-' . str_pad($request->id, 4, '0', STR_PAD_LEFT);
                        @endphp
                        <tr class="queue-row"
                            data-search="{{ strtolower($reqCode . ' ' . $patientFull) }}"
                            data-blood="{{ $request->blood_type }}">
                            <td style="font-weight: 700; color: #BE123C; white-space: nowrap;">
                                {{ $request->created_at ? $request->created_at->diffForHumans() : 'Just now' }}
                            </td>
                            <td class="bl-mono" style="font-weight: 700; color: #0F172A;">
                                {{ $reqCode }}
                                <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 500; color: #64748B;">
                                    {{ $patientFull }}
                                </div>
                            </td>
                            <td>
                                <span class="bl-badge bl-badge-blood">{{ $request->blood_type }}</span>
                                <span style="margin-left: 6px; font-size: 12.5px; color: #475569; font-weight: 600;">{{ $request->quantity }} Units</span>
                            </td>
                            <td>
                                <span class="bl-badge bl-badge-warning">
                                    <span class="bl-dot" style="background: #F59E0B;"></span>
                                    Priority 2 &bull; Urgent
                                </span>
                            </td>
                            <td>
                                <span class="bl-badge bl-badge-slate">
                                    <span class="bl-dot bl-dot-pulse" style="background: #F59E0B;"></span>
                                    {{ $request->status }} Review
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button"
                                        class="bl-btn bl-btn-blood bl-btn-sm"
                                        onclick="openModal('{{ $request->id }}', '{{ $request->blood_type }}', '{{ $request->quantity }}', '{{ addslashes($patientFull) }}')">
                                    Process &amp; Assign
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="bl-empty">No pending dispatch requests in the triage queue.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Processing & Rider Assignment Modal -->
<div id="processingModal" class="bl-modal-backdrop" onclick="if(event.target === this) closeModal()">
    <div class="bl-modal-card" style="max-width: 520px;">
        <div class="bl-modal-head">
            <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #0F172A;">
                Process Dispatch <span id="modalReqId" class="bl-mono" style="color: #BE123C;">#REQ-XXXX</span>
            </h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; font-size: 22px; color: #64748B; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form action="{{ route('queue.dispatch') }}" method="POST" style="margin: 0;">
            @csrf
            <input type="hidden" name="request_id" id="formRequestId" value="">

            <div class="bl-modal-body" style="display: flex; flex-direction: column; gap: 16px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span class="bl-label">Patient &amp; Clinical Brief</span>
                        <span class="bl-badge bl-badge-warning" style="font-size: 10px;">UNMASKED</span>
                    </div>
                    <div style="font-size: 13.5px; color: #334155; display: flex; flex-direction: column; gap: 4px;">
                        <div><strong>Patient:</strong> <span id="modalPatientName">Juan Dela Cruz</span></div>
                        <div><strong>Attending Physician:</strong> Dr. Santos</div>
                        <div><strong>Case:</strong> Severe Trauma / Hemorrhage</div>
                    </div>
                </div>

                <div style="background: #FFF1F2; border: 1px solid #FECDD3; border-radius: 12px; padding: 14px 16px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div class="bl-label" style="color: #BE123C;">Requested Payload</div>
                        <div id="modalBloodType" class="bl-mono" style="font-size: 16px; font-weight: 800; color: #881337; margin-top: 2px;">O- (2 Units)</div>
                    </div>
                    <span class="bl-badge bl-badge-success">Ready for Dispatch</span>
                </div>

                <div class="bl-field">
                    <label class="bl-label" for="modalRiderSelect">Assign to Available Rider</label>
                    <select name="rider_id" id="modalRiderSelect" required class="bl-select">
                        <option value="" disabled selected>Select dispatch rider...</option>
                        @if(isset($riders))
                            @foreach($riders as $rider)
                                <option value="{{ $rider->id }}">{{ $rider->first_name }} {{ $rider->last_name }} (Dispatch Rider)</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div class="bl-modal-foot">
                <button type="button" class="bl-btn bl-btn-outline" onclick="closeModal()">Cancel</button>
                <button type="submit" class="bl-btn bl-btn-success">Approve &amp; Dispatch Rider</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(reqId, bloodType, quantity, patientName) {
        let paddedId = String(reqId).padStart(4, '0');
        document.getElementById('modalReqId').innerText = '#REQ-' + paddedId;
        document.getElementById('modalBloodType').innerText = bloodType + ' (' + quantity + ' Units)';
        document.getElementById('modalPatientName').innerText = patientName;
        document.getElementById('formRequestId').value = reqId;
        document.getElementById('processingModal').classList.add('is-open');
    }

    function closeModal() {
        document.getElementById('processingModal').classList.remove('is-open');
    }

    function filterQueue() {
        const q = (document.getElementById('queueSearchInput').value || '').toLowerCase().trim();
        const bt = document.getElementById('queueBloodFilter').value;

        document.querySelectorAll('.queue-row').forEach(row => {
            const matchQ = !q || (row.dataset.search || '').includes(q);
            const matchB = !bt || row.dataset.blood === bt;
            row.style.display = (matchQ && matchB) ? '' : 'none';
        });
    }

    function resetQueueFilters() {
        document.getElementById('queueSearchInput').value = '';
        document.getElementById('queueBloodFilter').value = '';
        filterQueue();
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
@endsection
