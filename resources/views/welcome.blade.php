<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — LexVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IM+Fell+English:ital@0;1&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .brand-font { font-family: 'IM Fell English', serif; }
        .text-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800">

    <div id="auth-section" class="min-h-screen flex items-center justify-center bg-slate-900 px-4">
        <div class="max-w-4xl w-full grid grid-cols-1 md:grid-cols-2 gap-8 bg-white p-8 rounded-xl shadow-2xl">
            <div>
                <h2 class="text-2xl font-bold mb-4 text-slate-800 brand-font">Create LexVault Account</h2>
                <form id="register-form" class="space-y-4">
                    <input type="text" id="reg-name" placeholder="Full Name" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" required>
                    <input type="email" id="reg-email" placeholder="Email Address" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" required>
                    <input type="password" id="reg-password" placeholder="Password (min 6 chars)" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" required>
                    <input type="password" id="reg-password-confirm" placeholder="Confirm Password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" required>
                    <button type="submit" class="w-full bg-slate-800 text-amber-400 font-semibold p-3 rounded-lg hover:bg-slate-700 transition">Sign Up</button>
                </form>
            </div>
            <div class="border-t md:border-t-0 md:border-l pt-6 md:pt-0 md:pl-8 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-4 text-slate-800 brand-font">Secure Gateway Login</h2>
                <form id="login-form" class="space-y-4">
                    <input type="email" id="login-email" placeholder="Email Address" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" required>
                    <input type="password" id="login-password" placeholder="Password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" required>
                    <button type="submit" class="w-full bg-emerald-700 text-white font-semibold p-3 rounded-lg hover:bg-emerald-600 transition">Access Vault</button>
                </form>
            </div>
        </div>
    </div>

    <div id="dashboard-section" class="hidden min-h-screen flex flex-col">
        <header class="bg-slate-900 border-b border-slate-800 text-white h-16 flex items-center justify-between px-6 sticky top-0 z-50">
            <div class="flex items-center gap-2 text-xl font-semibold brand-font text-amber-400">
                <svg viewBox="0 0 32 32" width="24" height="24" fill="none">
                    <circle cx="16" cy="16" r="14" stroke="#C8A96A" stroke-width="1.2"/>
                    <line x1="16" y1="6" x2="16" y2="26" stroke="#C8A96A" stroke-width="1.2"/>
                </svg>
                LexVault
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-500 text-slate-950 font-bold flex items-center justify-center text-xs shadow">AO</div>
                    <span class="text-sm font-medium text-slate-300" id="user-display">Admin Officer</span>
                </div>
                <button id="logout-btn" class="text-xs bg-slate-800 text-slate-400 border border-slate-700 px-3 py-1.5 rounded-md hover:text-red-400 transition">Sign Out</button>
            </div>
        </header>

        <div class="flex flex-1">
            <nav class="w-64 bg-slate-950 text-slate-400 p-4 space-y-6 hidden md:block border-r border-slate-900">
                <div class="space-y-1">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-600 px-3 mb-2">Main</div>
                    <a href="#" class="flex items-center gap-3 px-3 py-2 text-white bg-slate-900 rounded-lg text-sm font-medium"><span class="text-amber-400">📁</span> Dashboard</a>
                    <a href="#" onclick="focusSearch()" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-900 hover:text-white rounded-lg text-sm transition"><span>🔍</span> Case Search</a>
                </div>
            </nav>

            <main class="flex-1 p-8 overflow-y-auto max-w-7xl mx-auto w-full space-y-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900 brand-font">Dashboard</h1>
                        <p class="text-sm text-slate-500">Live operational status updates</p>
                    </div>
                    <div class="flex gap-3">
                        <input type="text" id="live-search-bar" placeholder="Type keyword to search text..." class="p-2.5 border rounded-lg text-sm w-64 outline-none">
                        <button onclick="executeSearch()" class="bg-slate-900 text-amber-400 text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-slate-800">Search Engine</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                        <h3 class="font-bold text-lg text-slate-900 brand-font flex items-center gap-2">⚖️ Record Court Case Profile</h3>
                        <form id="case-form" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" id="case-num" placeholder="Case Ref (e.g. HC/CR/0042/2019)" class="p-2.5 border rounded-lg text-sm col-span-2 outline-none" required>
                            <input type="text" id="court-name" placeholder="Court Jurisdiction Location" class="p-2.5 border rounded-lg text-sm outline-none" required>
                            <input type="text" id="judge-name" placeholder="Presiding Judge" class="p-2.5 border rounded-lg text-sm outline-none" required>
                            <button type="submit" class="w-full bg-slate-800 text-white text-sm p-2.5 rounded-lg col-span-2 hover:bg-slate-900 font-medium">Commit New Profile</button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                        <h3 class="font-bold text-lg text-slate-900 brand-font flex items-center gap-2">📁 Document Upload Ingestor</h3>
                        <form id="document-form" class="space-y-3">
                            <div class="flex gap-2">
                                <input type="number" id="doc-case-id" placeholder="Case DB ID" class="w-1/3 p-2.5 border rounded-lg text-sm outline-none" required>
                                <input type="file" id="doc-file" class="w-2/3 p-2 border rounded-lg text-sm bg-slate-50 outline-none" required>
                            </div>
                            <button type="submit" class="w-full bg-amber-500 text-slate-950 text-sm p-2.5 rounded-lg font-semibold hover:bg-amber-400 transition">Ingest and Read Text Data</button>
                        </form>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                        <span class="font-bold text-slate-900 brand-font text-lg">System Repository Database Records (Click dynamic row to open Workspace)</span>
                        <button onclick="loadCases()" class="text-xs font-semibold text-amber-600 hover:underline">🔄 Synchronize</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-100/70 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                                    <th class="p-4">DB ID</th>
                                    <th class="p-4">Case Identification Reference</th>
                                    <th class="p-4">Court Venue</th>
                                    <th class="p-4">Presiding Judge</th>
                                    <th class="p-4">Workflow Status</th>
                                </tr>
                            </thead>
                            <tbody id="cases-table-body" class="divide-y divide-slate-100 text-sm text-slate-600 cursor-pointer"></tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div id="record-workspace-modal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex justify-end">
        <div class="bg-white w-full max-w-4xl h-full shadow-2xl flex flex-col overflow-y-auto p-8 space-y-6 animate-slide-in">
            <div class="flex justify-between items-start border-b pb-4">
                <div>
                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">← Workspace Focus</span>
                    <h2 class="text-2xl font-bold text-slate-900 brand-font" id="modal-case-title">Case Profile</h2>
                    <p class="text-mono text-sm text-slate-500" id="modal-case-num"></p>
                </div>
                <button onclick="closeWorkspace()" class="bg-slate-100 p-2 rounded-lg text-slate-400 hover:text-slate-900 font-bold">✕ Close</button>
            </div>

            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <div class="text-xs font-semibold text-slate-400 uppercase">Court Jurisdiction</div>
                    <div class="text-sm font-medium text-slate-800 mt-1" id="modal-court"></div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-400 uppercase">Presiding Judge</div>
                    <div class="text-sm font-medium text-slate-800 mt-1" id="modal-judge"></div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-400 uppercase">Current Status</div>
                    <div class="mt-1"><span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded text-xs font-bold uppercase" id="modal-status"></span></div>
                </div>
            </div>

            <div class="flex border-b border-slate-200 gap-4">
                <button class="tab-btn border-b-2 border-amber-500 pb-2 px-1 font-medium text-slate-900 text-sm active" id="tab-btn-docs" onclick="switchModalTab('docs')">Associated Text Strings</button>
                <button class="tab-btn border-b-2 border-transparent pb-2 px-1 font-medium text-slate-400 text-sm hover:text-slate-900" id="tab-btn-raw" onclick="switchModalTab('raw')">Full Ingested Logs</button>
            </div>

            <div id="modal-tab-docs" class="space-y-4">
                <div class="border rounded-xl p-4 bg-white space-y-2">
                    <h4 class="font-bold text-slate-800 text-sm">Extracted Target Content Fields (Database Storage)</h4>
                    <p class="text-slate-600 text-sm leading-relaxed bg-slate-50 p-4 rounded-lg border italic" id="modal-extracted-text">
                        No parsed plaintext fragments mapped to this active workspace profile.
                    </p>
                </div>
            </div>

            <div id="modal-tab-raw" class="hidden space-y-4">
                <div class="text-xs bg-slate-900 text-emerald-400 p-4 rounded-xl text-mono overflow-x-auto whitespace-pre-wrap" id="modal-raw-json">
                    {}
                </div>
            </div>
        </div>
    </div>

    <script>
        let authToken = localStorage.getItem('token') || '';
        let logoutTimer;
        const TIMEOUT_DURATION = 5 * 60 * 1000;

        function resetLogoutTimer() {
            if (!authToken) return;
            clearTimeout(logoutTimer);
            logoutTimer = setTimeout(() => {
                localStorage.removeItem('token');
                authToken = '';
                checkState();
                alert('Security Session Expiration Notice: Intercepted due to inactivity rules.');
            }, TIMEOUT_DURATION);
        }

        window.onload = resetLogoutTimer;
        document.onmousemove = resetLogoutTimer;
        document.onkeypress = resetLogoutTimer;

        function checkState() {
            if(authToken) {
                document.getElementById('auth-section').classList.add('hidden');
                document.getElementById('dashboard-section').classList.remove('hidden');
                loadCases();
            } else {
                document.getElementById('auth-section').classList.remove('hidden');
                document.getElementById('dashboard-section').classList.add('hidden');
                closeWorkspace();
                clearTimeout(logoutTimer);
            }
        }

        // Authentication Handlers
        document.getElementById('register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/api/register', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                body: JSON.stringify({
                    name: document.getElementById('reg-name').value,
                    email: document.getElementById('reg-email').value,
                    password: document.getElementById('reg-password').value,
                    password_confirmation: document.getElementById('reg-password-confirm').value
                })
            });
            const data = await res.json();
            if(res.ok) {
                authToken = data.access_token;
                localStorage.setItem('token', authToken);
                checkState();
            } else { alert(data.message || 'Registration failure block occurred'); }
        });

        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/api/login', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                body: JSON.stringify({
                    email: document.getElementById('login-email').value,
                    password: document.getElementById('login-password').value
                })
            });
            const data = await res.json();
            if(res.ok) {
                authToken = data.access_token;
                localStorage.setItem('token', authToken);
                document.getElementById('user-display').innerText = data.user?.name || "Authenticated Admin";
                checkState();
            } else { alert(data.message || 'Access Denied Credentials Check Failure'); }
        });

        // Case Form Submission
        document.getElementById('case-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/api/cases', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}`},
                body: JSON.stringify({
                    case_number: document.getElementById('case-num').value,
                    court_name: document.getElementById('court-name').value,
                    judge_name: document.getElementById('judge-name').value
                })
            });
            if(res.ok) {
                document.getElementById('case-form').reset();
                loadCases();
            } else { alert('Error registering case parameters to backend profile mapping.'); }
        });

        // Document Form Upload Submission
        document.getElementById('document-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('case_id', document.getElementById('doc-case-id').value);
            formData.append('document', document.getElementById('doc-file').files[0]);

            const res = await fetch('/api/documents/upload', {
                method: 'POST',
                headers: {'Accept': 'application/json', 'Authorization': `Bearer ${authToken}`},
                body: formData
            });
            const data = await res.json();
            if(res.ok) {
                alert(`File successfully parsed! ID assigned: ${data.document_id}`);
                document.getElementById('document-form').reset();
            } else { alert(data.message || 'Upload error'); }
        });

        // Synchronize and List All Core Profiles
        async function loadCases() {
            const res = await fetch('/api/cases');
            const data = await res.json();
            const tbody = document.getElementById('cases-table-body');
            tbody.innerHTML = '';
            
            if(data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="p-6 text-center text-slate-400 font-medium">No live system records recovered.</td></tr>`;
                return;
            }

            data.forEach(c => {
                const row = document.createElement('tr');
                row.className = "hover:bg-slate-50 transition border-b border-slate-100";
                row.innerHTML = `
                    <td class="p-4 font-bold text-slate-900">${c.id}</td>
                    <td class="p-4 text-mono tracking-tight font-semibold text-slate-700">${c.case_number}</td>
                    <td class="p-4 text-slate-600">${c.court_name}</td>
                    <td class="p-4 text-slate-600">${c.judge_name}</td>
                    <td class="p-4"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800 uppercase tracking-wider">${c.status}</span></td>
                `;
                // Add click handler to reveal the dynamic Workspace Overlay Sheet
                row.addEventListener('click', () => openWorkspace(c));
                tbody.appendChild(row);
            });
        }

        // Deep Search Logic
        async function executeSearch() {
            const kw = document.getElementById('live-search-bar').value;
            if(!kw) { loadCases(); return; }
            
            const res = await fetch(`/api/cases/search/${kw}`);
            const data = await res.json();
            const tbody = document.getElementById('cases-table-body');
            tbody.innerHTML = '';

            if(data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="p-6 text-center text-red-400 font-medium">Zero record text matches found for sequence "${kw}".</td></tr>`;
                return;
            }

            data.forEach(c => {
                const row = document.createElement('tr');
                row.className = "bg-amber-50/40 hover:bg-amber-50 border-l-4 border-amber-500 transition border-b border-slate-100";
                row.innerHTML = `
                    <td class="p-4 font-bold text-slate-900">${c.id}</td>
                    <td class="p-4 text-mono tracking-tight font-semibold text-slate-700">${c.case_number} <span class="text-xs block text-slate-400 italic">(Match file: ${c.file_name})</span></td>
                    <td class="p-4 text-slate-600">${c.court_name}</td>
                    <td class="p-4 text-slate-600">${c.judge_name}</td>
                    <td class="p-4"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 uppercase">Text Match</span></td>
                `;
                row.addEventListener('click', () => openWorkspace(c));
                tbody.appendChild(row);
            });
        }

        // Workspace Focus Actions
        // Workspace Focus Actions
        function openWorkspace(caseData) {
            document.getElementById('modal-case-title').innerText = `Case Space Profile #${caseData.id}`;
            document.getElementById('modal-case-num').innerText = caseData.case_number;
            document.getElementById('modal-court').innerText = caseData.court_name;
            document.getElementById('modal-judge').innerText = caseData.judge_name;
            
            // Fix: If it's a deep text search match, update the badge to green in the workspace too!
            const statusBadge = document.getElementById('modal-status');
            if (caseData.file_name) {
                statusBadge.innerText = "TEXT MATCH FOUND";
                statusBadge.className = "bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-xs font-bold uppercase";
            } else {
                statusBadge.innerText = caseData.status;
                statusBadge.className = "bg-amber-100 text-amber-800 px-2 py-0.5 rounded text-xs font-bold uppercase";
            }
            
            // Fix: Fallback to make sure extracted_text maps correctly regardless of the DB query source structure
            let textSnippet = caseData.extracted_text;
            
            if (!textSnippet && caseData.file_name) {
                textSnippet = `Matched terms verified inside document archive file: "${caseData.file_name}".`;
            }
            
            document.getElementById('modal-extracted-text').innerText = textSnippet || "No parsed plaintext strings linked to this record yet. Try uploading a text document matching this Case ID reference to initialize parsing loops.";
            document.getElementById('modal-raw-json').innerText = JSON.stringify(caseData, null, 4);
            
            switchModalTab('docs');
            document.getElementById('record-workspace-modal').classList.remove('hidden');
        }
        function closeWorkspace() {
            document.getElementById('record-workspace-modal').classList.add('hidden');
        }

        function switchModalTab(tab) {
            const btnDocs = document.getElementById('tab-btn-docs');
            const btnRaw = document.getElementById('tab-btn-raw');
            const divDocs = document.getElementById('modal-tab-docs');
            const divRaw = document.getElementById('modal-tab-raw');

            if (tab === 'docs') {
                btnDocs.className = "border-b-2 border-amber-500 pb-2 px-1 font-medium text-slate-900 text-sm";
                btnRaw.className = "border-b-2 border-transparent pb-2 px-1 font-medium text-slate-400 text-sm hover:text-slate-900";
                divDocs.classList.remove('hidden');
                divRaw.classList.add('hidden');
            } else {
                btnRaw.className = "border-b-2 border-amber-500 pb-2 px-1 font-medium text-slate-900 text-sm";
                btnDocs.className = "border-b-2 border-transparent pb-2 px-1 font-medium text-slate-400 text-sm hover:text-slate-900";
                divRaw.classList.remove('hidden');
                divDocs.classList.add('hidden');
            }
        }

        function focusSearch() { document.getElementById('live-search-bar').focus(); }

        document.getElementById('logout-btn').addEventListener('click', () => {
            localStorage.removeItem('token');
            authToken = '';
            checkState();
        });

        checkState();
    </script>
</body>
</html>