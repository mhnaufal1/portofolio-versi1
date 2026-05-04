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
                    <a href="{{ route('project') }}" class="px-8 py-4 rounded-xl gradient-bg text-white font-semibold text-lg hover:shadow-lg hover:shadow-primary/40 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2">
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
