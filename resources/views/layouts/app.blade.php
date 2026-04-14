<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Portfolio') — Nama Anda</title>
  <meta name="description" content="@yield('meta_desc', 'Full Stack Laravel Developer')">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 antialiased selection:bg-indigo-500/30">

  {{-- Navbar --}}
  <nav class="sticky top-0 z-50 bg-zinc-950/80 backdrop-blur border-b border-zinc-900">
    <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-2">
        
      </div>
      <div class="flex items-center gap-1">
        <a href="{{ route('home') }}#about"
           class="text-sm text-zinc-400 px-4 py-2 rounded-full hover:text-zinc-100 hover:bg-zinc-900 transition-all">
          About
        </a>
        <a href="{{ route('home') }}#portfolio"
           class="text-sm text-zinc-400 px-4 py-2 rounded-full hover:text-zinc-100 hover:bg-zinc-900 transition-all">
          Portfolio
        </a>
        <a href="{{ route('contact') }}"
           class="text-sm text-zinc-100 bg-zinc-900 border border-zinc-800 px-4 py-2 rounded-full hover:bg-zinc-800 transition-all ml-2">
          Hire me
        </a>
      </div>
    </div>
  </nav>

  <main>@yield('content')</main>

  <footer class="border-t border-zinc-900 bg-zinc-950 py-8 mt-0">
    <div class="max-w-5xl mx-auto px-6 flex justify-between items-center">
      <p class="text-xs text-zinc-500">
        Built with <span class="text-indigo-400">Laravel</span> &amp; TailwindCSS
        &mdash; &copy; {{ date('Y') }} Faiz Azzam Attanthowi
      </p>
      <div class="flex gap-6">
        <a href="https://github.com/VanHeatcliff"
           class="text-xs text-zinc-500 hover:text-indigo-400 transition-colors">GitHub</a>
        <a href="https://www.linkedin.com/in/faiz-azzam-attanthowi/"
           class="text-xs text-zinc-500 hover:text-indigo-400 transition-colors">LinkedIn</a>
      </div>
    </div>
  </footer>

  {{-- Global scroll-reveal script --}}
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
          }
        });
      }, { threshold: 0.12 });

      document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

      // Ripple effect untuk tombol
      document.querySelectorAll('.btn-ripple').forEach(btn => {
        btn.addEventListener('click', function(e) {
          const circle = document.createElement('span');
          const rect = this.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          circle.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size/2}px;top:${e.clientY - rect.top - size/2}px`;
          circle.classList.add('ripple-effect');
          this.appendChild(circle);
          setTimeout(() => circle.remove(), 600);
        });
      });
    });
  </script>
</body>
</html>