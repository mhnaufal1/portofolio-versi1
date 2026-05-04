@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<section id="home" class="min-h-screen flex items-center justify-center pt-20 pb-10 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Animated Gradients Background -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-primary rounded-full mix-blend-multiply filter blur-[128px] opacity-40 animate-blob"></div>
    <div class="absolute top-40 right-10 w-72 h-72 bg-secondary rounded-full mix-blend-multiply filter blur-[128px] opacity-40 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-20 left-1/2 -translate-x-1/2 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-4000"></div>

    <div class="max-w-7xl mx-auto w-full">
        <div class="flex flex-col-reverse lg:flex-row items-center justify-between gap-16">
            
            <!-- Hero Text -->
            <div class="lg:w-3/5 text-center lg:text-left z-10" data-aos="fade-right" data-aos-delay="200">
                <div class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-slate-800/50 border border-slate-700/50 backdrop-blur-sm text-sm font-medium text-slate-300 mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    Welcome to my portfolio
                </div>
                <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-4 leading-tight">
                    Hi, I'm <br>
                    <span class="gradient-text">Mohammad Hafiz Naufal</span>
                </h1>
                <h2 class="text-xl md:text-2xl font-medium text-slate-300 mb-6 flex flex-wrap justify-center lg:justify-start gap-2">
                    <span class="text-white bg-white/10 px-3 py-1 rounded-md">UI/UX Designer</span> 
                    <span class="text-white bg-white/10 px-3 py-1 rounded-md">Graphic Designer</span> 
                    <span class="text-white bg-white/10 px-3 py-1 rounded-md">Developer</span>
                </h2>
                <p class="text-lg text-slate-400 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Mahasiswa Teknik Informatika yang memiliki minat di UI/UX Design, pengembangan aplikasi, dan desain grafis. Aktif dalam organisasi dan memiliki kemampuan leadership serta komunikasi yang baik.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#projects" class="px-8 py-4 rounded-xl gradient-bg text-white font-semibold text-lg hover:shadow-lg hover:shadow-primary/40 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        Lihat Project <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="#contact" class="px-8 py-4 rounded-xl glass-card text-white font-semibold text-lg hover:bg-white/10 transition-all duration-300 text-center flex items-center justify-center gap-2 hover:-translate-y-1">
                        Hubungi Saya <i class="fas fa-envelope text-sm text-slate-400"></i>
                    </a>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="lg:w-2/5 z-10" data-aos="fade-left" data-aos-delay="400">
                <div class="relative w-64 h-64 md:w-80 md:h-80 mx-auto">
                    <!-- Glow behind image -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary to-secondary rounded-full blur-2xl opacity-50 animate-pulse"></div>
                    <!-- Image container -->
                    <div class="relative w-full h-full rounded-full p-2 bg-slate-800 border border-slate-700 shadow-2xl">
                        <img src="{{ asset('images/profile.png') }}" alt="Mohammad Hafiz Naufal" class="w-full h-full object-cover rounded-full grayscale-[20%] hover:grayscale-0 transition-all duration-500">
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-4 -right-4 glass-card p-4 rounded-2xl animate-bounce" style="animation-duration: 3s;">
                        <div class="flex items-center gap-3">
                            <div class="text-primary text-2xl"><i class="fab fa-laravel"></i></div>
                            <div>
                                <div class="text-xs text-slate-400">Tech Enthusiast</div>
                                <div class="text-sm font-bold text-white">Fullstack & Design</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="py-24 relative z-10">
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

<!-- EDUCATION SECTION -->
<section id="education" class="py-24 border-t border-white/5 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-black mb-4">Riwayat <span class="gradient-text">Pendidikan</span></h2>
            <div class="w-24 h-1.5 gradient-bg mx-auto rounded-full"></div>
        </div>

        <div class="max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card rounded-3xl p-8 md:p-12 hover-up relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-primary/10 rounded-full blur-3xl group-hover:bg-primary/20 transition-all duration-500"></div>
                
                <div class="flex flex-col md:flex-row gap-8 items-center md:items-start relative z-10">
                    <div class="flex-shrink-0 w-24 h-24 md:w-32 md:h-32 rounded-3xl bg-slate-800/80 flex items-center justify-center border border-slate-700 p-4 transform group-hover:rotate-3 transition-transform duration-300">
                        <i class="fas fa-university text-5xl md:text-6xl text-primary"></i>
                    </div>
                    
                    <div class="text-center md:text-left mt-4 md:mt-0">
                        <div class="inline-flex items-center gap-2 py-1 px-3 rounded-full bg-primary/20 text-xs font-bold text-primary border border-primary/30 mb-4">
                            <i class="fas fa-calendar-alt"></i> Sedang Menempuh Pendidikan
                        </div>
                        <h3 class="text-2xl md:text-3xl font-bold text-white mb-2 group-hover:text-primary transition-colors">Universitas Muhammadiyah Cirebon</h3>
                        <h4 class="text-xl text-slate-300 font-medium mb-4">Fakultas Teknik</h4>
                        
                        <div class="flex items-center justify-center md:justify-start gap-3">
                            <span class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center text-secondary"><i class="fas fa-code-branch text-sm"></i></span>
                            <span class="text-lg font-semibold text-secondary">Program Studi Teknik Informatika</span>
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
<section id="skills" class="py-24 relative z-10">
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

<!-- PROJECTS SECTION -->
<section id="projects" class="py-24 bg-slate-900/40 border-y border-white/5 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6" data-aos="fade-up">
            <div>
                <h2 class="text-4xl md:text-5xl font-black mb-4">Project <span class="gradient-text">Terbaru</span></h2>
                <div class="w-24 h-1.5 gradient-bg rounded-full"></div>
                <p class="mt-6 text-slate-400 text-lg">Beberapa karya digital dan desain yang telah saya buat.</p>
            </div>
            <a href="#" class="inline-flex items-center px-6 py-3 rounded-full border border-slate-600 hover:border-primary text-white hover:text-primary transition-colors glass-card whitespace-nowrap">
                Lihat Semua Karya <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Project 1 -->
            <div class="glass-card rounded-3xl overflow-hidden hover-up group border border-slate-700/50" data-aos="fade-up" data-aos-delay="100">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent z-10 opacity-80"></div>
                    <img src="{{ asset('images/brosurpmb.png') }}" alt="Desain Brosur PMB UMC 2026" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    
                    <div class="absolute top-4 right-4 z-20 flex gap-2">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-900/80 text-white backdrop-blur-md border border-white/10"><i class="fas fa-image mr-1"></i> Design</span>
                    </div>
                </div>
                <div class="p-8 relative">
                    <!-- Tech Stack Float -->
                    <div class="flex items-center gap-2 mb-4 absolute -top-8 left-8 z-20">
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-green-500 shadow-lg" title="Corel Draw / Design Tools"><i class="fas fa-pen-nib text-lg"></i></span>
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-pink-500 shadow-lg" title="Graphic Design"><i class="fas fa-palette text-lg"></i></span>
                    </div>
                    
                    <div class="pt-4">
                        <h3 class="text-2xl font-bold mb-3 text-white group-hover:text-primary transition-colors">Desain Brosur PMB UMC 2026</h3>
                        <p class="text-slate-400 text-sm mb-6 line-clamp-3 leading-relaxed">
                            Desain brosur promosi cetak massal 15 ribu lembar lebih untuk keperluan Penerimaan Mahasiswa Baru di Universitas Muhammadiyah Cirebon (UMC) tahun 2026.
                        </p>
                        <a href="#" class="inline-flex items-center text-primary font-bold text-sm tracking-wide uppercase hover:text-white transition-colors">
                            Detail Project <i class="fas fa-long-arrow-alt-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="glass-card rounded-3xl overflow-hidden hover-up group border border-slate-700/50" data-aos="fade-up" data-aos-delay="200">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent z-10 opacity-80"></div>
                    <img src="{{ asset('images/project2.jpg') }}" alt="UI Design Mobile" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    
                    <div class="absolute top-4 right-4 z-20 flex gap-2">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-900/80 text-white backdrop-blur-md border border-white/10"><i class="fas fa-code mr-1"></i> Live App</span>
                    </div>
                </div>
                <div class="p-8 relative">
                    <div class="flex items-center gap-2 mb-4 absolute -top-8 left-8 z-20">
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-orange-500 shadow-lg" title="HTML5"><i class="fab fa-html5 text-lg"></i></span>
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-blue-500 shadow-lg" title="CSS3"><i class="fab fa-css3-alt text-lg"></i></span>
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-yellow-500 shadow-lg" title="JavaScript"><i class="fab fa-js text-lg"></i></span>
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-blue-400 shadow-lg" title="MySQL"><i class="fas fa-database text-lg"></i></span>
                    </div>
                    
                    <div class="pt-4">
                        <h3 class="text-2xl font-bold mb-3 text-white group-hover:text-secondary transition-colors">Paletica Nest</h3>
                        <p class="text-slate-400 text-sm mb-6 line-clamp-3 leading-relaxed">
                            Membuat website Color Palette dan asisten desain untuk memudahkan desainer yang sudah terintegrasi dengan GEMINI AI menggunakan API.
                        </p>
                        <a href="#" class="inline-flex items-center text-secondary font-bold text-sm tracking-wide uppercase hover:text-white transition-colors">
                            Lihat Prototype <i class="fas fa-long-arrow-alt-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="glass-card rounded-3xl overflow-hidden hover-up group border border-slate-700/50" data-aos="fade-up" data-aos-delay="300">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent z-10 opacity-80"></div>
                    <img src="{{ asset('images/uiuxkemahasiswaan.png') }}" alt="Website Portfolio" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    
                    <div class="absolute top-4 right-4 z-20 flex gap-2">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-900/80 text-white backdrop-blur-md border border-white/10"><i class="fab fa-figma mr-1"></i> UI Design</span>
                    </div>
                </div>
                <div class="p-8 relative">
                    <div class="flex items-center gap-2 mb-4 absolute -top-8 left-8 z-20">
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-pink-500 shadow-lg" title="Figma"><i class="fab fa-figma text-lg"></i></span>
                    </div>
                    
                    <div class="pt-4">
                        <h3 class="text-2xl font-bold mb-3 text-white group-hover:text-primary transition-colors">UI/UX Kemahasiswaan UMC</h3>
                        <p class="text-slate-400 text-sm mb-6 line-clamp-3 leading-relaxed">
                            Membuat desain antarmuka UI/UX yang modern menggunakan FIGMA untuk purwarupa desain website Kemahasiswaan Universitas Muhammadiyah Cirebon.
                        </p>
                        <a href="#" class="inline-flex items-center text-primary font-bold text-sm tracking-wide uppercase hover:text-white transition-colors">
                            Source Code <i class="fas fa-long-arrow-alt-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="py-32 relative z-10 overflow-hidden">
    <!-- Decor bg -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-4xl bg-gradient-to-r from-primary/10 to-secondary/10 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-20" data-aos="zoom-in">
        <h2 class="text-4xl md:text-5xl font-black mb-4">Mari <span class="gradient-text">Terhubung</span></h2>
        <div class="w-24 h-1.5 gradient-bg mx-auto rounded-full mb-8"></div>
        <p class="text-slate-300 mb-12 max-w-2xl mx-auto text-lg leading-relaxed">
            Tertarik untuk berkolaborasi, berdiskusi tentang UI/UX, atau memiliki proyek menarik? Jangan ragu untuk menyapa melalui kontak di bawah ini.
        </p>

        <div class="flex flex-wrap justify-center gap-6">
            <a href="mailto:email@example.com" class="w-16 h-16 rounded-2xl glass-card flex items-center justify-center text-2xl text-slate-300 hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-2 hover:shadow-[0_10px_20px_rgba(56,189,248,0.4)] border border-slate-700 tooltip" title="Email">
                <i class="fas fa-envelope"></i>
            </a>
            <a href="https://www.instagram.com/hafiznaufal.278/" target="_blank" class="w-16 h-16 rounded-2xl glass-card flex items-center justify-center text-2xl text-slate-300 hover:bg-pink-600 hover:text-white transition-all duration-300 transform hover:-translate-y-2 hover:shadow-[0_10px_20px_rgba(219,39,119,0.4)] border border-slate-700 tooltip" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://wa.me/+6285900275584" target="_blank" class="w-16 h-16 rounded-2xl glass-card flex items-center justify-center text-2xl text-slate-300 hover:bg-green-500 hover:text-white transition-all duration-300 transform hover:-translate-y-2 hover:shadow-[0_10px_20px_rgba(34,197,94,0.4)] border border-slate-700 tooltip" title="WhatsApp">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="https://www.linkedin.com/in/hafiz-naufal-189066286/" target="_blank" class="w-16 h-16 rounded-2xl glass-card flex items-center justify-center text-2xl text-slate-300 hover:bg-blue-600 hover:text-white transition-all duration-300 transform hover:-translate-y-2 hover:shadow-[0_10px_20px_rgba(37,99,235,0.4)] border border-slate-700 tooltip" title="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://github.com" target="_blank" class="w-16 h-16 rounded-2xl glass-card flex items-center justify-center text-2xl text-slate-300 hover:bg-white hover:text-slate-900 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-[0_10px_20px_rgba(255,255,255,0.2)] border border-slate-700 tooltip" title="GitHub">
                <i class="fab fa-github"></i>
            </a>
        </div>
        
        <div class="mt-16 inline-block p-1 rounded-2xl gradient-bg">
            <a href="#" class="block bg-slate-900 hover:bg-slate-800 transition-colors px-8 py-4 rounded-[14px] font-bold text-white flex items-center gap-3">
                <i class="fas fa-download"></i> TERIMAKASIH
            </a>
        </div>
    </div>
</section>

@endsection
