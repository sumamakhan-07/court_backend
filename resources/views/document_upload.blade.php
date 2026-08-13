@extends('layouts.app')

@section('title', 'Document Ingestion Workspace — LexVault')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900 brand-font">Document Ingestion Hub</h1>
        <p class="text-sm text-slate-500">Secure entry terminal channel for OCR conversion streams and relational metadata indexing.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="pb-2 border-b border-slate-100 flex justify-between items-center">
                <span class="text-sm font-bold text-slate-700 tracking-wide uppercase">Ingest Structural Media Artifacts</span>
                <span class="text-[10px] bg-slate-100 text-slate-500 font-bold px-2 py-0.5 rounded tracking-wider uppercase">Active Pipeline Connection</span>
            </div>

            <div class="bg-amber-50 border border-amber-200 p-3 rounded-lg flex items-start gap-2 text-xs text-amber-800">
                <span class="mt-0.5">⚠️</span>
                <div>
                    <strong>Access Compliance Matrix Warning:</strong> All data transactions on this interface require clearance validation. Access logs record active session keys under tracking directive guidelines.
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-semibold text-slate-500 uppercase">Target Case Identifier Reference String</label>
                    <input type="text" id="upload-case-number" placeholder="e.g., HC/CR/0042/2019" class="border border-slate-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-amber-500 bg-slate-50/50 transition text-mono" />
                </div>

                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-semibold text-slate-500 uppercase">Document Legal Type Classification</label>
                    <select id="upload-doc-type" class="border border-slate-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-amber-500 bg-slate-50/50 transition">
                        <option value="">-- Choose target schema classification matching payload --</option>
                        <option value="Ruling">Judicial Ruling Document</option>
                        <option value="Petition">Petition / Memorandum Brief</option>
                        <option value="Exhibit">Evidence Exhibit Scan Asset</option>
                        <option value="Statement">Witness Statement Log</option>
                    </select>
                </div>

                <div id="drop-zone" onclick="triggerSystemFileInputSelector()" class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center bg-slate-50/50 cursor-pointer hover:bg-slate-50 hover:border-amber-500 transition group">
                    <input type="file" id="binary-payload-input" class="hidden" accept=".pdf,.jpg,.jpeg,.png" onchange="evaluateSelectedFileStream(this.files)" />
                    <div class="text-3xl mb-2 text-slate-400 group-hover:text-amber-500 transition">📥</div>
                    <p class="text-sm text-slate-600 font-medium">Click to navigate network directory storage fields or drag file items here</p>
                    <p class="text-xs text-slate-400 mt-1">Accepted matrix extensions: PDF, JPG, PNG structures · Limit threshold cap size constraint: 25MB</p>
                </div>

                <div id="file-selection-tracking-panel" class="hidden bg-slate-50 border border-slate-200 rounded-lg p-3">
                    <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400 block mb-2">Staged Processing Buffer Queues:</span>
                    <div id="file-tracking-meta-display" class="text-xs font-semibold text-mono text-slate-700 flex justify-between items-center bg-white p-2 border border-slate-100 rounded shadow-xs">
                        </div>
                </div>

                <button onclick="commitDocumentToIngestionPipeline()" class="w-full bg-slate-900 hover:bg-slate-800 text-amber-500 py-3 rounded-lg font-bold text-sm transition shadow-sm uppercase tracking-wider">
                    ⚡ Execute Ingestion Engine Pipeline &amp; OCR Loop
                </button>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-3 border-b border-slate-100 pb-2">Active System Monitoring</h3>
                <div class="space-y-4">
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs">
                        <div class="flex justify-between font-bold text-mono text-slate-700 mb-1">
                            <span>#DOC-00891</span>
                            <span class="text-amber-600 animate-pulse">Processing (62%)</span>
                        </div>
                        <p class="text-slate-400 text-[11px] mb-2 text-mono">HC_CR_0042_2019_evidence_scan.jpg</p>
                        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-amber-500 h-full w-[62%]"></div>
                        </div>
                    </div>

                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs opacity-60">
                        <div class="flex justify-between font-bold text-mono text-slate-700 mb-1">
                            <span>#DOC-00882</span>
                            <span class="text-slate-500">Pending Matrix Log</span>
                        </div>
                        <p class="text-slate-400 text-[11px] text-mono">ELC_P_0077_2017_ruling.pdf</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm text-xs space-y-2">
                <span class="font-bold text-slate-800 uppercase tracking-wide block border-b border-slate-100 pb-2">Data Processing Standards</span>
                <ul class="space-y-1.5 text-slate-500 list-disc pl-4 font-medium">
                    <li>Scan documents at a minimum resolution of 300 DPI for reliable OCR text parsing.</li>
                    <li>Ensure pages are aligned and not skewed to optimize positional text character matrix matching.</li>
                    <li>Verify match validation checksum arrays before deploying production assets.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div id="upload-transaction-success-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-xl shadow-2xl p-6 max-w-md w-full border border-slate-100 mx-4 space-y-4 animate-scaleUp">
        <div class="text-center">
            <span class="text-4xl">🎉</span>
            <h3 class="text-xl font-bold text-slate-900 mt-2 brand-font">Ingestion Complete</h3>
            <p class="text-xs text-slate-500 mt-1">Binary file arrays have been committed and written to long-term operational record indices.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs space-y-2 font-medium">
            <div class="flex justify-between border-b border-slate-100 pb-1">
                <span class="text-slate-400">Assigned Document ID:</span>
                <span id="res-modal-doc-id" class="text-slate-900 font-bold text-mono">DOC-00000</span>
            </div>
            <div class="flex justify-between border-b border-slate-100 pb-1">
                <span class="text-slate-400">Linked Case Tracking Reference:</span>
                <span id="res-modal-case-num" class="text-slate-900 font-bold text-mono">Pending</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Optical Ingest Status Matrix:</span>
                <span class="text-amber-700 font-bold uppercase tracking-wider text-[10px] bg-amber-100 px-1.5 py-0.5 rounded">Queued for Text Extraction</span>
            </div>
        </div>

        <div class="flex gap-2 pt-2">
            <a href="/case-records" class="flex-1 text-center bg-slate-900 hover:bg-slate-800 text-white py-2 rounded text-xs font-bold transition">View Records Database</a>
            <button onclick="dismissSuccessTransactionOverlay()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded text-xs font-bold transition">Process Additional Assets</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let targetedBinaryPayloadObjectFileReference = null;

    function triggerSystemFileInputSelector() {
        document.getElementById('binary-payload-input').click();
    }

    function evaluateSelectedFileStream(fileListArray) {
        if(fileListArray.length === 0) return;
        targetedBinaryPayloadObjectFileReference = fileListArray[0];

        const displayBox = document.getElementById('file-selection-tracking-panel');
        const dataRow = document.getElementById('file-tracking-meta-display');

        const calculatedMegaBytes = (targetedBinaryPayloadObjectFileReference.size / 1024 / 1024).toFixed(2);
        
        dataRow.innerHTML = `
            <span class="truncate pr-4">📄 ${targetedBinaryPayloadObjectFileReference.name}</span>
            <span class="text-slate-400 shrink-0 font-normal">${calculatedMegaBytes} MB</span>
        `;
        displayBox.classList.remove('hidden');
    }

    // Configure drop zone drag-and-drop listener mappings
    const activeZoneSurfaceElement = document.getElementById('drop-zone');
    activeZoneSurfaceElement.addEventListener('dragover', (e) => {
        e.preventDefault();
        activeZoneSurfaceElement.className = "border-2 border-dashed border-amber-500 rounded-xl p-8 text-center bg-amber-50/50 cursor-pointer transition text-sm";
    });
    activeZoneSurfaceElement.addEventListener('dragleave', () => {
        activeZoneSurfaceElement.className = "border-2 border-dashed border-slate-300 rounded-xl p-8 text-center bg-slate-50/50 cursor-pointer hover:bg-slate-50 hover:border-amber-500 transition text-sm";
    });
    activeZoneSurfaceElement.addEventListener('drop', (e) => {
        e.preventDefault();
        activeZoneSurfaceElement.className = "border-2 border-dashed border-slate-300 rounded-xl p-8 text-center bg-slate-50/50 cursor-pointer hover:bg-slate-50 hover:border-amber-500 transition text-sm";
        evaluateSelectedFileStream(e.dataTransfer.files);
    });

    async function commitDocumentToIngestionPipeline() {
        const inputCaseNum = document.getElementById('upload-case-number').value.trim();
        const inputDocType = document.getElementById('upload-doc-type').value;

        if(!inputCaseNum || !inputDocType || !targetedBinaryPayloadObjectFileReference) {
            alert("Execution Error: All parameters (Case Number, Type, and File Asset Binary) must be supplied before processing.");
            return;
        }

        // package form variables using standard browser FormData arrays
        const transmissionPayload = new FormData();
        transmissionPayload.append('case_number', inputCaseNum);
        transmissionPayload.append('doc_type', inputDocType);
        transmissionPayload.append('legal_file', targetedBinaryPayloadObjectFileReference);

        try {
            const apiResultResponse = await fetch('/api/documents/upload', {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
                body: transmissionPayload
            });

            const parsedBodyJson = await apiResultResponse.json();

            if(parsedBodyJson.success) {
                document.getElementById('res-modal-doc-id').innerText = parsedBodyJson.document_id;
                document.getElementById('res-modal-case-num').innerText = parsedBodyJson.case_number;
                document.getElementById('upload-transaction-success-modal').classList.remove('hidden');
            } else {
                alert(`Pipeline rejection error: ${parsedBodyJson.message}`);
            }
        } catch (connectionError) {
            console.error(connectionError);
            alert("Network timeout or gateway error processing data layers.");
        }
    }

    function dismissSuccessTransactionOverlay() {
        document.getElementById('upload-transaction-success-modal').classList.add('hidden');
        document.getElementById('upload-case-number').value = '';
        document.getElementById('upload-doc-type').selectedIndex = 0;
        document.getElementById('file-selection-tracking-panel').classList.add('hidden');
        targetedBinaryPayloadObjectFileReference = null;
    }
</script>
@endsection