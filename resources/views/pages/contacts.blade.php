{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <h2 class="mb-4"><i class="bi bi-telephone"></i> Контакты</h2>

        <div class="row g-4">
            {{-- Левая колонка — контактная информация --}}
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Наши контакты</h5>
                    </div>
                    <div class="card-body">
                        {{-- Адрес --}}
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-geo-alt-fill text-danger fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Адрес</h6>
                                <p class="text-muted mb-0">
                                    г. Севастополь, ул. Рыбаков, д. 5А, офис 219
                                </p>
                            </div>
                        </div>

                        {{-- Телефон --}}
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-telephone-fill text-success fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Телефон</h6>
                                <p class="text-muted mb-0">
                                    <a href="tel:+79781234567" class="text-decoration-none">
                                        +7 (978) 676-29-41
                                    </a>
                                </p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-envelope-fill text-primary fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Email</h6>
                                <p class="text-muted mb-0">
                                    <a href="mailto:info@workwear.com"
                                       class="text-decoration-none">
                                        info@workwear.com
                                    </a>
                                </p>
                            </div>
                        </div>

                        {{-- Режим работы --}}
                        <div class="d-flex gap-3">
                            <i class="bi bi-clock-fill text-warning fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Режим работы</h6>
                                <p class="text-muted mb-0">
                                    Пн-Пт: 9:00 — 18:00<br>
                                    Сб-Вс: выходной
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Правая колонка — форма обратной связи --}}
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Обратная связь</h5>
                    </div>
                    <div class="card-body">
                        {{-- Сообщение об успехе --}}
                        @if(session('contact_success'))
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i>
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contacts.send') }}">
                            @csrf

                            {{-- ФИО --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">ФИО *</label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Иванов Иван Иванович"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="ivan@example.com"
                                       value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Телефон --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Телефон</label>
                                <input type="text" name="phone"
                                       class="form-control"
                                       placeholder="+7 (999) 999-99-99"
                                       value="{{ old('phone') }}">
                            </div>

                            {{-- Сообщение --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Сообщение *</label>
                                <textarea name="message" rows="4"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Ваш вопрос или сообщение...">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-dark w-100">
                                <i class="bi bi-send"></i> Отправить сообщение
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection