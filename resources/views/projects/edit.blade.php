@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
  <!-- Header -->
  <div class="mb-8">
    <div class="flex items-center mb-4">
      <a href="{{ route('projects.show', $project) }}" 
         class="text-gray-500 hover:text-gray-700 mr-4">
        ← Geri
      </a>
      <h1 class="text-3xl font-bold text-gray-900">✏️ Projeyi Düzenle</h1>
    </div>
    <p class="text-gray-600">{{ $project->name }} projesini düzenleyin</p>
  </div>

  <!-- Form -->
  <div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-8">
      <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Project Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
            📋 Proje Adı *
          </label>
          <input 
            type="text"
            id="name" 
            name="name" 
            value="{{ old('name', $project->name) }}" 
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('name') border-red-500 @enderror"
            placeholder="Örnek: Website Yenileme Projesi"
          >
          @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <!-- Project Description -->
        <div>
          <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
            📄 Proje Açıklaması
          </label>
          <textarea 
            id="description"
            name="description" 
            rows="4"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('description') border-red-500 @enderror"
            placeholder="Bu proje hakkında detaylı bilgi verin..."
          >{{ old('description', $project->description) }}</textarea>
          @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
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
            href="{{ route('projects.show', $project) }}"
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
        <p class="text-sm text-red-600 mb-4">Bu işlem geri alınamaz. Proje ve tüm görevleri silinecektir.</p>
        <form method="POST" action="{{ route('projects.destroy', $project) }}" 
              onsubmit="return confirm('Bu projeyi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')"
              class="inline">
          @csrf
          @method('DELETE')
          <button type="submit" 
                  class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
            🗑️ Projeyi Sil
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
