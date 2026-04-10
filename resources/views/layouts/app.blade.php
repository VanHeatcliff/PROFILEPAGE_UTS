<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Portfolio') — Nama Anda</title>
  <meta name="description" content="@yield('meta_desc', 'Full Stack Laravel Developer')">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased">

  {{-- Navbar --}}
  <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-100">
    <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-2">
        
      </div>
      <div class="flex items-center gap-1">
        <a href="{{ route('home') }}#about"
           class="text-sm text-slate-500 px-4 py-2 rounded-full hover:text-blue-600 hover:bg-blue-50 transition-all">
          About
        </a>
        <a href="{{ route('portfolio') }}"
           class="text-sm text-slate-500 px-4 py-2 rounded-full hover:text-blue-600 hover:bg-blue-50 transition-all">
          Portfolio
        </a>
        <a href="{{ route('blog.index') }}"
           class="text-sm text-slate-500 px-4 py-2 rounded-full hover:text-blue-600 hover:bg-blue-50 transition-all">
          Blog
        </a>
        <a href="{{ route('contact') }}"
           class="text-sm text-blue-600 bg-blue-50 border border-blue-200 px-4 py-2 rounded-full hover:bg-blue-100 transition-all ml-2">
          Hire me
        </a>
      </div>
    </div>
  </nav>

  <main>@yield('content')</main>

  <footer class="border-t border-slate-100 bg-slate-50 py-8 mt-0">
    <div class="max-w-5xl mx-auto px-6 flex justify-between items-center">
      <p class="text-xs text-slate-400">
        Built with <span class="text-blue-500">Laravel</span> &amp; TailwindCSS
        &mdash; &copy; {{ date('Y') }} Faiz Azzam Attanthowi
      </p>
      <div class="flex gap-6">
        <a href="https://github.com/username"
           class="text-xs text-slate-400 hover:text-blue-500 transition-colors">GitHub</a>
        <a href="https://linkedin.com/in/username"
           class="text-xs text-slate-400 hover:text-blue-500 transition-colors">LinkedIn</a>
        <a href="https://twitter.com/username"
           class="text-xs text-slate-400 hover:text-blue-500 transition-colors">Twitter</a>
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