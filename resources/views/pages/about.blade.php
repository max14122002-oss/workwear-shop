{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <h2 class="mb-4"><i class="bi bi-building"></i> О нас</h2>

        <div class="row g-4">
            {{-- Основная информация --}}
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="fw-bold">Компания «СпецОдежда»</h4>
                        <p class="text-muted">
                            Мы занимаемся продажей профессиональной спецодежды и средств
                            индивидуальной защиты с 2010 года. За это время мы стали одним
                            из ведущих поставщиков спецодежды в регионе.
                        </p>
                        <p class="text-muted">
                            Наш ассортимент включает рабочую одежду для мужчин и женщин:
                            куртки, жилеты, брюки, комбинезоны и зимние костюмы. Вся
                            продукция соответствует российским стандартам качества и
                            безопасности.
                        </p>
                        <p class="text-muted">
                            Мы работаем как с частными лицами так и с крупными
                            предприятиями, обеспечивая корпоративных клиентов
                            спецодеждой оптом.
                        </p>
                    </div>
                </div>

                {{-- Наши принципы --}}
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Наши принципы</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex gap-3">
                                    <i class="bi bi-shield-check text-success fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold">Качество</h6>
                                        <p class="text-muted small">
                                            Вся продукция проходит контроль качества
                                            и сертификацию.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-3">
                                    <i class="bi bi-truck text-primary fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold">Быстрая доставка</h6>
                                        <p class="text-muted small">
                                            Доставляем заказы по всей России
                                            в кратчайшие сроки.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-3">
                                    <i class="bi bi-people text-warning fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold">Клиентоориентированность</h6>
                                        <p class="text-muted small">
                                            Индивидуальный подход к каждому
                                            клиенту.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-3">
                                    <i class="bi bi-cash-coin text-danger fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold">Доступные цены</h6>
                                        <p class="text-muted small">
                                            Лучшие цены без ущерба для
                                            качества продукции.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Правая колонка — статистика --}}
            <div class="col-md-4">
                <div class="card shadow-sm bg-dark text-white mb-4">
                    <div class="card-body text-center">
                        <h2 class="fw-bold display-4">15+</h2>
                        <p>лет на рынке</p>
                    </div>
                </div>
                <div class="card shadow-sm bg-warning mb-4">
                    <div class="card-body text-center">
                        <h2 class="fw-bold display-4">500+</h2>
                        <p>товаров в каталоге</p>
                    </div>
                </div>
                <div class="card shadow-sm bg-success text-white mb-4">
                    <div class="card-body text-center">
                        <h2 class="fw-bold display-4">1000+</h2>
                        <p>довольных клиентов</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection