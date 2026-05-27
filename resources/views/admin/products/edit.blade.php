{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Редактировать товар</h2>
    {{-- Кнопка назад --}}
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- Форма редактирования, method POST + @method('PUT') = PUT запрос --}}
        <form method="POST" action="{{ route('admin.products.update', $product) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Указываем что это PUT запрос (обновление) --}}

            <div class="row">
                {{-- Левая колонка --}}
                <div class="col-md-8">
                    {{-- Название товара --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Название *</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Описание товара --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Описание</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        {{-- Цена --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Цена (₽) *</label>
                                <input type="number" name="price" step="0.01"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Количество на складе --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Количество на складе *</label>
                                <input type="number" name="stock"
                                       class="form-control @error('stock') is-invalid @enderror"
                                       value="{{ old('stock', $product->stock) }}">
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Категория --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Категория *</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Выберите категорию</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                        {{-- Выбираем текущую категорию товара --}}
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Правая колонка --}}
                <div class="col-md-4">
                    {{-- Текущая картинка --}}
                    @if($product->image)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Текущее фото</label>
                            <img src="{{ Storage::url($product->image) }}"
                                 class="img-fluid rounded shadow-sm d-block mb-2">
                        </div>
                    @endif

                    {{-- Загрузка новой картинки --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            {{ $product->image ? 'Заменить фото' : 'Добавить фото' }}
                        </label>
                        <input type="file" name="image" accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        <small class="text-muted">Макс. размер: 2МБ</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Активность товара --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Статус</label>
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="isActive"
                                   {{-- Оставляем текущее состояние --}}
                                   {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">
                                Товар активен (виден в каталоге)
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
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection