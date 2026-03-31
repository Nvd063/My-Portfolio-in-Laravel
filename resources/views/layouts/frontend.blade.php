<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naveed Ahmed — Full Stack Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Syne:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #060d1a;
            --bg2: #0b1628;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(100, 180, 255, 0.12);
            --accent: #38bdf8;
            --accent2: #818cf8;
            --text: #cbd5e1;
            --text-bright: #f1f5f9;
            --dot: rgba(56, 189, 248, 0.15);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Syne', sans-serif;
            overflow-x: hidden;
        }

        /* ── Animated background grid ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Radial glow blobs ── */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.12;
            pointer-events: none;
            z-index: 0;
            animation: blobDrift 18s ease-in-out infinite alternate;
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: #38bdf8;
            top: -100px;
            left: -150px;
            animation-delay: 0s;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: #818cf8;
            bottom: -100px;
            right: -100px;
            animation-delay: -6s;
        }

        .blob-3 {
            width: 350px;
            height: 350px;
            background: #34d399;
            top: 50%;
            left: 50%;
            animation-delay: -12s;
        }

        @keyframes blobDrift {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(40px, 30px) scale(1.08);
            }
        }

        /* ── Glass card ── */
        .glass {
            background: var(--glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border);
        }

        /* ── Mono font ── */
        .mono {
            font-family: 'Space Mono', monospace;
        }

        /* ── Nav ── */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            transition: background 0.4s, border-color 0.4s;
        }

        nav.scrolled {
            background: rgba(6, 13, 26, 0.85);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(20px);
        }

        /* ── Nav link hover line ── */
        .nav-link {
            position: relative;
            color: var(--text);
            transition: color 0.3s;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.35s ease;
        }

        .nav-link:hover {
            color: var(--accent);
        }

        .nav-link:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        /* ── Hero typing cursor ── */
        .cursor {
            display: inline-block;
            width: 3px;
            height: 1em;
            background: var(--accent);
            margin-left: 4px;
            vertical-align: middle;
            animation: blink 1s step-end infinite;
        }

        @keyframes blink {
            50% {
                opacity: 0;
            }
        }

        /* ── Section number ── */
        .section-number {
            font-family: 'Space Mono', monospace;
            color: var(--accent);
            font-size: 0.75rem;
            letter-spacing: 0.15em;
        }

        /* ── Project card ── */
        .project-card {
            position: relative;
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(.22, .68, 0, 1.2), box-shadow 0.4s;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(56, 189, 248, 0.12);
        }

        .project-card .card-glow {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 50% 0%, rgba(56, 189, 248, 0.08), transparent 70%);
            opacity: 0;
            transition: opacity 0.4s;
            pointer-events: none;
        }

        .project-card:hover .card-glow {
            opacity: 1;
        }

        .project-card img {
            transition: transform 0.6s ease, filter 0.4s;
            filter: grayscale(60%) brightness(0.8);
        }

        .project-card:hover img {
            transform: scale(1.05);
            filter: grayscale(0%) brightness(1);
        }

        /* ── Skill item ── */
        .skill-item {
            position: relative;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
            transition: background 0.3s, transform 0.3s;
            cursor: default;
        }

        .skill-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--accent);
            border-radius: 4px;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .skill-item:hover {
            background: rgba(56, 189, 248, 0.06);
            transform: translateX(4px);
        }

        .skill-item:hover::before {
            transform: scaleY(1);
        }

        /* ── Timeline ── */
        .timeline-dot {
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            left: -7px;
            top: 6px;
            border: 3px solid var(--bg);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .timeline-entry:hover .timeline-dot {
            transform: scale(1.4);
            box-shadow: 0 0 12px currentColor;
        }

        /* ── Contact inputs ── */
        .form-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            color: var(--text-bright);
            padding: 1rem 1.25rem;
            border-radius: 10px;
            width: 100%;
            outline: none;
            font-family: 'Syne', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
        }

        .form-input:focus {
            border-color: var(--accent);
            background: rgba(56, 189, 248, 0.04);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.08);
        }

        .form-input::placeholder {
            color: rgba(203, 213, 225, 0.35);
        }

        /* ── CTA button ── */
        .btn-outline {
            position: relative;
            overflow: hidden;
            border: 1.5px solid var(--accent);
            color: var(--accent);
            font-family: 'Space Mono', monospace;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            cursor: pointer;
            transition: color 0.35s;
            background: transparent;
            display: inline-block;
        }

        .btn-outline::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.35s ease;
            z-index: 0;
        }

        .btn-outline:hover {
            color: #060d1a;
        }

        .btn-outline:hover::before {
            transform: scaleX(1);
            transform-origin: left;
        }

        .btn-outline span {
            position: relative;
            z-index: 1;
        }

        /* ── Scroll reveal ── */
        [data-reveal] {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        [data-reveal].visible {
            opacity: 1;
            transform: translateY(0);
        }

        [data-reveal-left] {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        [data-reveal-left].visible {
            opacity: 1;
            transform: translateX(0);
        }

        [data-reveal-right] {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        [data-reveal-right].visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* ── Tech badge ── */
        .tech-badge {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            color: var(--accent);
            background: rgba(56, 189, 248, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 3px 9px;
            border-radius: 4px;
            letter-spacing: 0.04em;
            transition: background 0.3s, color 0.3s;
        }

        .tech-badge:hover {
            background: rgba(56, 189, 248, 0.18);
            color: #fff;
        }

        /* ── Footer ── */
        footer {
            border-top: 1px solid var(--border);
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(56, 189, 248, 0.3);
            border-radius: 10px;
        }

        /* ── Mobile menu ── */
        #mobile-menu {
            transition: max-height 0.4s ease, opacity 0.4s ease;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }

        #mobile-menu.open {
            max-height: 300px;
            opacity: 1;
        }

        /* ── Active nav ── */
        .nav-link.active {
            color: var(--accent);
        }

        /* ── Resume special button ── */
        .nav-resume {
            position: relative;
            overflow: hidden;
            border: 1.5px solid var(--accent);
            color: var(--accent);
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: color 0.3s, box-shadow 0.3s;
            background: transparent;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
        }

        .nav-resume::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
            z-index: 0;
        }

        .nav-resume:hover {
            color: #060d1a;
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.3);
        }

        .nav-resume:hover::before {
            transform: scaleX(1);
            transform-origin: left;
        }

        .nav-resume span,
        .nav-resume i {
            position: relative;
            z-index: 1;
        }


        /* ── Clean Modern Project Cards ── */
        .project-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px -15px rgba(0, 0, 0, 0.6);
        }

        .project-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 70px -20px rgba(56, 189, 248, 0.25);
        }

        .project-card img {
            filter: brightness(0.92) saturate(0.95);
        }

        .project-card:hover img {
            filter: brightness(1.05) saturate(1.1);
        }

        /* Tech Pills */
        .tech-pill {
            transition: all 0.3s ease;
        }

        .project-card:hover .tech-pill {
            background-color: rgba(56, 189, 248, 0.15);
            color: #67e8f9;
            transform: translateY(-1px);
        }


        #projects-scroll {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        #projects-scroll::-webkit-scrollbar {
            display: none;
        }

        .project-card {
            transition: all 0.4s ease;
        }

        .project-card:hover {
            transform: translateY(-8px);
        }

        /* Footer Glass Effect - iPhone 3D Style */
        footer .glass {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(148, 163, 184, 0.15);
        }

        footer .glass:hover {
            box-shadow: 0 30px 70px -15px rgba(56, 189, 248, 0.15);
        }
    </style>

</head>

<body>

    <!-- Background blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <!-- ══════════ NAVBAR ══════════ -->
    <nav id="navbar" class="py-5 z-50">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="#" class="mono text-xl font-bold text-sky-400 tracking-tighter hover:opacity-80 transition">
                &lt;Naveed /&gt;
            </a>

            <!-- Desktop nav -->
            <div class="hidden md:flex items-center space-x-7 mono text-sm">
                <a href="#about" class="nav-link"><span class="text-sky-400 mr-1">01.</span>About</a>
                <a href="#projects" class="nav-link"><span class="text-sky-400 mr-1">02.</span>Work</a>
                <a href="#skills" class="nav-link"><span class="text-sky-400 mr-1">03.</span>Skills</a>
                <a href="#experience" class="nav-link"><span class="text-sky-400 mr-1">04.</span>Experience</a>
                <a href="#contact" class="nav-link"><span class="text-sky-400 mr-1">05.</span>Contact</a>
                {{-- Resume — opens PDF in new tab --}}
                <a href="{{ route('resume.view') }}" target="_blank" rel="noopener" class="nav-resume">
                    <i class="fas fa-file-arrow-down text-xs"></i>
                    <span>Resume</span>
                </a>
            </div>

            <!-- Mobile hamburger -->
            <button id="menu-toggle" class="md:hidden text-sky-400 text-xl focus:outline-none">
                <i class="fas fa-bars" id="menu-icon"></i>
            </button>
        </div>
        <!-- Mobile dropdown -->
        <div id="mobile-menu"
            class="md:hidden bg-[#060d1a]/95 backdrop-blur-xl border-t border-sky-400/10 px-6 mono text-sm">
            <a href="#about" class="block py-3 text-slate-300 hover:text-sky-400 transition">01. About</a>
            <a href="#projects" class="block py-3 text-slate-300 hover:text-sky-400 transition">02. Work</a>
            <a href="#skills" class="block py-3 text-slate-300 hover:text-sky-400 transition">03. Skills</a>
            <a href="#experience" class="block py-3 text-slate-300 hover:text-sky-400 transition">04. Experience</a>
            <a href="#contact" class="block py-3 text-slate-300 hover:text-sky-400 transition">05. Contact</a>
            <a href="{{ route('resume.view') }}" target="_blank" rel="noopener"
                class="flex items-center gap-2 py-3 text-sky-400 hover:text-sky-300 transition border-t border-sky-400/10 mt-1">
                <i class="fas fa-file-arrow-down text-xs"></i> Resume (PDF)
            </a>
        </div>
    </nav>

    <!-- ══════════ CONTENT ══════════ -->
    <div class="relative z-10">
        @yield('content')
    </div>

    <!-- ══════════ FOOTER ══════════ -->
    <footer class="relative z-10 py-8 text-center">
        <p class="mono text-xs text-slate-600">
            Designed & Built by <span class="text-sky-400">Naveed Ahmed</span>
        </p>
    </footer>

    <script>
        // ── Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        });

        // ── Mobile menu toggle
        const toggle = document.getElementById('menu-toggle');
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');
        toggle.addEventListener('click', () => {
            menu.classList.toggle('open');
            icon.className = menu.classList.contains('open') ? 'fas fa-times' : 'fas fa-bars';
        });
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
            menu.classList.remove('open');
            icon.className = 'fas fa-bars';
        }));

        // ── Scroll reveal
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add('visible'), (e.target.dataset.delay || 0) * 1);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('[data-reveal],[data-reveal-left],[data-reveal-right]').forEach(el => {
            revealObserver.observe(el);
        });

        // ── Active nav highlight on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => {
                if (window.scrollY >= s.offsetTop - 120) current = s.id;
            });
            navLinks.forEach(l => {
                l.classList.toggle('active', l.getAttribute('href') === '#' + current);
            });
        });
    </script>

</body>

</html>


<script>
    // Horizontal Projects Scroll
    const scrollContainer = document.getElementById('projects-scroll');
    const btnLeft = document.getElementById('scroll-left');
    const btnRight = document.getElementById('scroll-right');

    if (scrollContainer && btnLeft && btnRight) {
        const cardWidth = 400; // Adjust according to your card width

        btnLeft.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });

        btnRight.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
        });
    }
</script>