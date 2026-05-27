{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        {{-- Кнопка назад --}}
        <a href="{{ route('news.index', ['type' => $news->type]) }}"
           class="btn btn-outline-secondary mb-4">
            <i class="bi bi-arrow-left"></i>
            {{ $news->type === 'news' ? 'Все новости' : 'Все акции' }}
        </a>

        <div class="card shadow">
            {{-- Картинка --}}
            @if($news->image)
                <img src="{{ Storage::url($news->image) }}"
                     class="card-img-top" style="max-height: 400px; object-fit: cover;">
            @endif

            <div class="card-body">
                {{-- Тип и дата --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    @if($news->type === 'promo')
                        <span class="badge bg-danger">Акция</span>
                    @else
                        <span class="badge bg-dark">Новость</span>
                    @endif
                    <small class="text-muted">
                        <i class="bi bi-calendar"></i>
                        {{ $news->published_at->format('d.m.Y') }}
                    </small>
                </div>

                {{-- Заголовок --}}
                <h2 class="fw-bold mb-3">{{ $news->title }}</h2>

                {{-- Анонс --}}
                <p class="lead text-muted border-start border-4 border-dark ps-3 mb-4">
                    {{ $news->excerpt }}
                </p>

                {{-- Полный текст --}}
                <div class="news-content">
                    {!! nl2br(e($news->content)) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection