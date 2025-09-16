@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-8">
  <div>
    <h1 class="text-3xl font-bold text-gray-900">📁 Projelerim</h1>
    <p class="text-gray-600 mt-2">Tüm projelerinizi buradan yönetebilirsiniz</p>
  </div>
  <a href="{{ route('projects.create') }}" 
     class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200 flex items-center">
    <span class="mr-2">➕</span>
    Yeni Proje
  </a>
</div>

@if($projects->count() > 0)
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($projects as $p)
      <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100">
        <div class="p-6">
          <div class="flex items-start justify-between mb-4">
            <h3 class="text-xl font-semibold text-gray-900 line-clamp-2">
              {{ $p->name }}
            </h3>
            <span class="text-2xl">📋</span>
          </div>
          
          @if($p->description)
            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
              {{ Str::limit($p->description, 100) }}
            </p>
          @else
            <p class="text-gray-400 text-sm mb-4 italic">Açıklama yok.</p>
          @endif
          
          <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
            <span>🗓️ {{ $p->created_at->format('d.m.Y') }}</span>
            <span>📝 {{ $p->tasks->count() }} görev</span>
          </div>
          
          <div class="flex space-x-2">
            <a href="{{ route('projects.show', $p) }}" 
               class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-center font-medium transition-colors duration-200">
              👁️ Görüntüle
            </a>
            <a href="{{ route('projects.edit', $p) }}" 
               class="flex-1 bg-gray-50 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-center font-medium transition-colors duration-200">
              ✏️ Düzenle
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  
  <!-- Pagination -->
  <div class="mt-8">
    {{ $projects->links() }}
  </div>
@else
  <div class="text-center py-12">
    <div class="text-6xl mb-4">📂</div>
    <h3 class="text-xl font-medium text-gray-900 mb-2">Henüz proje yok</h3>
    <p class="text-gray-500 mb-6">İlk projenizi oluşturarak başlayın!</p>
    <a href="{{ route('projects.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200 inline-flex items-center">
      <span class="mr-2">➕</span>
      İlk Projeyi Oluştur
    </a>
  </div>
@endif
@endsection
