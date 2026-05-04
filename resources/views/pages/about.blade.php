@extends('layouts.app')

@section('content')

<!-- ABOUT SECTION -->
<section id="about" class="py-32 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-black mb-4">Tentang <span class="gradient-text">Saya</span></h2>
            <div class="w-24 h-1.5 gradient-bg mx-auto rounded-full"></div>
        </div>

        <div class="glass-card rounded-3xl p-8 md:p-12 hover-up" data-aos="fade-up" data-aos-delay="100">
            <div class="flex flex-col md:flex-row gap-10 items-center">
                <div class="md:w-1/3 flex justify-center">
                    <div class="relative w-32 h-32 md:w-40 md:h-40">
                        <div class="absolute inset-0 gradient-bg rounded-3xl transform rotate-6 opacity-50"></div>
                        <div class="absolute inset-0 bg-slate-800 rounded-3xl border border-slate-600 flex items-center justify-center transform -rotate-3 hover:rotate-0 transition-transform duration-300 z-10">
                            <i class="fas fa-user-astronaut text-5xl md:text-6xl gradient-text"></i>
                        </div>
                    </div>
                </div>
                <div class="md:w-2/3">
                    <h3 class="text-2xl font-bold text-white mb-4">Membangun Pengalaman Digital <span class="text-primary">Terbaik</span></h3>
                    <p class="text-lg text-slate-300 leading-relaxed mb-8">
                        Saya adalah mahasiswa yang bersemangat dalam menggabungkan estetika visual desain dengan logika pemrograman. Dengan latar belakang di Teknik Informatika, saya berusaha menciptakan solusi digital yang tidak hanya fungsional, andal dalam performa, tetapi juga memberikan pengalaman pengguna yang sangat intuitif dan berkesan secara visual.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="px-5 py-3 rounded-xl bg-slate-800/50 border border-slate-700 backdrop-blur-md flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center text-primary"><i class="fas fa-graduation-cap"></i></div>
                            <span class="font-medium text-white">Informatika</span>
                        </div>
                        <div class="px-5 py-3 rounded-xl bg-slate-800/50 border border-slate-700 backdrop-blur-md flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center text-secondary"><i class="fas fa-palette"></i></div>
                            <span class="font-medium text-white">UI/UX Design</span>
                        </div>
                        <div class="px-5 py-3 rounded-xl bg-slate-800/50 border border-slate-700 backdrop-blur-md flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-pink-500/20 flex items-center justify-center text-pink-500"><i class="fas fa-code"></i></div>
                            <span class="font-medium text-white">Development</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- EXPERIENCE & ORGANIZATION SECTION -->
<section id="experience" class="py-24 bg-slate-900/40 border-y border-white/5 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid md:grid-cols-2 gap-16">
            
            <!-- Experience -->
            <div data-aos="fade-right">
                <div class="mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold flex items-center gap-4 text-white">
                        <div class="p-3 rounded-xl bg-primary/10 text-primary"><i class="fas fa-briefcase"></i></div>
                        Pengalaman Kerja
                    </h2>
                </div>
                
                <div class="space-y-6">
                    <div class="glass-card p-8 rounded-2xl border-l-4 border-l-primary hover-up group relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500 text-6xl">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Graphic Design</h3>
                        <div class="inline-block px-3 py-1 rounded-md bg-primary/20 text-primary font-semibold text-sm mb-4">Gress Collection</div>
                        <p class="text-slate-400 leading-relaxed relative z-10">Merancang desain grafis kreatif untuk pemenuhan kebutuhan promosi, branding identity, dan materi komunikasi visual perusahaan.</p>
                    </div>

                    <div class="glass-card p-8 rounded-2xl border-l-4 border-l-secondary hover-up group relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500 text-6xl">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Multimedia Intern</h3>
                        <div class="inline-block px-3 py-1 rounded-md bg-secondary/20 text-secondary font-semibold text-sm mb-4">EMY Studio</div>
                        <p class="text-slate-400 leading-relaxed relative z-10">Terlibat aktif dalam proses produksi konten multimedia, editing video, dan pembuatan aset visual berstandar profesional.</p>
                    </div>
                </div>
            </div>

            <!-- Organization -->
            <div data-aos="fade-left" data-aos-delay="150">
                <div class="mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold flex items-center gap-4 text-white">
                        <div class="p-3 rounded-xl bg-secondary/10 text-secondary"><i class="fas fa-users"></i></div>
                        Organisasi
                    </h2>
                </div>
                
                <div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-1 before:bg-gradient-to-b before:from-primary before:via-secondary before:to-transparent before:opacity-30">
                    
                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-slate-900 border-4 border-primary text-primary shadow-[0_0_15px_rgba(56,189,248,0.5)] shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                            <i class="fas fa-star text-lg"></i>
                        </div>
                        <div class="glass-card w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] p-6 rounded-2xl shadow hover-up">
                            <div class="text-xl font-bold text-white mb-1">Pengurus</div>
                            <div class="text-primary font-medium text-sm">UKM Computer Education</div>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-slate-900 border-4 border-secondary text-secondary shadow-[0_0_15px_rgba(99,102,241,0.5)] shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                            <i class="fas fa-handshake text-lg"></i>
                        </div>
                        <div class="glass-card w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] p-6 rounded-2xl shadow hover-up">
                            <div class="text-xl font-bold text-white mb-1">Div. DOKOMINFO</div>
                            <div class="text-secondary font-medium text-sm">HIMASANTIKA</div>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-slate-900 border-4 border-pink-500 text-pink-500 shadow-[0_0_15px_rgba(236,72,153,0.5)] shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                            <i class="fas fa-user-tie text-lg"></i>
                        </div>
                        <div class="glass-card w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] p-6 rounded-2xl shadow hover-up">
                            <div class="text-xl font-bold text-white mb-1">Duta PMB</div>
                            <div class="text-pink-500 font-medium text-sm">Campus Ambassador</div>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-slate-900 border-4 border-blue-400 text-blue-400 shadow-[0_0_15px_rgba(96,165,250,0.5)] shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                            <i class="fab fa-google text-lg"></i>
                        </div>
                        <div class="glass-card w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] p-6 rounded-2xl shadow hover-up">
                            <div class="text-xl font-bold text-white mb-1">Student Ambassador</div>
                            <div class="text-blue-400 font-medium text-sm">Google</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- SKILLS SECTION -->
<section id="skills" class="py-24 relative z-10 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-black mb-4">Keahlian <span class="gradient-text">Saya</span></h2>
            <div class="w-24 h-1.5 gradient-bg mx-auto rounded-full"></div>
            <p class="mt-6 text-slate-400 max-w-2xl mx-auto text-lg">Perpaduan seimbang antara kreativitas, manajemen, dan kemampuan teknis.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
            
            <!-- Soft Skills -->
            <div class="glass-card p-10 rounded-3xl hover-up relative overflow-hidden" data-aos="zoom-in-right">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-primary/10 rounded-full blur-3xl"></div>
                <h3 class="text-2xl font-bold mb-8 flex items-center text-white"><i class="fas fa-brain mr-4 text-primary text-3xl"></i> Soft Skills</h3>
                <div class="space-y-8 relative z-10">
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-base font-semibold text-white">Leadership</span>
                            <span class="text-base font-bold text-primary">90%</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-3 border border-slate-700">
                            <div class="bg-gradient-to-r from-primary to-blue-500 h-full rounded-full relative" style="width: 90%">
                                <div class="absolute top-0 right-0 bottom-0 w-4 bg-white/30 rounded-full animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-base font-semibold text-white">Communication</span>
                            <span class="text-base font-bold text-primary">85%</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-3 border border-slate-700">
                            <div class="bg-gradient-to-r from-primary to-blue-500 h-full rounded-full relative" style="width: 85%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-base font-semibold text-white">Problem Solving</span>
                            <span class="text-base font-bold text-primary">85%</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-3 border border-slate-700">
                            <div class="bg-gradient-to-r from-primary to-blue-500 h-full rounded-full relative" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hard Skills -->
            <div class="glass-card p-10 rounded-3xl hover-up relative overflow-hidden" data-aos="zoom-in-left">
                <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-secondary/10 rounded-full blur-3xl"></div>
                <h3 class="text-2xl font-bold mb-8 flex items-center text-white"><i class="fas fa-laptop-code mr-4 text-secondary text-3xl"></i> Hard Skills</h3>
                <div class="grid grid-cols-2 gap-4 relative z-10">
                    <div class="bg-slate-800/80 rounded-2xl p-6 flex flex-col items-center justify-center text-center hover:bg-slate-700 transition-all duration-300 border border-slate-700 hover:border-primary group">
                        <i class="fas fa-pen-nib text-4xl text-primary mb-4 group-hover:scale-110 transition-transform"></i>
                        <span class="font-bold text-slate-200">UI/UX Design</span>
                    </div>
                    <div class="bg-slate-800/80 rounded-2xl p-6 flex flex-col items-center justify-center text-center hover:bg-slate-700 transition-all duration-300 border border-slate-700 hover:border-secondary group">
                        <i class="fas fa-bezier-curve text-4xl text-secondary mb-4 group-hover:scale-110 transition-transform"></i>
                        <span class="font-bold text-slate-200">Graphic Design</span>
                    </div>
                    <div class="bg-slate-800/80 rounded-2xl p-6 flex flex-col items-center justify-center text-center hover:bg-slate-700 transition-all duration-300 border border-slate-700 hover:border-red-500 group">
                        <i class="fab fa-laravel text-4xl text-red-500 mb-4 group-hover:scale-110 transition-transform"></i>
                        <span class="font-bold text-slate-200">Web Programming</span>
                    </div>
                    <div class="bg-slate-800/80 rounded-2xl p-6 flex flex-col items-center justify-center text-center hover:bg-slate-700 transition-all duration-300 border border-slate-700 hover:border-blue-500 group">
                        <i class="fab fa-python text-4xl text-blue-500 mb-4 group-hover:scale-110 transition-transform"></i>
                        <span class="font-bold text-slate-200">Python</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
