{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-newspaper"></i> Новости и акции</h2>
    {{-- Кнопка добавить --}}
    <a href="{{ route('admin.news.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg"></i> Добавить
    </a>
</div>

<div class="card shadow">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Тип</th>
                    <th>Дата публикации</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($news as $item)
                    <tr>
                        {{-- ID --}}
                        <td>{{ $item->id }}</td>

                        {{-- Заголовок --}}
                        <td>{{ $item->title }}</td>

                        {{-- Тип --}}
                        <td>
                            @if($item->type === 'promo')
                                <span class="badge bg-danger">Акция</span>
                            @else
                                <span class="badge bg-dark">Новость</span>
                            @endif
                        </td>

                        {{-- Дата публикации --}}
                        <td>{{ $item->published_at?->format('d.m.Y') }}</td>

                        {{-- Статус --}}
                        <td>
                            @if($item->is_active)
                                <span class="badge bg-success">Опубликована</span>
                            @else
                                <span class="badge bg-secondary">Скрыта</span>
                            @endif
                        </td>

                        {{-- Кнопки действий --}}
                        <td>
                            <div class="d-flex gap-1">
                                {{-- Редактировать --}}
                                <a href="{{ route('admin.news.edit', $item) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                {{-- Удалить --}}
                                <form method="POST"
                                      action="{{ route('admin.news.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Удалить?')">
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
    <div class="card-footer">
        {{ $news->links() }}
    </div>
</div>
@endsection