{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-tags"></i> Категории</h2>
    {{-- Кнопка добавить категорию --}}
    <a href="{{ route('admin.categories.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg"></i> Добавить категорию
    </a>
</div>

<div class="card shadow">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Товаров</th>  {{-- Количество товаров в категории --}}
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        {{-- ID категории --}}
                        <td>{{ $category->id }}</td>

                        {{-- Название категории --}}
                        <td class="fw-bold">{{ $category->name }}</td>

                        {{-- Slug категории --}}
                        <td class="text-muted">{{ $category->slug }}</td>

                        {{-- Количество товаров (withCount из контроллера) --}}
                        <td>
                            <span class="badge bg-dark">
                                {{ $category->products_count }} шт.
                            </span>
                        </td>

                        {{-- Кнопки действий --}}
                        <td>
                            <div class="d-flex gap-1">
                                {{-- Редактировать --}}
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                {{-- Удалить --}}
                                <form method="POST"
                                      action="{{ route('admin.categories.destroy', $category) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Удалить категорию? Все товары в ней тоже удалятся!')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
