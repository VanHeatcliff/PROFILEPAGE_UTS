@extends('layouts.app')
@section('title', 'Home')

@section('content')

{{-- ═══════════ HERO ═══════════ --}}
<section class="max-w-5xl mx-auto px-6">
  <div class="grid grid-cols-[1fr_260px] min-h-[420px] border-b border-zinc-800/80">

    {{-- Teks kiri --}}
    <div class="py-16 pr-12 flex flex-col justify-center">
      <div class="flex items-center gap-2 mb-5 reveal">
        <span class="w-2 h-2 rounded-full bg-emerald-500 dot-pulse"></span>
        <span class="text-xs text-emerald-400 font-medium tracking-wide">
          Available for new portofolio
        </span>
      </div>

      <h1 class="text-5xl font-light text-zinc-100 leading-tight mb-2 reveal delay-100">
        Hi, saya<br>
        <span class="font-semibold text-indigo-400 cursor">Faiz Azzam Attanthowi</span>
      </h1>

      <p class="text-xs text-zinc-500 tracking-widest mb-5 reveal delay-200">
        FULL STACK DEVELOPER &nbsp;·&nbsp; BACKEND SPECIALIST
      </p>

      <p class="text-sm text-zinc-400 leading-relaxed max-w-sm mb-8 reveal delay-200">
        Saya adalah Backend Developer yang bersemangat dalam membangun sistem yang efisien dan skalabel. Saya memiliki pengalaman merancang backend Laravel yang terintegrasi dengan AI untuk digitalisasi sistem pemesanan Hotel Arca di Lombok, serta merancang infrastruktur data untuk Chloris-AI, sebuah aplikasi cerdas pendeteksi tanaman. Selain tangguh di ekosistem PHP, saya juga aktif mengembangkan API berkinerja tinggi menggunakan Go (Golang) 
      </p>

      <div class="flex gap-3 mb-8 reveal delay-300">
        <a href="{{ route('home') }}#portfolio"
           class="btn-ripple bg-indigo-600 hover:bg-indigo-500 text-white text-sm
                  px-6 py-3 rounded-lg transition-all hover:-translate-y-0.5 border border-indigo-500/50">
          Lihat Portfolio
        </a>
      </div>

      <div class="flex flex-wrap gap-2 reveal delay-400">
        @foreach([
          ['Laravel',    '#ef4444'],
          ['Java',     '#42b883'],
          ['Golang','#38bdf8'],
          ['Python', '#fafa26'],
          ['MySQL',      '#f59e0b'],
          ['PosgreSQL',      '#1580eb'],
        ] as [$label, $color])
        <span class="skill-tag flex items-center gap-2 bg-zinc-900/50 border border-zinc-800
                     text-zinc-400 text-xs px-3 py-1.5 rounded-full cursor-default">
          <span class="w-1.5 h-1.5 rounded-full" style="background:{{ $color }}"></span>
          {{ $label }}
        </span>
        @endforeach
      </div>
    </div>

    {{-- Panel kanan: foto + stats + sosial --}}
    <div class="bg-zinc-900/30 border-l border-zinc-800/80 flex flex-col items-center
                justify-center gap-5 py-10 px-6">

      {{-- Avatar --}}
      <div class="relative float-anim reveal delay-300">
        <div class="w-36 h-36 rounded-full border-2 ring-pulse flex items-center justify-center">
          <div class="w-[122px] h-[122px] rounded-full bg-indigo-500/20 overflow-hidden
                      flex flex-col items-center justify-center">
            <img src="{{ asset('images/photo.jpg') }}" class="w-full h-full object-cover" alt="Foto">
          </div>
        </div>
        <span class="absolute bottom-1 right-1 w-5 h-5 bg-emerald-500 rounded-full
                     border-2 border-zinc-950 flex items-center justify-center">
          <svg class="w-2.5 h-2.5" fill="none" stroke="white" stroke-width="2.5"
               viewBox="0 0 10 10">
            <polyline points="2,5 4,7 8,3"/>
          </svg>
        </span>
      </div>

      {{-- Stat grid --}}
      <div class="grid grid-cols-2 gap-2 w-full reveal delay-400">
        @foreach([
          ['4', 'Semester'],
          ['4+', 'Project Kompleks'],
          ['90%', 'Github Repos'],
          ['6', 'Tech Stack'],
        ] as [$num, $label])
        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-3 text-center">
          <div class="text-xl font-semibold text-indigo-400">{{ $num }}</div>
          <div class="text-[11px] text-zinc-500 mt-0.5">{{ $label }}</div>
        </div>
        @endforeach
      </div>

      {{-- Sosial --}}
      <div class="flex gap-2 reveal delay-500">
        @foreach([
          ['GitHub',   'https://github.com/VanHeatcliff', 'M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.868-.013-1.703-2.782.603-3.369-1.342-3.369-1.342-.454-1.155-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.202 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z'],
          ['LinkedIn', 'https://www.linkedin.com/in/faiz-azzam-attanthowi/', 'M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z M4 6a2 2 0 100-4 2 2 0 000 4z'],
        ] as [$name, $link, $path])
        <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" title="{{ $name }}"
           class="w-9 h-9 bg-zinc-900 border border-zinc-800 rounded-lg flex items-center
                  justify-center hover:border-indigo-500/50 hover:bg-indigo-500/10 transition-all group">
          <svg class="w-4 h-4 fill-zinc-500 group-hover:fill-indigo-400 transition-colors"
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
<section id="about" class="max-w-5xl mx-auto px-6 py-16 border-b border-zinc-800/80">
  <p class="text-xs text-indigo-400 tracking-widest font-medium mb-2 reveal">ABOUT ME</p>
  <h2 class="text-2xl font-light text-zinc-100 mb-8 reveal delay-100">
    Kenapa bekerja sama dengan saya?
  </h2>
  <div class="grid grid-cols-2 gap-3 mb-6">
    @foreach([
      ['M2 3h20v14H2z M8 21h8M12 17v4', 'Clean code & best practice',
       'Berkomitmen pada arsitektur perangkat lunak yang terstruktur. Saya terbiasa menerapkan pola desain seperti MVC pada Laravel dan Repository Pattern menggunakan Golang (Gin) untuk memastikan codebase tetap modular, mudah dikelola, dan siap dikembangkan oleh tim.'],
      ['M13 2L3 14h9l-1 8 10-12h-9l1-8z', 'Performa & optimasi',
       'Merancang sistem yang responsif dengan efisiensi resource. Memiliki pengalaman mengintegrasikan pemrosesan berat secara mulus, seperti implementasi model Deep Learning (YOLOv8) dan API pihak ketiga ke dalam aplikasi, tanpa mengorbankan waktu respons server.'],
      ['M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z M12 6v6l4 2', 'Delivery tepat waktu',
       'Disiplin dalam memanajemen waktu dan prioritas pengembangan. Mampu memecah arsitektur sistem yang kompleks—seperti platform reservasi penginapan dan aplikasi konsultasi kampus—menjadi task terukur, memastikan proyek rilis secara iteratif dan sesuai tenggat waktu.'],
      ['M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 11a4 4 0 100-8 4 4 0 000 8z M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75', 'Kolaborasi tim',
       'Bekerja secara kooperatif dalam ekosistem kolaborasi codebase. Sangat familiar dengan version control (Git/GitHub) dan dinamika tim, mulai dari branch management, pengelolaan workspace bersama, hingga resolusi merge conflict dengan komunikasi yang proaktif.'],
    ] as $i => [$icon, $title, $desc])
    <div class="reveal delay-{{ ($i+1)*100 }} bg-zinc-900 border border-zinc-800 rounded-xl p-5
                hover:border-indigo-500/40 hover:-translate-y-1 transition-all cursor-default group">
      <div class="w-8 h-8 bg-indigo-500/10 rounded-lg flex items-center justify-center mb-3
                  group-hover:bg-indigo-500/20 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="#818cf8" stroke-width="1.5"
             viewBox="0 0 24 24">
          <path d="{{ $icon }}"/>
        </svg>
      </div>
      <h3 class="text-sm font-medium text-zinc-200 mb-1.5">{{ $title }}</h3>
      <p class="text-xs text-zinc-500 leading-relaxed">{{ $desc }}</p>
    </div>
    @endforeach
  </div>
  <div class="flex flex-wrap gap-2 reveal delay-500">
    @foreach(['Laravel 12','PHP','Golang','JavaScript','Flutter','YOLOv8',
              'TailwindCSS','MySQL','PostgreSQL','Docker','GitHub Actions'] as $sk)
    <span class="skill-tag bg-zinc-900/50 border border-zinc-800 text-zinc-400
                 text-xs px-3 py-1.5 rounded-md cursor-default">
      {{ $sk }}
    </span>
    @endforeach
  </div>
</section>

{{-- ═══════════ PORTFOLIO ═══════════ --}}
<section id="portfolio" class="max-w-5xl mx-auto px-6 py-16 border-b border-zinc-800/80 bg-zinc-950">
  <div class="flex justify-between items-end mb-8">
    <div class="reveal">
      <p class="text-xs text-indigo-400 tracking-widest font-medium mb-2">PORTFOLIO</p>
      <h2 class="text-2xl font-light text-zinc-100">Project pilihan</h2>
    </div>
  </div>
  <div class="grid grid-cols-3 gap-4">
    @foreach($featuredProjects as $i => $project)
    <a href="{{ $project->github_url ?? '#' }}"
       target="_blank" rel="noopener noreferrer"
       class="proj-card reveal delay-{{ ($i+1)*100 }} bg-zinc-900 border border-zinc-800
              rounded-xl overflow-hidden group block">
      <div class="h-40 flex items-center justify-center relative bg-zinc-800/50 overflow-hidden">
        @if($project->image)
          @if($project->slug === 'chloris-ai-plant-disease-detector')
            <div class="w-full h-full flex justify-center items-end bg-zinc-800/80 overflow-hidden relative group-hover:bg-zinc-800 transition-colors">
              <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-emerald-500/10 blur-xl rounded-full"></div>
              {{-- Android Phone frame --}}
              <div class="relative w-24 h-[130px] bg-zinc-950 border-[3px] border-zinc-700/50 rounded-t-[14px] flex flex-col group-hover:-translate-y-2 transition-transform duration-500 shadow-2xl z-10 translate-y-1">
                <div class="absolute top-1 left-1/2 -translate-x-1/2 w-6 h-1 bg-zinc-700/80 rounded-full z-20"></div>
                <div class="mt-3 overflow-hidden rounded-t-lg w-full h-full">
                  <img src="{{ asset('images/projects/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover object-top opacity-90 group-hover:opacity-100 transition-opacity">
                </div>
              </div>
            </div>
          @else
            <img src="{{ asset('images/projects/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          @endif
        @else
          <div class="h-24 w-full flex items-center justify-center relative
                      {{ $loop->index === 0 ? 'bg-indigo-500/5' : ($loop->index === 1 ? 'bg-sky-500/5' : 'bg-emerald-500/5') }}">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center
                        {{ $loop->index === 0 ? 'bg-indigo-500/10' : ($loop->index === 1 ? 'bg-sky-500/10' : 'bg-emerald-500/10') }}">
              <svg class="w-5 h-5" fill="none" stroke-width="1.5" viewBox="0 0 24 24"
                   stroke="{{ $loop->index === 0 ? '#818cf8' : ($loop->index === 1 ? '#38bdf8' : '#34d399') }}">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
              </svg>
            </div>
          </div>
        @endif
        
        <div class="absolute top-2.5 right-3 flex gap-1 z-10 backdrop-blur-md bg-zinc-950/40 px-2 py-1 rounded-full">
          @foreach(range(1,3) as $d)
          <span class="w-1.5 h-1.5 rounded-full bg-zinc-300 opacity-60"></span>
          @endforeach
        </div>
      </div>
      <div class="p-4">
        <h3 class="text-sm font-medium text-zinc-200 mb-1
                   group-hover:text-indigo-400 transition-colors">
          {{ $project->title }}
        </h3>
        <p class="text-xs text-zinc-500 mb-3 leading-relaxed">{{ $project->description }}</p>
        <div class="flex gap-1.5 flex-wrap">
          @foreach(array_slice($project->tech_stack ?? [], 0, 3) as $tech)
          <span class="text-[11px] px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
            {{ $tech }}
          </span>
          @endforeach
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>

{{-- ═══════════ CONTACT ═══════════ --}}
<section class="max-w-5xl mx-auto px-6 py-16 bg-zinc-950">
  <div class="reveal mb-8">
    <p class="text-xs text-indigo-400 tracking-widest font-medium mb-2">CONTACT</p>
    <h2 class="text-2xl font-light text-zinc-100">Mulai percakapan</h2>
  </div>
  <div class="grid grid-cols-[1fr_1.5fr] gap-6">
    <div class="flex flex-col gap-3 reveal delay-100">
      @foreach([
        ['M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z M22 6l-10 7L2 6',
         'Email', 'azzam.attan873@gmail.com'],
        ['M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z M12 10m-3 0a3 3 0 106 0 3 3 0 00-6 0',
         'Lokasi', 'Malang, Jawa Timur'],
      ] as [$icon, $label, $val])
      <div class="flex items-center gap-4 bg-zinc-900 border border-zinc-800 rounded-xl p-4
                  hover:border-indigo-500/40 transition-colors">
        <div class="w-9 h-9 bg-indigo-500/10 rounded-lg flex items-center justify-center flex-shrink-0">
          <svg class="w-4 h-4" fill="none" stroke="#818cf8" stroke-width="1.5"
               viewBox="0 0 24 24">
            <path d="{{ $icon }}"/>
          </svg>
        </div>
        <div>
          <p class="text-[11px] text-zinc-500 mb-0.5">{{ $label }}</p>
          <p class="text-sm text-zinc-200">{{ $val }}</p>
        </div>
      </div>
      @endforeach
      <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4">
        <span class="w-2 h-2 bg-emerald-500 rounded-full dot-pulse flex-shrink-0"></span>
        <p class="text-xs text-emerald-400 leading-relaxed">
          Saat ini tersedia untuk freelance project dan full-time remote.
        </p>
      </div>
    </div>

    <form action="{{ route('contact.send') }}" method="POST"
          class="reveal delay-200 bg-zinc-900 border border-zinc-800 rounded-xl p-6
                 flex flex-col gap-3">
      @csrf
      @if(session('success'))
      <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm
                  px-4 py-3 rounded-lg">
        {{ session('success') }}
      </div>
      @endif
      <div class="grid grid-cols-2 gap-3">
        <div>
          <input name="name" type="text" placeholder="Nama lengkap"
                 value="{{ old('name') }}"
                 class="w-full bg-zinc-900/50 border border-zinc-800 rounded-lg px-4 py-2.5
                        text-sm text-zinc-200 placeholder-zinc-600
                        focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-colors">
          @error('name')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <input name="email" type="email" placeholder="Email"
                 value="{{ old('email') }}"
                 class="w-full bg-zinc-900/50 border border-zinc-800 rounded-lg px-4 py-2.5
                        text-sm text-zinc-200 placeholder-zinc-600
                        focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-colors">
          @error('email')
            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>
      <input name="subject" type="text" placeholder="Subject"
             value="{{ old('subject') }}"
             class="w-full bg-zinc-900/50 border border-zinc-800 rounded-lg px-4 py-2.5
                    text-sm text-zinc-200 placeholder-zinc-600
                    focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-colors">
      @error('subject')
        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
      @enderror
      <textarea name="message" rows="4" placeholder="Ceritakan project Anda..."
                class="w-full bg-zinc-900/50 border border-zinc-800 rounded-lg px-4 py-2.5
                       text-sm text-zinc-200 placeholder-zinc-600 resize-none
                       focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-colors">{{ old('message') }}</textarea>
      @error('message')
        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
      @enderror
      <button type="submit"
              class="btn-ripple w-fit bg-indigo-600 hover:bg-indigo-500 text-white text-sm
                     px-6 py-2.5 rounded-lg transition-all hover:-translate-y-0.5
                     flex items-center gap-2 border border-indigo-500/50">
        Kirim pesan
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24">
          <line x1="22" y1="2" x2="11" y2="13"/>
          <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </form>
  </div>
</section>

@endsection