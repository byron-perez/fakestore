@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="page-header">
    <h1>Editar Producto #{{ $product['id'] }}</h1>
</div>

<div class="card">
    <form action="{{ route('products.update', $product['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Título *</label>
            <input type="text" name="title" id="title" class="form-control"
                   value="{{ old('title', $product['title']) }}" required>
        </div>

        <div class="form-group">
            <label for="price">Precio *</label>
            <input type="number" name="price" id="price" class="form-control"
                   value="{{ old('price', $product['price']) }}" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $product['description'] ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="category">Categoría</label>
            <input type="text" name="category" id="category" class="form-control"
                   value="{{ old('category', $product['category'] ?? '') }}">
        </div>

        <div class="form-group">
            <label for="image">URL de Imagen</label>
            <input type="url" name="image" id="image" class="form-control"
                   value="{{ old('image', $product['image'] ?? '') }}" placeholder="https://...">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="{{ route('products.show', $product['id']) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
