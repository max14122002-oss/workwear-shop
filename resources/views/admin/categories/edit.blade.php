{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Редактировать категорию</h2>
    {{-- Кнопка назад --}}
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- Форма редактирования категории --}}
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT') {{-- Указываем что это PUT запрос (обновление) --}}

            {{-- Название категории --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Название категории *</label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       {{-- old() сохраняет введённое значение, иначе показываем текущее --}}
                       value="{{ old('name', $category->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Текущий slug (только для просмотра) --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Текущий Slug</label>
                <input type="text" class="form-control bg-light"
                       value="{{ $category->slug }}" disabled>
                <small class="text-muted">Slug обновится автоматически при сохранении</small>
            </div>

            {{-- Кнопки --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-check-lg"></i> Сохранить изменения
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection