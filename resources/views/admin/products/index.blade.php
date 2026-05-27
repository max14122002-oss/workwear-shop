{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-box-seam"></i> Товары</h2>
    {{-- Кнопка добавить товар --}}
    <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg"></i> Добавить товар
    </a>
</div>

<div class="card shadow">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Склад</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        {{-- ID товара --}}
                        <td>{{ $product->id }}</td>

                        {{-- Фото товара --}}
                        <td>
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                     width="50" height="50"
                                     style="object-fit: cover;" class="rounded">
                            @else
                                <div class="bg-secondary rounded d-flex align-items-center
                                            justify-content-center" style="width:50px;height:50px;">
                                    <i class="bi bi-image text-white"></i>
                                </div>
                            @endif
                        </td>

                        {{-- Название --}}
                        <td>{{ $product->name }}</td>

                        {{-- Категория --}}
                        <td>{{ $product->category->name }}</td>

                        {{-- Цена --}}
                        <td class="text-danger fw-bold">
                            {{ number_format($product->price, 2, '.', ' ') }} ₽
                        </td>

                        {{-- Количество на складе --}}
                        <td>{{ $product->stock }} шт.</td>

                        {{-- Статус активности --}}
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">Активен</span>
                            @else
                                <span class="badge bg-secondary">Скрыт</span>
                            @endif
                        </td>

                        {{-- Кнопки действий --}}
                        <td>
                            <div class="d-flex gap-1">
                                {{-- Редактировать --}}
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                {{-- Удалить --}}
                                <form method="POST"
                                      action="{{ route('admin.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Удалить товар?')">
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
    {{-- Пагинация --}}
    <div class="card-footer">
        {{ $products->links() }}
    </div>
</div>
@endsection