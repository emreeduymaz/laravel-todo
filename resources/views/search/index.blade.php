<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Arama Sonuçları') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Arama Formu -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('search.index') }}" class="space-y-4">
                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <input type="text" 
                                       name="q" 
                                       value="{{ $query }}"
                                       placeholder="Proje veya görev ara..."
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                       id="search-input">
                            </div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Ara
                            </button>
                        </div>
                        
                        <!-- Filtreler -->
                        <div class="flex space-x-4 text-sm">
                            <select name="type" class="rounded-md border-gray-300">
                                <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Tümü</option>
                                <option value="projects" {{ $type === 'projects' ? 'selected' : '' }}>Sadece Projeler</option>
                                <option value="tasks" {{ $type === 'tasks' ? 'selected' : '' }}>Sadece Görevler</option>
                            </select>
                            
                            <select name="status" class="rounded-md border-gray-300">
                                <option value="">Tüm Durumlar</option>
                                <option value="todo" {{ $status === 'todo' ? 'selected' : '' }}>Yapılacak</option>
                                <option value="doing" {{ $status === 'doing' ? 'selected' : '' }}>Yapılıyor</option>
                                <option value="done" {{ $status === 'done' ? 'selected' : '' }}>Tamamlandı</option>
                            </select>
                            
                            <select name="sort" class="rounded-md border-gray-300">
                                <option value="relevance" {{ $sortBy === 'relevance' ? 'selected' : '' }}>İlgiye Göre</option>
                                <option value="date" {{ $sortBy === 'date' ? 'selected' : '' }}>Tarihe Göre</option>
                                <option value="name" {{ $sortBy === 'name' ? 'selected' : '' }}>İsme Göre</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            @if($query)
                <!-- İstatistikler -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex space-x-6 text-sm text-gray-600">
                            <span><strong>{{ $stats['total'] }}</strong> sonuç bulundu</span>
                            <span><strong>{{ $stats['projects'] }}</strong> proje</span>
                            <span><strong>{{ $stats['tasks'] }}</strong> görev</span>
                        </div>
                    </div>
                </div>

                <!-- Sonuçlar -->
                <div class="space-y-4">
                    @forelse($results as $result)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                @if($result['type'] === 'project')
                                    <!-- Proje Sonucu -->
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Proje</span>
                                                <span class="text-xs text-gray-500">Puan: {{ $result['relevance_score'] }}</span>
                                            </div>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                                <a href="{{ route('projects.show', $result['item']) }}" class="hover:text-blue-600">
                                                    {{ $result['item']->name }}
                                                </a>
                                            </h3>
                                            <p class="text-gray-600 mb-2">{{ Str::limit($result['item']->description, 150) }}</p>
                                            <div class="text-sm text-gray-500">
                                                <span>{{ $result['item']->tasks->count() }} görev</span>
                                                <span class="mx-2">•</span>
                                                <span>{{ $result['item']->updated_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Görev Sonucu -->
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Görev</span>
                                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ ucfirst($result['item']->status) }}</span>
                                                <span class="text-xs text-gray-500">Puan: {{ $result['relevance_score'] }}</span>
                                            </div>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                                {{ $result['item']->title }}
                                            </h3>
                                            <p class="text-gray-600 mb-2">{{ Str::limit($result['item']->body, 150) }}</p>
                                            <div class="text-sm text-gray-500">
                                                <span>Proje: 
                                                    <a href="{{ route('projects.show', $result['item']->project) }}" class="text-blue-600 hover:underline">
                                                        {{ $result['item']->project->name }}
                                                    </a>
                                                </span>
                                                <span class="mx-2">•</span>
                                                <span>{{ $result['item']->updated_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-center">
                                <p class="text-gray-500">Arama kriterlerinizle eşleşen sonuç bulunamadı.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            @endif

        </div>
    </div>

    <!-- Auto-complete JavaScript -->
    <script>
        document.getElementById('search-input').addEventListener('input', function(e) {
            const query = e.target.value;
            if (query.length < 2) return;
            
            fetch(`{{ route('search.suggestions') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(suggestions => {
                    // Auto-complete önerilerini göster
                    console.log(suggestions);
                });
        });
    </script>
</x-app-layout>