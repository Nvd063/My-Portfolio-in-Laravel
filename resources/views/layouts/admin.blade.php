<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:      #060d1a;
            --sidebar: #080f1e;
            --glass:   rgba(255,255,255,0.03);
            --border:  rgba(100,180,255,0.10);
            --accent:  #38bdf8;
            --accent2: #818cf8;
            --success: #34d399;
            --warn:    #fbbf24;
            --danger:  #f87171;
            --text:    #cbd5e1;
            --text-b:  #f1f5f9;
        }
        * { box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Syne', sans-serif;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .mono { font-family: 'Space Mono', monospace; }

        /* ── Grid bg ── */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(56,189,248,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56,189,248,0.025) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none; z-index: 0;
        }

        /* ── Sidebar ── */
        aside {
            width: 240px;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: relative;
            z-index: 10;
        }
        aside::after {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0;
            width: 1px;
            background: linear-gradient(to bottom, transparent, var(--accent), transparent);
            opacity: 0.2;
        }

        .sidebar-logo {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--border);
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: 1rem;
            color: var(--accent);
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .sidebar-logo .dot {
            width: 8px; height: 8px;
            background: var(--accent);
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
            flex-shrink: 0;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(56,189,248,0.6); }
            50%      { box-shadow: 0 0 0 6px rgba(56,189,248,0); }
        }

        /* ── Nav links ── */
        .nav-section {
            padding: 0.75rem 0.75rem 0.5rem;
        }
        .nav-label {
            font-size: 0.6rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(203,213,225,0.3);
            padding: 0.5rem 0.75rem 0.4rem;
            font-family: 'Space Mono', monospace;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
            color: rgba(203,213,225,0.6);
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.25s, color 0.25s, transform 0.2s;
            position: relative;
            overflow: hidden;
        }
        .nav-item::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: var(--accent);
            transform: scaleY(0);
            transition: transform 0.25s ease;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(56,189,248,0.07);
            color: var(--text-b);
            transform: translateX(2px);
        }
        .nav-item:hover::before, .nav-item.active::before {
            transform: scaleY(1);
        }
        .nav-item .icon {
            width: 20px;
            text-align: center;
            font-size: 0.875rem;
            transition: color 0.25s;
        }
        .nav-item:hover .icon, .nav-item.active .icon { color: var(--accent); }

        /* ── Sidebar bottom ── */
        .sidebar-bottom {
            margin-top: auto;
            padding: 1rem 0.75rem;
            border-top: 1px solid var(--border);
        }

        /* ── Main content ── */
        main {
            flex: 1;
            overflow-y: auto;
            padding: 2rem 2.5rem;
            position: relative;
            z-index: 1;
        }

        /* ── Scrollbar ── */
        main::-webkit-scrollbar, aside::-webkit-scrollbar { width: 4px; }
        main::-webkit-scrollbar-track, aside::-webkit-scrollbar-track { background: transparent; }
        main::-webkit-scrollbar-thumb { background: rgba(56,189,248,0.25); border-radius: 8px; }

        /* ── Top bar (inside main) ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .topbar-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-b);
        }
        .topbar-badge {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            color: var(--accent);
            background: rgba(56,189,248,0.08);
            border: 1px solid rgba(56,189,248,0.2);
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* ── Glass card ── */
        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            border-color: rgba(56,189,248,0.2);
            box-shadow: 0 8px 32px rgba(56,189,248,0.06);
        }

        /* ── Stat card ── */
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }

        /* ── Table ── */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            text-align: left;
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(203,213,225,0.4);
            font-family: 'Space Mono', monospace;
            padding: 0 1rem 0.75rem;
            border-bottom: 1px solid var(--border);
        }
        tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.03);
            transition: background 0.2s;
        }
        tbody tr:hover { background: rgba(56,189,248,0.04); }
        tbody td { padding: 0.85rem 1rem; font-size: 0.875rem; color: var(--text); }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            border: 1px solid transparent;
            text-decoration: none;
        }
        .btn-primary {
            background: rgba(56,189,248,0.12);
            border-color: rgba(56,189,248,0.35);
            color: var(--accent);
        }
        .btn-primary:hover {
            background: rgba(56,189,248,0.22);
            box-shadow: 0 0 20px rgba(56,189,248,0.15);
        }
        .btn-danger {
            background: rgba(248,113,113,0.08);
            border-color: rgba(248,113,113,0.3);
            color: var(--danger);
        }
        .btn-danger:hover { background: rgba(248,113,113,0.18); }

        /* ── Form inputs ── */
        .input {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            color: var(--text-b);
            padding: 0.7rem 1rem;
            border-radius: 10px;
            width: 100%;
            outline: none;
            font-family: 'Syne', sans-serif;
            font-size: 0.875rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(56,189,248,0.08);
        }
        .input::placeholder { color: rgba(203,213,225,0.3); }
        label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: rgba(203,213,225,0.5);
            font-family: 'Space Mono', monospace;
            margin-bottom: 0.4rem;
        }

        /* ── Alert ── */
        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .alert-success { background: rgba(52,211,153,0.08); border: 1px solid rgba(52,211,153,0.3); color: var(--success); }
        .alert-error   { background: rgba(248,113,113,0.08); border: 1px solid rgba(248,113,113,0.3); color: var(--danger); }

        /* ── Badge ── */
        .badge {
            font-size: 0.65rem;
            font-family: 'Space Mono', monospace;
            padding: 2px 8px;
            border-radius: 20px;
            border: 1px solid;
        }
        .badge-blue   { color: var(--accent);  border-color: rgba(56,189,248,0.3);  background: rgba(56,189,248,0.07); }
        .badge-purple { color: var(--accent2); border-color: rgba(129,140,248,0.3); background: rgba(129,140,248,0.07); }
        .badge-green  { color: var(--success); border-color: rgba(52,211,153,0.3);  background: rgba(52,211,153,0.07); }
    </style>
</head>
<body>

<!-- ══════════ SIDEBAR ══════════ -->
<aside>
    <div class="sidebar-logo">
        <div class="dot"></div>
        &lt;Admin /&gt;
    </div>

    <div class="nav-section flex-1 overflow-y-auto">
        <div class="nav-label">Main</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-grid-2 icon" style="color:#38bdf8"></i>
            Dashboard
        </a>

        <div class="nav-label mt-3">Content</div>

        <a href="{{ route('admin.projects.index') }}"
           class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <i class="fas fa-code icon" style="color:#818cf8"></i>
            Projects
        </a>

        <a href="{{ route('admin.skills.index') }}"
           class="nav-item {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
            <i class="fas fa-lightbulb icon" style="color:#fbbf24"></i>
            Skills
        </a>

        <a href="{{ route('admin.education.index') }}"
           class="nav-item {{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
            <i class="fas fa-graduation-cap icon" style="color:#34d399"></i>
            Education
        </a>

        @if(Route::has('admin.experience.index'))
        <a href="{{ route('admin.experience.index') }}"
           class="nav-item {{ request()->routeIs('admin.experience.*') ? 'active' : '' }}">
            <i class="fas fa-briefcase icon" style="color:#fb7185"></i>
            Experience
        </a>
        @endif
    </div>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item w-full text-left" style="color:rgba(248,113,113,0.7)">
                <i class="fas fa-arrow-right-from-bracket icon" style="color:#f87171"></i>
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- ══════════ MAIN ══════════ -->
<main>
    @yield('content')
</main>

<script>
// Highlight current nav item
document.querySelectorAll('.nav-item').forEach(item => {
    if (window.location.pathname === new URL(item.href || '#', location.origin).pathname) {
        item.classList.add('active');
    }
});
</script>

</body>
</html>