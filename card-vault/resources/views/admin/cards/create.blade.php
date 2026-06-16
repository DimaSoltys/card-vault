@extends('layouts.app')

@section('title', 'Додати новий об\'єкт')

@section('content')
<div class="card bg-dark text-white shadow-sm">
    <div class="card-header border-warning text-center">
        <h3 class="text-warning">+ Додати нову картку до Зони</h3>
    </div>
    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger bg-danger text-white border-0">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cards.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Назва картки</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Тип / Категорія</label>
                <select name="type" id="type" class="form-select" required>
                    <option value="">-- Оберіть тип --</option>
                    <option value="Фракція" {{ old('type') == 'Фракція' ? 'selected' : '' }}>Фракція</option>
                    <option value="Персонаж" {{ old('type') == 'Персонаж' ? 'selected' : '' }}>Персонаж</option>
                    <option value="Локація" {{ old('type') == 'Локація' ? 'selected' : '' }}>Локація</option>
                    <option value="Подія" {{ old('type') == 'Подія' ? 'selected' : '' }}>Подія</option>
                    <option value="Артефакт" {{ old('type') == 'Артефакт' ? 'selected' : '' }}>Артефакт</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Прев'ю (зображення)</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 text-dark">Додати картку</button>
        </form>

    </div>
</div>
@endsection