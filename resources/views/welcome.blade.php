@extends('layouts.frontend')

@section('content')

    {{-- ══════════════════════════════════════
    HERO SECTION
    ══════════════════════════════════════ --}}
    <section id="about" class="min-h-screen flex items-center justify-center relative px-6 pt-24 pb-12">

        <!-- Decorative corner line -->
        <div class="absolute top-28 left-6 w-24 h-24 border-l-2 border-t-2 border-sky-400/20 rounded-tl-xl hidden lg:block">
        </div>
        <div
            class="absolute bottom-12 right-6 w-24 h-24 border-r-2 border-b-2 border-sky-400/20 rounded-br-xl hidden lg:block">
        </div>

        <div class="text-center max-w-3xl mx-auto"
            style="opacity:0;transform:translateY(30px);animation:heroIn 1s 0.2s ease forwards">
            <p class="mono text-sky-400 text-sm tracking-[0.25em] uppercase mb-5"
                style="opacity:0;animation:heroIn 0.8s 0.1s ease forwards">
                Hi, my name is
            </p>

            <h1 class="text-6xl md:text-8xl font-extrabold text-slate-100 mb-4 leading-tight tracking-tight"
                style="opacity:0;animation:heroIn 0.9s 0.3s ease forwards">
                Naveed Ahmed
            </h1>

            <h2 class="text-3xl md:text-5xl font-bold mb-8 leading-snug"
                style="opacity:0;animation:heroIn 0.9s 0.5s ease forwards">
                <span class="text-slate-500">Full Stack</span>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-indigo-400"> Developer</span>
                <span class="cursor"></span>
            </h2>

            <p class="max-w-xl mx-auto text-slate-400 text-base md:text-lg leading-relaxed mb-12"
                style="opacity:0;animation:heroIn 0.9s 0.7s ease forwards">
                I build exceptional digital experiences — clean, accessible, and fast.
                Currently focused on human-centered products powered by
                <span class="text-sky-400 font-semibold">Laravel + Blade & PHP</span>
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4"
                style="opacity:0;animation:heroIn 0.9s 0.9s ease forwards">
                <a href="#projects" class="btn-outline"><span>View My Work</span></a>
                <a href="#contact" class="btn-outline" style="border-color:rgba(129,140,248,0.6);color:#818cf8;"><span>Say
                        Hello 👋</span></a>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-40"
            style="animation: float 3s ease-in-out infinite">
            <span class="mono text-[10px] tracking-widest text-sky-400 uppercase">Scroll</span>
            <div class="w-px h-10 bg-gradient-to-b from-sky-400 to-transparent"></div>
        </div>
    </section>

    <style>
        @keyframes heroIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }

            50% {
                transform: translateX(-50%) translateY(8px);
            }
        }
    </style>


    {{-- ══════════════════════════════════════
    PROJECTS SECTION
    ══════════════════════════════════════ --}}
    <section id="projects" class="py-28 container mx-auto px-6">

        <div class="mb-16" data-reveal>
            <p class="mono text-sky-400 text-xs tracking-[0.25em] uppercase mb-2">02. Featured Work</p>
            <div class="flex items-center gap-6">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-100 whitespace-nowrap">Some Things I've Built</h2>
                <div class="h-px bg-gradient-to-r from-sky-400/40 to-transparent flex-1"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $i => $project)
                <div class="project-card glass rounded-2xl overflow-hidden" data-reveal
                    style="transition-delay:{{ $i * 100 }}ms">
                    <div class="card-glow"></div>

                    <!-- Image -->
                    <div class="h-52 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#060d1a] via-transparent to-transparent z-10"></div>
                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}"
                            class="w-full h-full object-cover">
                        <!-- Number badge -->
                        <div
                            class="absolute top-4 right-4 z-20 mono text-xs text-sky-400 glass px-2 py-1 rounded-md border border-sky-400/20">
                            {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="p-6 relative z-10">
                        <h3 class="text-lg font-bold text-slate-100 mb-2">{{ $project->title }}</h3>
                        <p class="text-slate-400 text-sm mb-5 line-clamp-3 leading-relaxed">{{ $project->description }}</p>

                        <!-- Tech stack -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($project->tech_stack as $tech)
                                <span class="tech-badge">{{ $tech }}</span>
                            @endforeach
                        </div>

                        <!-- Links -->
                        <div class="flex gap-4 items-center border-t border-slate-700/50 pt-4">
                            <a href="{{ $project->github_link }}" target="_blank"
                                class="mono text-xs text-slate-400 hover:text-sky-400 transition flex items-center gap-2">
                                <i class="fab fa-github text-base"></i> Source Code
                            </a>
                            @if(!empty($project->live_link))
                                <a href="{{ $project->live_link }}" target="_blank"
                                    class="mono text-xs text-slate-400 hover:text-sky-400 transition flex items-center gap-2 ml-auto">
                                    <i class="fas fa-external-link-alt text-xs"></i> Live Demo
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>


    {{-- ══════════════════════════════════════
    SKILLS SECTION
    ══════════════════════════════════════ --}}
    <section id="skills" class="py-28 container mx-auto px-6">

        <div class="mb-16" data-reveal>
            <p class="mono text-sky-400 text-xs tracking-[0.25em] uppercase mb-2">03. Arsenal</p>
            <div class="flex items-center gap-6">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-100 whitespace-nowrap">Technical Skills</h2>
                <div class="h-px bg-gradient-to-r from-sky-400/40 to-transparent flex-1"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($skills as $category => $skillGroup)
                <div class="glass rounded-2xl p-6" data-reveal>

                    <!-- Category header -->
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-700/60">
                        <div class="w-1.5 h-5 bg-gradient-to-b from-sky-400 to-indigo-400 rounded-full"></div>
                        <h3 class="mono text-sky-400 text-xs uppercase tracking-[0.2em] font-bold">{{ $category }}</h3>
                    </div>

                    <ul class="space-y-1">
                        @foreach($skillGroup as $skill)
                            <li class="skill-item flex items-center gap-3 group">
                                <i
                                    class="{{ $skill->icon }} text-slate-500 group-hover:text-sky-400 transition-colors duration-300 text-base w-5 text-center"></i>
                                <span
                                    class="text-slate-300 group-hover:text-slate-100 transition-colors duration-300 text-sm font-medium">
                                    {{ $skill->name }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>


    {{-- ══════════════════════════════════════
    RESUME / TIMELINE SECTION
    ══════════════════════════════════════ --}}
    <section id="experience" class="py-28 container mx-auto px-6">

        <div class="mb-16" data-reveal>
            <p class="mono text-sky-400 text-xs tracking-[0.25em] uppercase mb-2">04. Journey</p>
            <div class="flex items-center gap-6">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-100 whitespace-nowrap">Experience &amp; Education
                </h2>
                <div class="h-px bg-gradient-to-r from-sky-400/40 to-transparent flex-1"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Experience -->
            <div data-reveal-left>
                <h3 class="text-xl font-bold text-slate-200 mb-10 flex items-center gap-3">
                    <span
                        class="w-9 h-9 rounded-xl bg-sky-400/10 border border-sky-400/30 flex items-center justify-center">
                        <i class="fas fa-briefcase text-sky-400 text-sm"></i>
                    </span>
                    Experience
                </h3>
                <div class="border-l-2 border-slate-700/60 ml-4 space-y-10">
                    @foreach($experience as $exp)
                        <div class="relative pl-8 timeline-entry group">
                            <div class="timeline-dot bg-sky-500" style="color:#38bdf8"></div>
                            <div class="glass rounded-xl p-5 hover:border-sky-400/30 transition-colors duration-300">
                                <h4 class="text-base font-bold text-slate-100 mb-1">{{ $exp->role }}</h4>
                                <p class="mono text-sky-400 text-xs mb-3">{{ $exp->company }} &nbsp;·&nbsp; {{ $exp->duration }}
                                </p>
                                <p class="text-slate-400 text-sm leading-relaxed">{{ $exp->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Education -->
            <div data-reveal-right>
                <h3 class="text-xl font-bold text-slate-200 mb-10 flex items-center gap-3">
                    <span
                        class="w-9 h-9 rounded-xl bg-emerald-400/10 border border-emerald-400/30 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-emerald-400 text-sm"></i>
                    </span>
                    Education
                </h3>
                <div class="border-l-2 border-slate-700/60 ml-4 space-y-10">
                    @foreach($education as $edu)
                        <div class="relative pl-8 timeline-entry group">
                            <div class="timeline-dot bg-emerald-500" style="color:#34d399"></div>
                            <div class="glass rounded-xl p-5 hover:border-emerald-400/30 transition-colors duration-300">
                                <h4 class="text-base font-bold text-slate-100 mb-1">{{ $edu->degree }}</h4>
                                <p class="mono text-emerald-400 text-xs mb-2">{{ $edu->institution }}</p>
                                <span class="mono text-slate-500 text-xs">{{ $edu->duration }} &nbsp;·&nbsp;
                                    {{ $edu->grade }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>


    {{-- ══════════════════════════════════════
    CONTACT SECTION
    ══════════════════════════════════════ --}}
    <section id="contact" class="py-28 max-w-2xl mx-auto px-6 text-center">
        <div data-reveal>
            <p class="mono text-sky-400 text-xs tracking-[0.3em] uppercase mb-4">05. What's Next?</p>
            <h2 class="text-5xl font-extrabold text-slate-100 mb-6">Get In Touch</h2>
            <p class="text-slate-400 mb-12 leading-relaxed">
                I'm currently open to new opportunities. Whether you have a project idea,
                a question, or just want to connect — my inbox is always open.
            </p>



            <form action="{{ route('contact.send') }}" method="POST" class="space-y-4 text-left">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="relative">
                        <input type="text" name="name" placeholder="Your Name" required class="form-input pl-11">
                        <i
                            class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-sm pointer-events-none"></i>
                    </div>
                    <div class="relative">
                        <input type="email" name="email" placeholder="your@email.com" required class="form-input pl-11">
                        <i
                            class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-sm pointer-events-none"></i>
                    </div>
                </div>
                <textarea name="message" rows="6" placeholder="Your message..." required
                    class="form-input resize-none"></textarea>

                <div class="text-center pt-2">
                    <button type="submit" class="btn-outline">
                        <span><i class="fas fa-paper-plane mr-2"></i>Send Message</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- ══════════════════════════════════════
    FOOTER - iPhone 3D Glass Style
    ══════════════════════════════════════ --}}
    <footer class="bg-[#060d1a] border-t border-slate-800 py-16 relative overflow-hidden">
        <div class="container mx-auto px-6 max-w-5xl">

            <div class="glass rounded-3xl p-10 md:p-14 border border-slate-700/50 shadow-2xl relative">

                <!-- Subtle glow -->
                <div
                    class="absolute inset-0 bg-gradient-to-br from-sky-400/5 via-transparent to-indigo-400/5 rounded-3xl pointer-events-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 relative z-10">

                    <!-- Left: Name & Tagline -->
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 bg-sky-400 rounded-2xl flex items-center justify-center">
                                <span class="text-[#060d1a] font-bold text-xl">N</span>
                            </div>
                            <h3 class="text-2xl font-bold text-white">Naveed Ahmed</h3>
                        </div>
                        <p class="text-slate-400 leading-relaxed">
                            Full Stack Developer crafting exceptional digital experiences with Laravel & modern
                            technologies.
                        </p>
                    </div>

                    <!-- Center: Quick Links -->
                    <div>
                        <h4 class="mono text-sky-400 text-sm uppercase tracking-widest mb-5">Quick Links</h4>
                        <div class="space-y-3">
                            <a href="#about" class="block text-slate-300 hover:text-white transition">About</a>
                            <a href="#projects" class="block text-slate-300 hover:text-white transition">Projects</a>
                            <a href="#skills" class="block text-slate-300 hover:text-white transition">Skills</a>
                            <a href="#experience" class="block text-slate-300 hover:text-white transition">Journey</a>
                        </div>
                    </div>

                    <!-- Right: Contact Info -->
                    <div>
                        <h4 class="mono text-sky-400 text-sm uppercase tracking-widest mb-5">Get In Touch</h4>

                        <div class="space-y-6">
                            <!-- Email -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 bg-slate-800 rounded-2xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-sky-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs mono text-slate-500 mb-1">EMAIL</p>
                                    <a href="mailto:naveedahmadmughal063@gmail.com"
                                        class="text-slate-300 hover:text-sky-400 transition break-all">
                                        naveedahmadmughal063@gmail.com
                                    </a>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 bg-slate-800 rounded-2xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-sky-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs mono text-slate-500 mb-1">PHONE</p>
                                    <a href="tel:+923001234567" class="text-slate-300 hover:text-sky-400 transition">
                                        +92 302 4750085
                                    </a>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div>
                                <p class="text-xs mono text-slate-500 mb-3">FOLLOW ME</p>
                                <div class="flex gap-4">
                                    <a href="https://github.com/Nvd063" target="_blank"
                                        class="w-11 h-11 bg-slate-800 hover:bg-slate-700 rounded-2xl flex items-center justify-center text-2xl transition">
                                        <i class="fab fa-github"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/in/naveed-ahmed-752831251/" target="_blank"
                                        class="w-11 h-11 bg-slate-800 hover:bg-slate-700 rounded-2xl flex items-center justify-center text-2xl transition">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Copyright -->
                <div class="mt-16 pt-8 border-t border-slate-700/50 text-center">
                    <p class="mono text-xs text-slate-500">
                        © {{ date('Y') }} Naveed Ahmed. Crafted with passion in Pakistan.
                    </p>
                </div>
            </div>
        </div>
    </footer>

@endsection