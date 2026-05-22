@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="page-header">
    <h1>Crear Producto</h1>
</div>

<div class="card">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Título *</label>
            <input type="text" name="title" id="title" class="form-control"
                   value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label for="price">Precio *</label>
            <input type="number" name="price" id="price" class="form-control"
                   value="{{ old('price') }}" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="category">Categoría</label>
            <input type="text" name="category" id="category" class="form-control"
                   value="{{ old('category') }}">
        </div>

        <div class="form-group">
            <label for="image">URL de Imagen</label>
            <input type="url" name="image" id="image" class="form-control"
                   value="{{ old('image') }}" placeholder="https://...">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Crear Producto</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
