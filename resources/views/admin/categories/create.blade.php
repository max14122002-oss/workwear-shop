{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-lg"></i> Добавить категорию</h2>
    {{-- Кнопка назад --}}
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- Форма создания категории --}}
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            {{-- Название категории --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Название категории *</label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Например: Куртки и жилеты">
                {{-- Slug генерируется автоматически в контроллере --}}
                <small class="text-muted">Slug будет сгенерирован автоматически</small>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Кнопки --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-check-lg"></i> Сохранить
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection