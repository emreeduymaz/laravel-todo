@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
  <!-- Header -->
  <div class="mb-8">
    <div class="flex items-center mb-4">
      <a href="{{ route('projects.show', $task->project) }}" 
         class="text-gray-500 hover:text-gray-700 mr-4">
        ← {{ $task->project->name }}
      </a>
      <h1 class="text-3xl font-bold text-gray-900">✏️ Görevi Düzenle</h1>
    </div>
    <p class="text-gray-600">{{ $task->title }} görevini düzenleyin</p>
  </div>

  <!-- Form -->
  <div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-8">
      <form method="POST" action="{{ route('tasks.update', [$task->project, $task]) }}" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Task Title -->
        <div>
          <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
            📝 Görev Başlığı *
          </label>
          <input 
            type="text"
            id="title" 
            name="title" 
            value="{{ old('title', $task->title) }}" 
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('title') border-red-500 @enderror"
            placeholder="Örnek: Website tasarımını tamamla"
          >
          @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <!-- Task Description -->
        <div>
          <label for="body" class="block text-sm font-medium text-gray-700 mb-2">
            📄 Görev Detayı
          </label>
          <textarea 
            id="body"
            name="body" 
            rows="4"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('body') border-red-500 @enderror"
            placeholder="Görev hakkında detaylı açıklama..."
          >{{ old('body', $task->body) }}</textarea>
          @error('body')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Task Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
              🏷️ Durum
            </label>
            <select 
              id="status"
              name="status"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('status') border-red-500 @enderror"
            >
              <option value="todo" {{ old('status', $task->status) == 'todo' ? 'selected' : '' }}>📋 Yapılacak</option>
              <option value="doing" {{ old('status', $task->status) == 'doing' ? 'selected' : '' }}>⚡ Devam Ediyor</option>
              <option value="done" {{ old('status', $task->status) == 'done' ? 'selected' : '' }}>✅ Tamamlandı</option>
            </select>
            @error('status')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Due Date -->
          <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
              📅 Teslim Tarihi
            </label>
            <input 
              type="date"
              id="due_date"
              name="due_date"
              value="{{ old('due_date', $task->due_date) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('due_date') border-red-500 @enderror"
            >
            @error('due_date')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex space-x-4 pt-6 border-t border-gray-200">
          <button 
            type="submit"
            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center"
          >
            <span class="mr-2">💾</span>
            Değişiklikleri Kaydet
          </button>
          <a 
            href="{{ route('projects.show', $task->project) }}"
            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
          >
            <span class="mr-2">❌</span>
            İptal
          </a>
        </div>
      </form>
      
      <!-- Danger Zone -->
      <div class="mt-8 pt-6 border-t border-red-200">
        <h3 class="text-lg font-medium text-red-900 mb-2">🚨 Tehlikeli Bölge</h3>
        <p class="text-sm text-red-600 mb-4">Bu işlem geri alınamaz. Görev silinecektir.</p>
        <form method="POST" action="{{ route('tasks.destroy', [$task->project, $task]) }}" 
              onsubmit="return confirm('Bu görevi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')"
              class="inline">
          @csrf
          @method('DELETE')
          <button type="submit" 
                  class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
            🗑️ Görevi Sil
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
