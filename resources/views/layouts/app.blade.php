<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'LexVault')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IM+Fell+English:ital@0;1&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .brand-font { font-family: 'IM Fell English', serif; }
        .text-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800">

    <div id="app-layout" class="min-h-screen flex flex-col">
        <header class="bg-slate-900 text-white h-16 flex items-center justify-between px-6 sticky top-0 z-50">
            <div class="flex items-center gap-2 text-xl font-semibold brand-font text-amber-400">
                <svg viewBox="0 0 32 32" width="24" height="24" fill="none"><circle cx="16" cy="16" r="14" stroke="#C8A96A" stroke-width="1.2"/><line x1="16" y1="6" x2="16" y2="26" stroke="#C8A96A" stroke-width="1.2"/></svg>
                LexVault
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-500 text-slate-950 font-bold flex items-center justify-center text-xs" id="role-badge">..</div>
                    <span class="text-sm font-medium text-slate-300" id="user-display">Loading Session...</span>
                </div>
                <button onclick="handleGlobalSignOut()" class="text-xs bg-slate-800 text-slate-400 border border-slate-700 px-3 py-1.5 rounded-md hover:text-red-400 transition">Sign Out</button>
            </div>
        </header>

        <div class="flex flex-1">
            <nav class="w-64 bg-slate-950 text-slate-400 p-4 space-y-6 block border-r border-slate-900">
    <div class="space-y-1">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-600 px-3 mb-2">Main System</div>
        
        <a href="/dashboard" id="nav-dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition {{ Request::is('dashboard') ? 'bg-amber-500/10 text-amber-400 font-medium' : 'hover:bg-slate-900 hover:text-white' }}">
            📁 Dashboard Overview
        </a>
        
        <a href="/case-records" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition {{ Request::is('case-records') ? 'bg-amber-500/10 text-amber-400 font-medium' : 'hover:bg-slate-900 hover:text-white' }}">
            📑 Case Records Registry
        </a>
        
        <a href="/case-search" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition {{ Request::is('case-search') ? 'bg-amber-500/10 text-amber-400 font-medium' : 'hover:bg-slate-900 hover:text-white' }}">
            🔍 Multi-Index Search
        </a>
        
        <a href="/document-upload" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition {{ Request::is('document-upload') ? 'bg-amber-500/10 text-amber-400 font-medium' : 'hover:bg-slate-900 hover:text-white' }}">
            📤 Document Upload Ingestor
        </a>
    </div>
</nav>

            <main class="flex-1 p-8 overflow-y-auto max-w-7xl mx-auto w-full">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        let token = localStorage.getItem('token') || '';
        let userRole = localStorage.getItem('role') || '';
        let userName = localStorage.getItem('user_name') || 'Officer';

        function checkGuard() {
            // If user isn't logged in via token flow, redirect to login.
            if (!localStorage.getItem('token')) {
                window.location.href = '/';
                return;
            }

            document.getElementById('user-display').innerText = userName;
            document.getElementById('role-badge').innerText = userRole === 'ADMIN' ? 'AD' : 'LO';

            // Legal officer cannot access dashboard
            const isDashboardPage = window.location.pathname === '/dashboard';
            if (userRole === 'LEGAL_OFFICER' && isDashboardPage) {
                window.location.href = '/case-records';
            }

            // Hide dashboard nav for legal officer
            const navDashboard = document.getElementById('nav-dashboard');
            if (navDashboard && userRole === 'LEGAL_OFFICER') {
                navDashboard.style.display = 'none';
            }
        }


        // --- Inactivity Safety Engine ---
        let globalTimeout;
        function kickSession() {
            localStorage.clear();
            window.location.href = '/?timeout=true';
        }
        function resetActivity() {
            clearTimeout(globalTimeout);
            globalTimeout = setTimeout(kickSession, 5 * 60 * 1000);
        }
        window.onload = () => { checkGuard(); resetActivity(); };
        document.onmousemove = resetActivity;
        document.onkeypress = resetActivity;

        function handleGlobalSignOut() {
            localStorage.clear();
            window.location.href = '/';
        }
    </script>
    @yield('scripts')
</body>
</html>