<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Görevlerim - Proje Yönetimi</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <!-- Navigation -->
  @auth
    <nav class="bg-white shadow-lg border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <h1 class="text-2xl font-bold text-gray-900">📋 Görevlerim</h1>
            <div class="ml-8">
              <a href="{{ route('projects.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                🏠 Projeler
              </a>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700">👋 {{ auth()->user()->name }}</span>
            <form method="GET" action="{{ route('search.index') }}" class="flex items-center">
              <div class="relative" style="width: 180px;">
                <input type="text" 
                       id="nav-search-input"
                       name="q" 
                       placeholder="Ara..." 
                       autocomplete="off"
                       class="w-full text-sm rounded-l-md border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 h-8">
                <div id="nav-search-suggestions" class="absolute z-50 mt-1 left-0 right-0 bg-white border border-gray-200 rounded-md shadow-lg hidden"></div>
              </div>
              <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white text-sm px-3 py-1 rounded-r-md h-8 flex items-center">
                🔍
              </button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
              @csrf 
              <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                🚪 Çıkış
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>
  @endauth
  
  <!-- Warning Message -->
  @if(session('warn'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
      <div class="bg-yellow-50 border border-yellow-200 text-yellow-900 px-4 py-3 rounded-lg shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <span class="text-yellow-600 mr-2">⚠️</span>
            {{ session('warn') }}
          </div>
          <button @click="show = false" class="text-yellow-700 hover:text-yellow-900">
            <span class="sr-only">Kapat</span>
            ✕
          </button>
        </div>
      </div>
    </div>
  @endif
  <script>
    (function(){
      const input = document.getElementById('nav-search-input');
      const box = document.getElementById('nav-search-suggestions');
      const form = input ? input.closest('form') : null;
      let debounceTimer;
      function hide(){ if(box){ box.classList.add('hidden'); while(box.firstChild){ box.removeChild(box.firstChild); } } }
      function show(){ if(box){ box.classList.remove('hidden'); } }
      function fetchSuggestions(q){
        if(!q || q.length < 1){ hide(); return; }
        fetch(`{{ route('search.suggestions') }}?q=${encodeURIComponent(q)}`)
          .then(r => r.json())
          .then(items => {
            if(!Array.isArray(items) || items.length === 0){ hide(); return; }
            // Güvenli DOM oluşturma (innerHTML yok):
            while(box.firstChild){ box.removeChild(box.firstChild); }
            items.forEach(i => {
              const wrapper = document.createElement('div');
              wrapper.className = 'px-3 py-2 hover:bg-gray-100 cursor-pointer flex items-center justify-between';
              wrapper.dataset.text = (i && typeof i.text === 'string') ? i.text : '';

              const left = document.createElement('span');
              left.className = 'truncate';
              left.textContent = (i && typeof i.text === 'string') ? i.text : '';

              const right = document.createElement('span');
              right.className = 'ml-3 text-xs px-1.5 py-0.5 rounded ' + (i && i.type === 'project' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700');
              right.textContent = (i && i.type === 'project') ? 'Proje' : 'Görev';

              wrapper.appendChild(left);
              wrapper.appendChild(right);
              box.appendChild(wrapper);
            });
            show();
          })
          .catch(() => hide());
      }
      if(input && box){
        input.addEventListener('input', (e) => {
          clearTimeout(debounceTimer);
          const q = e.target.value;
          debounceTimer = setTimeout(() => fetchSuggestions(q), 200);
        });
        box.addEventListener('click', (e) => {
          const item = e.target.closest('[data-text]');
          if(!item) return;
          const text = item.getAttribute('data-text') || '';
          input.value = text;
          hide();
          if(form) form.submit();
        });
        document.addEventListener('click', (e) => {
          if(e.target === input || (box && box.contains(e.target))) return;
          hide();
        });
        input.addEventListener('keydown', (e) => {
          if(e.key === 'Escape') hide();
        });
      }
    })();
  </script>

  <!-- Success Message -->
  @if(session('ok'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
      <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <span class="text-green-600 mr-2">✅</span>
            {{ session('ok') }}
          </div>
          <button @click="show = false" class="text-green-600 hover:text-green-800">
            <span class="sr-only">Kapat</span>
            ✕
          </button>
        </div>
      </div>
    </div>
  @endif

  <!-- Error Messages -->
  @if($errors->any())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
      <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm">
        <div class="flex items-center">
          <span class="text-red-600 mr-2">❌</span>
          <div>
            <h4 class="font-medium">Hatalar:</h4>
            <ul class="list-disc list-inside mt-1">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  @endif

  <!-- Main Content -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{ $slot ?? '' }}
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t border-gray-200 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <p class="text-center text-gray-500 text-sm">© 2025 Görevlerim - Proje Yönetim Sistemi</p>
    </div>
  </footer>
</body>
</html>
