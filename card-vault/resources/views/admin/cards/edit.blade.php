@extends('layouts.app')

@section('title', 'Редагувати об\'єкт Зони')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3> Редагування картки: {{ $card->name }}</h3>
            <a href="{{ route('admin.cards.index') }}" class="btn btn-sm btn-outline-secondary">Назад до реєстру</a>
        </div>

        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <form action="{{ route('admin.cards.update', $card->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Назва об'єкта / картки</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $card->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label fw-bold">Категорія об'єкта</label>
                        <select name="type" id="type" class="form-select">
                            <option value="Фракція" {{ old('type', $card->type) === 'Фракція' ? 'selected' : '' }}> Фракція (Угруповання)</option>
                            <option value="Персонаж" {{ old('type', $card->type) === 'Персонаж' ? 'selected' : '' }}> Персонаж (Сталкер / НПЦ)</option>
                            <option value="Локація" {{ old('type', $card->type) === 'Локація' ? 'selected' : '' }}> X-Лабораторії (Місцевість)</option>
                            <option value="Подія" {{ old('type', $card->type) === 'Подія' ? 'selected' : '' }}> Подія (Викид, Квест)</option>
                            <option value="Артефакт" {{ old('type', $card->type) === 'Артефакт' ? 'selected' : '' }}> Артефакт (Аномальний утвір)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold d-block">Поточне зображення</label>
                        @if($card->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $card->image) }}" alt="Поточне фото" class="img-thumbnail" style="max-width: 150px; max-height: 150px; object-fit: cover;">
                            </div>
                        @else
                            <p class="text-muted small">Зображення відсутнє</p>
                        @endif

                        <label for="image" class="form-label fw-bold mt-2">Завантажити нове фото (необов'язково)</label>
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                        <small class="text-muted">Якщо залишити пустим, поточне фото не зміниться.</small>
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">Зберегти зміни</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection