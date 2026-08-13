@extends('layouts.app')

@section('title', 'Multi-Index Search Engine — LexVault')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900 brand-font">Multi-Index Search Engine</h1>
        <p class="text-sm text-slate-500">Query relational legal archives instantly by keywords or structural column fields</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Search Case Records</label>
                <input type="text" id="search-keyword" placeholder="Enter keyword, judge name, case reference..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-amber-500 focus:bg-white transition" />
            </div>
            <button onclick="executeSearch()" class="bg-slate-900 text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-slate-800 transition shadow-sm">
                Execute Query
            </button>
        </div>
    </div>

    <div id="results-card" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden hidden">
        <div class="p-4 bg-slate-50 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 brand-font">Matching Entity Registries</h3>
        </div>
        <div class="p-4" id="search-results-output"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function executeSearch() {
        const keyword = document.getElementById('search-keyword').value.trim();
        if (!keyword) return;

        try {
            const res = await fetch(`/api/cases/search/${encodeURIComponent(keyword)}`);
            const data = await res.json();
            
            const resultsCard = document.getElementById('results-card');
            const outputNode = document.getElementById('search-results-output');
            
            resultsCard.classList.remove('hidden');
            
            if (data.length === 0) {
                outputNode.innerHTML = `<p class="text-sm text-slate-500 text-center py-4">No matching records found for "${keyword}".</p>`;
                return;
            }

            outputNode.innerHTML = data.map(caseRow => `
                <a href="/case-records" class="block">
                    <div class="p-4 border border-slate-100 rounded-xl mb-3 hover:border-amber-300 transition bg-slate-50/30">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-mono text-amber-600">${caseRow.case_number}</span>
                            <span class="text-xs bg-slate-200 px-2 py-0.5 rounded font-mono uppercase text-slate-700">${caseRow.status}</span>
                        </div>
                        <p class="text-sm text-slate-700"><span class="font-medium text-slate-500">Venue:</span> ${caseRow.court_name} | <span class="font-medium text-slate-500">Judge:</span> ${caseRow.judge_name}</p>
                        ${caseRow.file_name ? `<p class="text-xs text-slate-400 mt-2">📎 Linked Document: ${caseRow.file_name}</p>` : ''}
                        ${caseRow.extracted_text ? `<details class="mt-2">
                            <summary class="cursor-pointer text-[11px] text-slate-600 font-semibold">View document text</summary>
                            <pre class="mt-2 text-[11px] text-slate-700 bg-white border border-slate-200 rounded-lg p-3 whitespace-pre-wrap">${caseRow.extracted_text}</pre>
                        </details>` : `<p class="text-[11px] text-amber-700 mt-2 font-semibold">No extracted text available</p>`}
                        <p class="text-[11px] text-amber-700 mt-1 font-semibold">Click to open in Records</p>
                    </div>
                </a>
            `).join('');
        } catch(err) {
            console.error(err);
        }
    }
</script>
@endsection