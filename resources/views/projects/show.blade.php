@extends('layouts.app')
@section('content')
<div class="space-y-8">
  <!-- Project Header -->
  <div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-8">
      <div class="flex items-start justify-between mb-6">
        <div class="flex-1">
          <div class="flex items-center mb-2">
            <a href="{{ route('projects.index') }}" 
               class="text-gray-500 hover:text-gray-700 mr-4">
              ← Projeler
            </a>
            <span class="text-2xl mr-3">📋</span>
            <h1 class="text-3xl font-bold text-gray-900">{{ $project->name }}</h1>
          </div>
          @if($project->description)
            <p class="text-gray-600 text-lg">{{ $project->description }}</p>
          @else
            <p class="text-gray-400 text-lg italic">Açıklama yok.</p>
          @endif
          <div class="flex items-center space-x-4 mt-4 text-sm text-gray-500">
            <span>🗓️ Oluşturulma: {{ $project->created_at->format('d.m.Y') }}</span>
            <span>📝 {{ $project->tasks->count() }} görev</span>
            <span>✅ {{ $project->tasks->where('status', 'done')->count() }} tamamlandı</span>
          </div>
        </div>
        <div class="flex space-x-3">
          <a href="{{ route('projects.edit', $project) }}" 
             class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center">
            <span class="mr-2">✏️</span>
            Düzenle
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Collaborators -->
  @if(auth()->id() === $project->user_id)
  <div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-8">
      <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
        <span class="mr-2">👥</span>
        İşbirlikçiler
      </h3>
      <form method="POST" action="{{ route('projects.collaborators.add', $project) }}" class="flex space-x-3 mb-4">
        @csrf
        <input type="email" name="email" required placeholder="Kullanıcı e-postası"
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Ekle</button>
      </form>
      @error('email')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
      @enderror
      <ul class="divide-y divide-gray-200">
        @forelse($project->collaborators as $user)
          <li class="py-3 flex items-center justify-between">
            <div class="text-gray-800">{{ $user->name }} <span class="text-gray-500 text-sm">({{ $user->email }})</span></div>
            <form method="POST" action="{{ route('projects.collaborators.remove', [$project, $user]) }}">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-red-600 hover:text-red-700">Kaldır</button>
            </form>
          </li>
        @empty
          <li class="py-3 text-gray-500">Henüz işbirlikçi yok.</li>
        @endforelse
      </ul>
    </div>
  </div>
  @endif

  <!-- Tasks Dashboard -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Task Columns -->
    @php
      $statusConfig = [
        'todo' => ['name' => 'Yapılacak', 'color' => 'red', 'icon' => '📋'],
        'doing' => ['name' => 'Devam Ediyor', 'color' => 'yellow', 'icon' => '⚡'],
        'done' => ['name' => 'Tamamlandı', 'color' => 'green', 'icon' => '✅']
      ];
    @endphp

    @foreach($statusConfig as $status => $config)
      <div class="bg-white rounded-xl shadow-lg border border-gray-100"
           data-dropcol="{{$status}}"
           ondragover="event.preventDefault(); this.classList.add('ring-2','ring-{{ $config['color'] }}-300');"
           ondragleave="this.classList.remove('ring-2','ring-{{ $config['color'] }}-300');"
           ondrop="handleDrop(event, '{{$status}}')">
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
              <span class="mr-2">{{ $config['icon'] }}</span>
              {{ $config['name'] }}
            </h3>
            <span class="bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-800 px-2 py-1 rounded-full text-sm font-medium" data-counter="{{$status}}">
              {{ $project->tasks->where('status', $status)->count() }}
            </span>
          </div>
          
          <div class="space-y-3 min-h-[40px]" 
               data-dropzone="{{$status}}">
            @foreach($project->tasks->where('status', $status)->sortBy('created_at') as $task)
              <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 hover:shadow-md transition-shadow duration-200"
                   draggable="true"
                   ondragstart="event.dataTransfer.setData('text/plain', '{{ $task->id }}');"
                   data-task-id="{{ $task->id }}"
                   data-status="{{$status}}"
                   data-created-at="{{ $task->created_at->timestamp }}">
                <div class="flex items-start justify-between mb-2">
                  <h4 class="font-medium text-gray-900">{{ $task->title }}</h4>
                  <div class="flex space-x-1">
                    <a href="{{ route('tasks.edit', [$project, $task]) }}" 
                       class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                      ✏️
                    </a>
                    <form method="POST" action="{{ route('tasks.destroy', [$project, $task]) }}" 
                          class="inline"
                          onsubmit="return confirm('Bu görevi silmek istediğinizden emin misiniz?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors duration-200">
                        🗑️
                      </button>
                    </form>
                  </div>
                </div>
                
                @if($task->body)
                  <p class="text-gray-600 text-sm mb-2">{{ Str::limit($task->body, 100) }}</p>
                @endif
                
                @if($task->due_date)
                  <div class="flex items-center text-xs text-gray-500">
                    <span class="mr-1">📅</span>
                    {{ \Carbon\Carbon::parse($task->due_date)->format('d.m.Y') }}
                    @if(\Carbon\Carbon::parse($task->due_date)->isPast() && $task->status !== 'done')
                      <span class="ml-2 bg-red-100 text-red-800 px-2 py-1 rounded-full">Gecikti</span>
                    @endif
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Add New Task -->
  <div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-8">
      <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
        <span class="mr-2">➕</span>
        Yeni Görev Ekle
      </h3>
      
      <form method="POST" action="{{ route('tasks.store', $project) }}" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Task Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
              📝 Görev Başlığı *
            </label>
            <input 
              type="text"
              id="title" 
              name="title" 
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
              placeholder="Örnek: Website tasarımını tamamla"
            >
          </div>

          <!-- Task Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
              🏷️ Durum
            </label>
            <select 
              id="status"
              name="status"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
            >
              <option value="todo">📋 Yapılacak</option>
              <option value="doing">⚡ Devam Ediyor</option>
              <option value="done">✅ Tamamlandı</option>
            </select>
          </div>
        </div>

        <!-- Task Description -->
        <div>
          <label for="body" class="block text-sm font-medium text-gray-700 mb-2">
            📄 Görev Detayı
          </label>
          <textarea 
            id="body"
            name="body" 
            rows="3"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
            placeholder="Görev hakkında detaylı açıklama..."
          ></textarea>
        </div>

        <!-- Due Date -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
              📅 Teslim Tarihi
            </label>
            <input 
              type="date"
              id="due_date"
              name="due_date"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
            >
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex space-x-4 pt-6 border-t border-gray-200">
          <button 
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200 flex items-center"
          >
            <span class="mr-2">💾</span>
            Görevi Ekle
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  function csrfHeader(){
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    return { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', 'Accept': 'application/json' };
  }
  async function handleDrop(ev, newStatus){
    ev.preventDefault();
    document.querySelectorAll('[data-dropzone]').forEach(z => z.classList.remove('ring-2'));
    const taskId = ev.dataTransfer.getData('text/plain');
    if(!taskId) return;
    const card = document.querySelector(`[data-task-id="${taskId}"]`);
    if(!card) return;
    try{
      const res = await fetch(`{{ url('/projects/'.$project->slug) }}/tasks/${taskId}`, {
        method: 'PUT',
        headers: csrfHeader(),
        body: JSON.stringify({ status: newStatus })
      });
      if(!res.ok) throw new Error('Update failed');
      // Move card in DOM
      const dropZone = document.querySelector(`[data-dropzone="${newStatus}"]`);
      if(dropZone){
        const cardTs = parseInt(card.getAttribute('data-created-at') || '0', 10);
        let inserted = false;
        for(const child of Array.from(dropZone.children)){
          if(!child.getAttribute) continue;
          const childTs = parseInt(child.getAttribute('data-created-at') || '0', 10);
          // Oldest (smallest timestamp) should be first
          if(cardTs < childTs){
            dropZone.insertBefore(card, child);
            inserted = true;
            break;
          }
        }
        if(!inserted){
          dropZone.appendChild(card);
        }
      }
      // Update card status attribute
      const prevStatus = card.getAttribute('data-status');
      card.setAttribute('data-status', newStatus);
      // Update counters
      const dec = document.querySelector(`[data-counter="${prevStatus}"]`);
      const inc = document.querySelector(`[data-counter="${newStatus}"]`);
      if(dec){
        const v = parseInt(dec.textContent.trim() || '0', 10);
        dec.textContent = Math.max(0, v - 1);
      }
      if(inc){
        const v = parseInt(inc.textContent.trim() || '0', 10);
        inc.textContent = v + 1;
      }
    }catch(e){
      alert('Durum güncellenemedi.');
    }
  }
</script>
@endsection
