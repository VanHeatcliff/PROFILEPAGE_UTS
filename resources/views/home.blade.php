@extends('layouts.app')
@section('title', 'Home')

@section('content')

{{-- ═══════════ HERO ═══════════ --}}
<section class="max-w-5xl mx-auto px-6">
  <div class="grid grid-cols-[1fr_260px] min-h-[420px] border-b border-slate-100">

    {{-- Teks kiri --}}
    <div class="py-16 pr-12 flex flex-col justify-center">
      <div class="flex items-center gap-2 mb-5 reveal">
        <span class="w-2 h-2 rounded-full bg-emerald-500 dot-pulse"></span>
        <span class="text-xs text-emerald-600 font-medium tracking-wide">
          Available for new portofolio
        </span>
      </div>

      <h1 class="text-5xl font-light text-slate-900 leading-tight mb-2 reveal delay-100">
        Hi, saya<br>
        <span class="font-semibold text-blue-600 cursor">Faiz Azzam Attanthowi</span>
      </h1>

      <p class="text-xs text-slate-400 tracking-widest mb-5 reveal delay-200">
        FULL STACK DEVELOPER &nbsp;·&nbsp; BACKEND SPECIALIST
      </p>

      <p class="text-sm text-slate-500 leading-relaxed max-w-sm mb-8 reveal delay-200">
        Saya adalah Backend Developer yang bersemangat dalam membangun sistem yang efisien dan skalabel. Saya memiliki pengalaman merancang backend Laravel yang terintegrasi dengan AI untuk digitalisasi sistem pemesanan Hotel Arca di Lombok, serta merancang infrastruktur data untuk Chloris-AI, sebuah aplikasi cerdas pendeteksi tanaman. Selain tangguh di ekosistem PHP, saya juga aktif mengembangkan API berkinerja tinggi menggunakan Go (Golang) 
      </p>

      <div class="flex gap-3 mb-8 reveal delay-300">
        <a href="{{ route('portfolio') }}"
           class="btn-ripple bg-blue-600 hover:bg-blue-700 text-white text-sm
                  px-6 py-3 rounded-lg transition-all hover:-translate-y-0.5">
          Lihat Portfolio
        </a>
        <a href="/cv.pdf" download
           class="btn-ripple bg-white text-blue-600 border border-blue-200 text-sm
                  px-6 py-3 rounded-lg hover:bg-blue-50 transition-all">
          Download CV
        </a>
      </div>

      <div class="flex flex-wrap gap-2 reveal delay-400">
        @foreach([
          ['Laravel',    '#ef4444'],
          ['Vue.js',     '#42b883'],
          ['TailwindCSS','#38bdf8'],
          ['MySQL',      '#f59e0b'],
          ['Redis',      '#dc382d'],
        ] as [$label, $color])
        <span class="skill-tag flex items-center gap-2 bg-slate-50 border border-slate-200
                     text-slate-500 text-xs px-3 py-1.5 rounded-full cursor-default">
          <span class="w-1.5 h-1.5 rounded-full" style="background:{{ $color }}"></span>
          {{ $label }}
        </span>
        @endforeach
      </div>
    </div>

    {{-- Panel kanan: foto + stats + sosial --}}
    <div class="bg-slate-50 border-l border-slate-100 flex flex-col items-center
                justify-center gap-5 py-10 px-6">

      {{-- Avatar --}}
      <div class="relative float-anim reveal delay-300">
        <div class="w-36 h-36 rounded-full border-2 ring-pulse flex items-center justify-center">
          <div class="w-[122px] h-[122px] rounded-full bg-blue-100 overflow-hidden
                      flex flex-col items-center justify-center">
            {{--
              Ganti konten di bawah ini dengan foto asli:
              <img src="{{ asset('images/photo.jpg') }}" class="w-full h-full object-cover" alt="Foto">
            --}}
            <div class="w-10 h-10 bg-blue-300 rounded-full"></div>
            <div class="w-[68px] h-9 bg-blue-300 rounded-t-[40px] mt-1.5"></div>
          </div>
        </div>
        <span class="absolute bottom-1 right-1 w-5 h-5 bg-emerald-500 rounded-full
                     border-2 border-slate-50 flex items-center justify-center">
          <svg class="w-2.5 h-2.5" fill="none" stroke="white" stroke-width="2.5"
               viewBox="0 0 10 10">
            <polyline points="2,5 4,7 8,3"/>
          </svg>
        </span>
      </div>

      {{-- Stat grid --}}
      <div class="grid grid-cols-2 gap-2 w-full reveal delay-400">
        @foreach([
          ['5+', 'Tahun exp'],
          ['40+', 'Project'],
          ['98%', 'Satisfied'],
          ['12', 'Artikel'],
        ] as [$num, $label])
        <div class="bg-white border border-slate-100 rounded-xl p-3 text-center">
          <div class="text-xl font-semibold text-blue-600">{{ $num }}</div>
          <div class="text-[11px] text-slate-400 mt-0.5">{{ $label }}</div>
        </div>
        @endforeach
      </div>

      {{-- Sosial --}}
      <div class="flex gap-2 reveal delay-500">
        @foreach([
          ['GitHub',   'M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.868-.013-1.703-2.782.603-3.369-1.342-3.369-1.342-.454-1.155-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.202 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z'],
          ['LinkedIn', 'M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z M4 6a2 2 0 100-4 2 2 0 000 4z'],
          ['Twitter',  'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'],
        ] as [$name, $path])
        <a title="{{ $name }}"
           class="w-9 h-9 bg-white border border-slate-200 rounded-lg flex items-center
                  justify-center hover:border-blue-300 hover:bg-blue-50 transition-all group">
          <svg class="w-4 h-4 fill-slate-400 group-hover:fill-blue-500 transition-colors"
               viewBox="0 0 24 24">
            <path d="{{ $path }}"/>
          </svg>
        </a>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- ═══════════ ABOUT ═══════════ --}}
<section id="about" class="max-w-5xl mx-auto px-6 py-16 border-b border-slate-100">
  <p class="text-xs text-blue-500 tracking-widest font-medium mb-2 reveal">ABOUT ME</p>
  <h2 class="text-2xl font-light text-slate-900 mb-8 reveal delay-100">
    Kenapa bekerja sama dengan saya?
  </h2>
  <div class="grid grid-cols-2 gap-3 mb-6">
    @foreach([
      ['M2 3h20v14H2z M8 21h8M12 17v4', 'Clean code & best practice',
       'Menulis kode yang mudah dibaca, di-maintain, dan di-scale — mengikuti prinsip SOLID dan design pattern.'],
      ['M13 2L3 14h9l-1 8 10-12h-9l1-8z', 'Performa & optimasi',
       'Pengalaman tuning N+1 query, caching Redis, dan arsitektur efisien untuk traffic tinggi.'],
      ['M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z M12 6v6l4 2', 'Delivery tepat waktu',
       'Metodologi Agile, estimasi realistis, dan komunikasi transparan sepanjang project.'],
      ['M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 11a4 4 0 100-8 4 4 0 000 8z M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75', 'Kolaborasi tim',
       'Berpengalaman remote & on-site. Aktif code review, dokumentasi, dan mentoring junior dev.'],
    ] as $i => [$icon, $title, $desc])
    <div class="reveal delay-{{ ($i+1)*100 }} bg-white border border-slate-100 rounded-xl p-5
                hover:border-blue-200 hover:-translate-y-1 transition-all cursor-default group">
      <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center mb-3
                  group-hover:bg-blue-100 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="#3b82f6" stroke-width="1.5"
             viewBox="0 0 24 24">
          <path d="{{ $icon }}"/>
        </svg>
      </div>
      <h3 class="text-sm font-medium text-slate-800 mb-1.5">{{ $title }}</h3>
      <p class="text-xs text-slate-500 leading-relaxed">{{ $desc }}</p>
    </div>
    @endforeach
  </div>
  <div class="flex flex-wrap gap-2 reveal delay-500">
    @foreach(['Laravel 11','PHP 8.3','Vue 3','Inertia.js','Livewire','Filament',
              'TailwindCSS','MySQL','Redis','Docker','Nginx','GitHub Actions'] as $sk)
    <span class="skill-tag bg-slate-50 border border-slate-200 text-slate-500
                 text-xs px-3 py-1.5 rounded-md cursor-default">
      {{ $sk }}
    </span>
    @endforeach
  </div>
</section>

{{-- ═══════════ PORTFOLIO ═══════════ --}}
<section class="max-w-5xl mx-auto px-6 py-16 border-b border-slate-100 bg-slate-50/50">
  <div class="flex justify-between items-end mb-8">
    <div class="reveal">
      <p class="text-xs text-blue-500 tracking-widest font-medium mb-2">PORTFOLIO</p>
      <h2 class="text-2xl font-light text-slate-900">Project pilihan</h2>
    </div>
    <a href="{{ route('portfolio') }}"
       class="reveal text-sm text-blue-500 hover:text-blue-700 flex items-center gap-1
              group transition-colors">
      Lihat semua
      <span class="group-hover:translate-x-1 transition-transform inline-block">→</span>
    </a>
  </div>
  <div class="grid grid-cols-3 gap-4">
    @foreach($featuredProjects as $i => $project)
    <a href="{{ route('portfolio.show', $project) }}"
       class="proj-card reveal delay-{{ ($i+1)*100 }} bg-white border border-slate-100
              rounded-xl overflow-hidden group block">
      <div class="h-24 flex items-center justify-center relative
                  {{ $loop->index === 0 ? 'bg-blue-50' : ($loop->index === 1 ? 'bg-sky-50' : 'bg-emerald-50') }}">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center
                    {{ $loop->index === 0 ? 'bg-blue-100' : ($loop->index === 1 ? 'bg-sky-100' : 'bg-emerald-100') }}">
          <svg class="w-5 h-5" fill="none" stroke-width="1.5" viewBox="0 0 24 24"
               stroke="{{ $loop->index === 0 ? '#1d4ed8' : ($loop->index === 1 ? '#0369a1' : '#15803d') }}">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
          </svg>
        </div>
        <div class="absolute top-2.5 right-3 flex gap-1">
          @foreach(range(1,3) as $d)
          <span class="w-1.5 h-1.5 rounded-full bg-current opacity-30"
                style="color:{{ $loop->parent->index === 0 ? '#3b82f6' : ($loop->parent->index === 1 ? '#0ea5e9' : '#10b981') }}">
          </span>
          @endforeach
        </div>
      </div>
      <div class="p-4">
        <h3 class="text-sm font-medium text-slate-800 mb-1
                   group-hover:text-blue-600 transition-colors">
          {{ $project->title }}
        </h3>
        <p class="text-xs text-slate-400 mb-3 leading-relaxed">{{ $project->description }}</p>
        <div class="flex gap-1.5 flex-wrap">
          @foreach(array_slice($project->tech_stack ?? [], 0, 3) as $tech)
          <span class="text-[11px] px-2 py-0.5 rounded bg-blue-50 text-blue-600">
            {{ $tech }}
          </span>
          @endforeach
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>

{{-- ═══════════ BLOG ═══════════ --}}
<section class="max-w-5xl mx-auto px-6 py-16 border-b border-slate-100">
  <div class="flex justify-between items-end mb-8">
    <div class="reveal">
      <p class="text-xs text-blue-500 tracking-widest font-medium mb-2">BLOG</p>
      <h2 class="text-2xl font-light text-slate-900">Artikel terbaru</h2>
    </div>
    <a href="{{ route('blog.index') }}"
       class="reveal text-sm text-blue-500 hover:text-blue-700 flex items-center gap-1 group">
      Semua artikel
      <span class="group-hover:translate-x-1 transition-transform inline-block">→</span>
    </a>
  </div>
  <div class="flex flex-col divide-y divide-slate-100 border border-slate-100 rounded-xl overflow-hidden">
    @foreach($latestPosts as $i => $post)
    <a href="{{ route('blog.show', $post) }}"
       class="blog-item reveal delay-{{ ($i+1)*100 }} flex justify-between items-center
              px-5 py-4 bg-white hover:bg-slate-50 transition-colors group">
      <div>
        <span class="inline-block text-[11px] font-medium text-blue-600 bg-blue-50
                     px-2 py-0.5 rounded mb-1.5">
          {{ $post->category }}
        </span>
        <p class="text-sm font-medium text-slate-800 group-hover:text-blue-600 transition-colors">
          {{ $post->title }}
        </p>
        <p class="text-xs text-slate-400 mt-1">{{ $post->reading_time }} min read</p>
      </div>
      <div class="flex flex-col items-end gap-2 ml-4 flex-shrink-0">
        <span class="text-xs text-slate-400">
          {{ $post->published_at->format('M j, Y') }}
        </span>
        <div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center
                    group-hover:bg-blue-100 transition-colors">
          <svg class="w-3 h-3 blog-arrow-icon" fill="none"
               stroke="{{ '#94a3b8' }}" stroke-width="2" viewBox="0 0 12 12">
            <path d="M2 6h8M6 2l4 4-4 4"/>
          </svg>
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>

{{-- ═══════════ CONTACT ═══════════ --}}
<section class="max-w-5xl mx-auto px-6 py-16 bg-slate-50/50">
  <div class="reveal mb-8">
    <p class="text-xs text-blue-500 tracking-widest font-medium mb-2">CONTACT</p>
    <h2 class="text-2xl font-light text-slate-900">Mulai percakapan</h2>
  </div>
  <div class="grid grid-cols-[1fr_1.5fr] gap-6">
    <div class="flex flex-col gap-3 reveal delay-100">
      @foreach([
        ['M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z M22 6l-10 7L2 6',
         'Email', 'azzam.attan873@gmail.com'],
        ['M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z M12 10m-3 0a3 3 0 106 0 3 3 0 00-6 0',
         'Lokasi', 'Malang, Jawa Timur'],
      ] as [$icon, $label, $val])
      <div class="flex items-center gap-4 bg-white border border-slate-100 rounded-xl p-4
                  hover:border-blue-200 transition-colors">
        <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
          <svg class="w-4 h-4" fill="none" stroke="#3b82f6" stroke-width="1.5"
               viewBox="0 0 24 24">
            <path d="{{ $icon }}"/>
          </svg>
        </div>
        <div>
          <p class="text-[11px] text-slate-400 mb-0.5">{{ $label }}</p>
          <p class="text-sm text-slate-800">{{ $val }}</p>
        </div>
      </div>
      @endforeach
      <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 rounded-xl p-4">
        <span class="w-2 h-2 bg-emerald-500 rounded-full dot-pulse flex-shrink-0"></span>
        <p class="text-xs text-emerald-700 leading-relaxed">
          Saat ini tersedia untuk freelance project dan full-time remote.
        </p>
      </div>
    </div>

    <form action="{{ route('contact.send') }}" method="POST"
          class="reveal delay-200 bg-white border border-slate-100 rounded-xl p-6
                 flex flex-col gap-3">
      @csrf
      @if(session('success'))
      <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm
                  px-4 py-3 rounded-lg">
        {{ session('success') }}
      </div>
      @endif
      <div class="grid grid-cols-2 gap-3">
        <div>
          <input name="name" type="text" placeholder="Nama lengkap"
                 value="{{ old('name') }}"
                 class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5
                        text-sm text-slate-800 placeholder-slate-300
                        focus:outline-none focus:border-blue-400 transition-colors">
          @error('name')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <input name="email" type="email" placeholder="Email"
                 value="{{ old('email') }}"
                 class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5
                        text-sm text-slate-800 placeholder-slate-300
                        focus:outline-none focus:border-blue-400 transition-colors">
          @error('email')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>
      <input name="subject" type="text" placeholder="Subject"
             value="{{ old('subject') }}"
             class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5
                    text-sm text-slate-800 placeholder-slate-300
                    focus:outline-none focus:border-blue-400 transition-colors">
      @error('subject')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
      @enderror
      <textarea name="message" rows="4" placeholder="Ceritakan project Anda..."
                class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5
                       text-sm text-slate-800 placeholder-slate-300 resize-none
                       focus:outline-none focus:border-blue-400 transition-colors">{{ old('message') }}</textarea>
      @error('message')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
      @enderror
      <button type="submit"
              class="btn-ripple w-fit bg-blue-600 hover:bg-blue-700 text-white text-sm
                     px-6 py-2.5 rounded-lg transition-all hover:-translate-y-0.5
                     flex items-center gap-2">
        Kirim pesan
        <svg class="w-3.5 h-3.5" fill="none" stroke="white" stroke-width="2"
             viewBox="0 0 24 24">
          <line x1="22" y1="2" x2="11" y2="13"/>
          <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </form>
  </div>
</section>

@endsection