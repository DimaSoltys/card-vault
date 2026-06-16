@extends('layouts.app')

@section('title', 'База даних Зони')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>☢️ Реєстр об'єктів S.T.A.L.K.E.R. 2</h2>
    <a href="{{ route('admin.cards.create') }}" class="btn btn-warning fw-bold">+ Додати картку до Зони</a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-secondary">
    <div class="card-body p-0">
        <table class="table table-hover table-striped m-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%">ID</th>
                    <th style="width: 10%">Прев'ю</th>
                    <th style="width: 35%">Назва картки</th>
                    <th style="width: 20%">Категорія (Тип)</th>
                    <th style="width: 15%">Виявлено</th>
                    <th style="width: 15%">Дії</th> </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                    <tr>
                        <td><code>#{{ $card->id }}</code></td>
                        <td>
                            @if($card->image)
                                <img src="{{ asset('storage/' . $card->image) }}" alt="{{ $card->name }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white text-center rounded d-flex align-items-center justify-content-center small" style="width: 50px; height: 50px;">No фото</div>
                            @endif
                        </td>
                        <td><strong class="fs-5">{{ $card->name }}</strong></td>
                        <td>
                            @if($card->type === 'Фракція') <span class="badge bg-danger px-3 py-2"> Фракція</span>
                            @elseif($card->type === 'Персонаж') <span class="badge bg-info text-dark px-3 py-2"> Персонаж</span>
                            @elseif($card->type === 'Локація') <span class="badge bg-success px-3 py-2"> X-Лабораторія</span>
                            @elseif($card->type === 'Подія') <span class="badge bg-secondary px-3 py-2"> Подія</span>
                            @elseif($card->type === 'Артефакт') <span class="badge bg-warning text-dark px-3 py-2"> Артефакт</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $card->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.cards.edit', $card->id) }}" class="btn btn-sm btn-outline-dark fw-bold"> Редагувати</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">У базі даних Зони ще немає жодної картки.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection