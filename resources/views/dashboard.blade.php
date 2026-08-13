@extends('layouts.app')

@section('title', 'Dashboard Analytics — LexVault')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 brand-font">System Analytics</h1>
            <p class="text-sm text-slate-500">Live system performance indicators and entity maps</p>
        </div>
        <div class="flex gap-3">
            <a href="/document-upload" class="bg-amber-500 text-slate-950 px-4 py-2 rounded-lg font-semibold hover:bg-amber-400 transition text-sm shadow-sm">
                + Ingest New Document
            </a>
            <button type="button" onclick="openAddCaseModal()" class="bg-slate-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-800 transition text-sm shadow-sm">
                + Add Case
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Cases</div>
            <div class="text-2xl font-bold text-slate-900 mt-1" id="stat-total">0</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm border-l-4 border-amber-500">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Audit</div>
            <div class="text-2xl font-bold text-amber-600 mt-1" id="stat-pending">0</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm border-l-4 border-emerald-500">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Approved Profiles</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1" id="stat-approved">0</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm border-l-4 border-rose-500">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rejected Archives</div>
            <div class="text-2xl font-bold text-rose-600 mt-1" id="stat-rejected">0</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Presiding Judges</div>
            <div class="text-2xl font-bold text-slate-800 mt-1" id="stat-judges">0</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Court Venues</div>
            <div class="text-2xl font-bold text-slate-800 mt-1" id="stat-courts">0</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm lg:col-span-2 flex flex-col justify-between">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-900 brand-font">Case Intake Tracking Trend Lines</h3>
                <p class="text-xs text-slate-400">Monthly statistical analysis metrics registry loop visualization</p>
            </div>
            <div class="h-64 relative">
                <canvas id="trendsChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col space-y-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900 brand-font">Recent Security Footprints</h3>
                <p class="text-xs text-slate-400">Immutable operations log verification streams</p>
            </div>
            <div class="space-y-3 overflow-y-auto text-xs max-h-64">
                <div class="p-2 border rounded bg-slate-50 flex items-center justify-between">
                    <span>📄 Ingested Document Map</span>
                    <span class="text-mono text-slate-400">Just now</span>
                </div>
                <div class="p-2 border rounded bg-slate-50 flex items-center justify-between">
                    <span>🔒 Active Role Verification Guard</span>
                    <span class="text-mono text-slate-400">14m ago</span>
                </div>
                <div class="p-2 border rounded bg-slate-50 flex items-center justify-between">
                    <span>⚡ OCR Matrix Index Synchronized</span>
                    <span class="text-mono text-slate-400">1h ago</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Case Modal -->
<div id="add-case-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden">
    <div class="bg-white w-full max-w-2xl mx-auto mt-20 rounded-xl shadow-2xl p-6 border border-slate-100">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-xl font-bold text-slate-900 brand-font">Add New Case</h3>
                <p class="text-xs text-slate-500 mt-1">Create case profile</p>
            </div>
            <button type="button" onclick="closeAddCaseModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 py-1.5 px-3 rounded text-xs font-bold">✕ Close</button>
        </div>

        <form id="add-case-form" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="flex flex-col space-y-1">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Case Number</label>
                <input type="text" id="add-case-number" required placeholder="e.g., HC/CR/0042/2019" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
            </div>
            <div class="flex flex-col space-y-1">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Court Venue</label>
                <input type="text" id="add-case-court" required placeholder="Court Jurisdiction Location" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
            </div>
            <div class="flex flex-col space-y-1">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Presiding Judge</label>
                <input type="text" id="add-case-judge" required placeholder="Presiding Judge" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
            </div>
            <div class="flex flex-col space-y-1">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</label>
                <select id="add-case-status" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50">
                    <option value="PENDING" selected>PENDING</option>
                    <option value="APPROVED">APPROVED</option>
                    <option value="REJECTED">REJECTED</option>
                </select>
            </div>
            <div class="flex flex-col space-y-1 md:col-span-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Case Type (optional)</label>
                <input type="text" id="add-case-type" placeholder="Civil / Criminal / Commercial" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
            </div>
            <div class="flex flex-col space-y-1 md:col-span-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Filing Date (optional)</label>
                <input type="date" id="add-case-filing-date" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
            </div>

            <div class="md:col-span-2 flex gap-2 pt-2">
                <button type="button" onclick="closeAddCaseModal()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded text-xs font-bold">Cancel</button>
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white py-2 rounded text-xs font-bold">Create Case</button>
            </div>
        </form>

        <div id="add-case-form-error" class="hidden mt-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-lg p-2"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddCaseModal() {
        document.getElementById('add-case-modal').classList.remove('hidden');
    }
    function closeAddCaseModal() {
        document.getElementById('add-case-modal').classList.add('hidden');
        const errorBox = document.getElementById('add-case-form-error');
        if (errorBox) {
            errorBox.classList.add('hidden');
            errorBox.textContent = '';
        }
    }

    document.getElementById('add-case-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const token = localStorage.getItem('token');
        const errorBox = document.getElementById('add-case-form-error');

        try {
            errorBox.classList.add('hidden');
            errorBox.textContent = '';

            const res = await fetch('/api/cases', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    case_number: document.getElementById('add-case-number').value.trim(),
                    court_name: document.getElementById('add-case-court').value.trim(),
                    judge_name: document.getElementById('add-case-judge').value.trim(),
                    status: document.getElementById('add-case-status').value,
                    case_type: document.getElementById('add-case-type').value.trim() || null,
                    filing_date: document.getElementById('add-case-filing-date').value || null
                })
            });

            const data = await res.json();
            if (!res.ok) {
                errorBox.textContent = data.message || 'Failed to create case.';
                errorBox.classList.remove('hidden');
                return;
            }

            closeAddCaseModal();
            window.location.href = '/case-records';
        } catch (err) {
            console.error(err);
            errorBox.textContent = 'Network error while creating case.';
            errorBox.classList.remove('hidden');
        }
    });

    async function loadDashboardMetrics() {
        try {
            const res = await fetch('/api/dashboard/analytics', {
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
            });
            if (!res.ok) throw new Error('Failed to load dashboard metrics');
            const data = await res.json();

            document.getElementById('stat-total').innerText = data.total_cases;
            document.getElementById('stat-pending').innerText = data.pending_cases;
            document.getElementById('stat-approved').innerText = data.approved_cases;
            document.getElementById('stat-rejected').innerText = data.rejected_cases;
            document.getElementById('stat-judges').innerText = data.judges_count;
            document.getElementById('stat-courts').innerText = data.courts_count;

            const ctx = document.getElementById('trendsChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.trends.labels,
                    datasets: [{
                        label: 'Cases Managed',
                        data: data.trends.data,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.05)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        } catch (err) {
            console.error(err);
        }
    }

    window.addEventListener('DOMContentLoaded', loadDashboardMetrics);
</script>
@endsection

