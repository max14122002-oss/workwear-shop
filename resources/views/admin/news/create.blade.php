{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-lg"></i> Добавить новость</h2>
    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div class="row">
                {{-- Левая колонка --}}
                <div class="col-md-8">
                    {{-- Заголовок --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Заголовок *</label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Введите заголовок">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Анонс --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Краткое описание (анонс) *</label>
                        <textarea name="excerpt" rows="3"
                                  class="form-control @error('excerpt') is-invalid @enderror"
                                  placeholder="Краткое описание для списка новостей">{{ old('excerpt') }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Полный текст --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Полный текст *</label>
                        <textarea name="content" rows="8"
                                  class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Полный текст новости">{{ old('content') }}</textarea>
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
                                    {{ old('type') === 'news' ? 'selected' : '' }}>
                                Новость
                            </option>
                            <option value="promo"
                                    {{ old('type') === 'promo' ? 'selected' : '' }}>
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
                               value="{{ old('published_at', date('Y-m-d')) }}">
                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Картинка --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Картинка</label>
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
                                   {{ old('is_active', true) ? 'checked' : '' }}>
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
                    <i class="bi bi-check-lg"></i> Сохранить
                </button>
                <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection