@extends('layouts.app')

@section('content')

<!-- PROJECTS SECTION -->
<section id="projects" class="py-32 relative z-10">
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

        <!-- Tempat Kartu Project Muncul -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            {{-- Memulai Perulangan Data dari Database --}}
            @foreach($data_project as $item)
            <div class="glass-card rounded-3xl overflow-hidden hover-up group border border-slate-700/50" data-aos="fade-up" data-aos-delay="100">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent z-10 opacity-80"></div>
                    
                    {{-- Gambar dinamis. Jika belum ada kolom image di database, ini akan memakai gambar default --}}
                    <img src="{{ asset('images/' . ($item->image ?? 'brosurpmb.png')) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    
                    <div class="absolute top-4 right-4 z-20 flex gap-2">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-900/80 text-white backdrop-blur-md border border-white/10">
                            <i class="fas fa-tag mr-1"></i> {{ $item->category ?? 'Portfolio' }}
                        </span>
                    </div>
                </div>
                <div class="p-8 relative">
                    <!-- Tech Stack Float (Dibuat mengikuti warna branding dari database) -->
                    <div class="flex items-center gap-2 mb-4 absolute -top-8 left-8 z-20">
                        <span class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center shadow-lg" style="color: {{ $item->branding_color ?? '#38bdf8' }}">
                            <i class="fas fa-star text-lg"></i>
                        </span>
                    </div>
                    
                    <div class="pt-4">
                        {{-- Judul Project --}}
                        <h3 class="text-2xl font-bold mb-3 text-white group-hover:text-primary transition-colors">
                            {{ $item->title }}
                        </h3>
                        
                        {{-- Deskripsi Project --}}
                        <p class="text-slate-400 text-sm mb-6 line-clamp-3 leading-relaxed">
                            {{ $item->description }}
                        </p>
                        
                        {{-- Link Project --}}
                        <a href="{{ $item->link ?? '#' }}" target="_blank" class="inline-flex items-center text-primary font-bold text-sm tracking-wide uppercase hover:text-white transition-colors">
                            Detail Project <i class="fas fa-long-arrow-alt-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            {{-- Akhir Perulangan --}}

        </div>
    </div>
</section>

@endsection