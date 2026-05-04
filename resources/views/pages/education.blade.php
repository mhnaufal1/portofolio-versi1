@extends('layouts.app')

@section('content')

<!-- EDUCATION SECTION -->
<section id="education" class="py-32 relative z-10">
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

@endsection
