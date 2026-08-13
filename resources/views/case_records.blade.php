@extends('layouts.app')

@section('title', 'Case Records Registry — LexVault')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900 brand-font">Case Records Registry</h1>
        <p class="text-sm text-slate-500">Historical database index containing all committed legal proceedings</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-800 brand-font">All Logged Records</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                        <th class="p-4">Case Number</th>
                        <th class="p-4">Court Venue</th>
                        <th class="p-4">Presiding Judge</th>
                        <th class="p-4">Filing Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody id="cases-table-body" class="divide-y divide-slate-100">
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit/Delete Modal -->
    <div id="case-edit-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden">
        <div class="bg-white w-full max-w-2xl mx-auto mt-20 rounded-xl shadow-2xl p-6 border border-slate-100 space-y-4">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold text-slate-900 brand-font" id="edit-modal-title">Edit Case</h3>
                    <p class="text-xs text-slate-500 mt-1">Update case details or delete the record</p>
                </div>
                <button type="button" onclick="closeCaseEditModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 py-1.5 px-3 rounded text-xs font-bold">✕ Close</button>
            </div>

            <form id="case-edit-form" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input type="hidden" id="edit-case-id" />

                <div class="flex flex-col space-y-1 md:col-span-2">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Case Number</label>
                    <input type="text" id="edit-case-number" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
                </div>

                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Court Venue</label>
                    <input type="text" id="edit-court-name" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
                </div>

                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Presiding Judge</label>
                    <input type="text" id="edit-judge-name" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
                </div>

                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</label>
                    <select id="edit-status" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50">
                        <option value="PENDING">PENDING</option>
                        <option value="APPROVED">APPROVED</option>
                        <option value="REJECTED">REJECTED</option>
                    </select>
                </div>

                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Case Type</label>
                    <input type="text" id="edit-case-type" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
                </div>

                <div class="flex flex-col space-y-1 md:col-span-2">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Filing Date</label>
                    <input type="date" id="edit-filing-date" class="border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-amber-500 bg-slate-50/50" />
                </div>

                <div class="md:col-span-2 flex gap-2 pt-2">
                    <button type="button" onclick="deleteCase()" class="flex-1 bg-rose-50 hover:bg-rose-100 text-rose-700 py-2 rounded text-xs font-bold">Delete</button>
                    <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white py-2 rounded text-xs font-bold">Save Changes</button>
                </div>

                <div id="case-edit-error" class="hidden md:col-span-2 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-lg p-2"></div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openCaseEditModal(item) {
        document.getElementById('edit-case-id').value = item.id;
        document.getElementById('edit-case-number').value = item.case_number ?? '';
        document.getElementById('edit-court-name').value = item.court_name ?? '';
        document.getElementById('edit-judge-name').value = item.judge_name ?? '';
        document.getElementById('edit-status').value = item.status ?? 'PENDING';
        document.getElementById('edit-case-type').value = item.case_type ?? '';
        document.getElementById('edit-filing-date').value = item.filing_date ?? '';

        document.getElementById('case-edit-error').classList.add('hidden');
        document.getElementById('case-edit-error').textContent = '';

        document.getElementById('case-edit-modal').classList.remove('hidden');
    }

    function closeCaseEditModal() {
        document.getElementById('case-edit-modal').classList.add('hidden');
    }

    async function deleteCase() {
        const id = document.getElementById('edit-case-id').value;
        const token = localStorage.getItem('token');
        if (!id) return;

        const ok = confirm('Delete this case? This cannot be undone.');
        if (!ok) return;

        try {
            const res = await fetch('/api/cases', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ id })
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.message || 'Delete failed');

            closeCaseEditModal();
            await fetchAllCases();
        } catch (err) {
            const errorBox = document.getElementById('case-edit-error');
            errorBox.textContent = err.message;
            errorBox.classList.remove('hidden');
        }
    }

    document.getElementById('case-edit-form').addEventListener('submit', async (e) => {
        e.preventDefault();

        const token = localStorage.getItem('token');
        const id = document.getElementById('edit-case-id').value;
        const errorBox = document.getElementById('case-edit-error');

        const payload = {
            id,
            case_number: document.getElementById('edit-case-number').value.trim(),
            court_name: document.getElementById('edit-court-name').value.trim(),
            judge_name: document.getElementById('edit-judge-name').value.trim(),
            status: document.getElementById('edit-status').value,
            case_type: document.getElementById('edit-case-type').value.trim(),
            filing_date: document.getElementById('edit-filing-date').value || null
        };

        errorBox.classList.add('hidden');
        errorBox.textContent = '';

        try {
            const res = await fetch('/api/cases', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.message || 'Update failed');

            closeCaseEditModal();
            await fetchAllCases();
        } catch (err) {
            errorBox.textContent = err.message;
            errorBox.classList.remove('hidden');
        }
    });

    async function fetchAllCases() {
        try {
            const res = await fetch('/api/cases/all');
            const data = await res.json();
            const tbody = document.getElementById('cases-table-body');

            tbody.innerHTML = data.map(item => `
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-4 font-semibold text-mono text-amber-600">${item.case_number}</td>
                    <td class="p-4 text-slate-700">${item.court_name ?? ''}</td>
                    <td class="p-4 text-slate-700">Hon. ${item.judge_name ?? ''}</td>
                    <td class="p-4 text-slate-500 text-mono">${item.filing_date || 'N/A'}</td>
                    <td class="p-4">
                        ${(() => {
                            const s = (item.status || '').toString().toUpperCase();
                            if (s === 'APPROVED') {
                                return `<span class="px-2.5 py-1 rounded-full text-xs font-semibold tracking-wide bg-emerald-100 text-emerald-800 uppercase">${item.status ?? ''}</span>`;
                            }
                            if (s === 'REJECTED') {
                                return `<span class="px-2.5 py-1 rounded-full text-xs font-semibold tracking-wide bg-rose-100 text-rose-800 uppercase">${item.status ?? ''}</span>`;
                            }
                            // default PENDING
                            return `<span class="px-2.5 py-1 rounded-full text-xs font-semibold tracking-wide bg-amber-100 text-amber-800 uppercase">${item.status ?? ''}</span>`;
                        })()}
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <button type="button" class="text-xs bg-slate-900 text-white px-3 py-1.5 rounded hover:bg-slate-800" onclick='openCaseEditModal(${JSON.stringify(item).replace(/'/g, "&#39;")})'>Edit</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        } catch (err) {
            console.error('Failed fetching database row records', err);
        }
    }

    window.addEventListener('DOMContentLoaded', fetchAllCases);
</script>
@endsection

