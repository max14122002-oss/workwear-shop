{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Редактировать новость</h2>
    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.update', $news) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Левая колонка --}}
                <div class="col-md-8">
                    {{-- Заголовок --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Заголовок *</label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $news->title) }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Анонс --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Краткое описание (анонс) *</label>
                        <textarea name="excerpt" rows="3"
                                  class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $news->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Полный текст --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Полный текст *</label>
                        <textarea name="content" rows="8"
                                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $news->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Правая колонка --}}
                <div class="col-md-4">
                    {{-- Тип --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Тип *</label>
                        <select name="type"
                                class="form-select @error('type') is-invalid @enderror">
                            <option value="news"
                                    {{ old('type', $news->type) === 'news' ? 'selected' : '' }}>
                                Новость
                            </option>
                            <option value="promo"
                                    {{ old('type', $news->type) === 'promo' ? 'selected' : '' }}>
                                Акция
                            </option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Дата публикации --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Дата публикации</label>
                        <input type="date" name="published_at"
                               class="form-control @error('published_at') is-invalid @enderror"
                               value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}">
                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Текущая картинка --}}
                    @if($news->image)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Текущая картинка</label>
                            <img src="{{ Storage::url($news->image) }}"
                                 class="img-fluid rounded shadow-sm d-block mb-2">
                        </div>
                    @endif

                    {{-- Новая картинка --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            {{ $news->image ? 'Заменить картинку' : 'Добавить картинку' }}
                        </label>
                        <input type="file" name="image" accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        <small class="text-muted">Макс. размер: 2МБ</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Статус --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Статус</label>
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="isActive"
                                   {{ old('is_active', $news->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">
                                Опубликована
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Кнопки --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-check-lg"></i> Сохранить изменения
                </button>
                <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection