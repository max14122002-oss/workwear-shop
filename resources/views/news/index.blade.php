{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-newspaper"></i> Новости и акции</h2>

    {{-- Переключатель между новостями и акциями --}}
    <div class="btn-group">
        <a href="{{ route('news.index', ['type' => 'news']) }}"
           class="btn {{ $type === 'news' ? 'btn-dark' : 'btn-outline-dark' }}">
            <i class="bi bi-newspaper"></i> Новости
        </a>
        <a href="{{ route('news.index', ['type' => 'promo']) }}"
           class="btn {{ $type === 'promo' ? 'btn-dark' : 'btn-outline-dark' }}">
            <i class="bi bi-tag"></i> Акции
        </a>
    </div>
</div>

{{-- Если новостей нет --}}
@if($news->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        {{ $type === 'news' ? 'Новостей пока нет.' : 'Акций пока нет.' }}
    </div>
@else
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($news as $item)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    {{-- Картинка новости --}}
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}"
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary d-flex align-items-center
                                    justify-content-center" style="height: 200px;">
                            <i class="bi bi-newspaper text-white" style="font-size: 3rem;"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        {{-- Тип новости --}}
                        @if($item->type === 'promo')
                            <span class="badge bg-danger mb-2">Акция</span>
                        @else
                            <span class="badge bg-dark mb-2">Новость</span>
                        @endif

                        {{-- Заголовок --}}
                        <h5 class="card-title">{{ $item->title }}</h5>

                        {{-- Анонс --}}
                        <p class="card-text text-muted">{{ $item->excerpt }}</p>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center">
                        {{-- Дата публикации --}}
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i>
                            {{ $item->published_at->format('d.m.Y') }}
                        </small>
                        {{-- Кнопка читать --}}
                        <a href="{{ route('news.show', $item) }}"
                           class="btn btn-dark btn-sm">
                            Читать →
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Пагинация --}}
    <div class="mt-4">
        {{ $news->withQueryString()->links() }}
    </div>
@endif
@endsection