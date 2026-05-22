@extends('layouts.app')

@section('title', $product['title'])

@section('content')
<div class="page-header">
    <h1>Detalle del Producto</h1>
    <div class="actions">
        <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-primary btn-sm">Editar</a>
        <form action="{{ route('products.destroy', $product['id']) }}" method="POST"
              onsubmit="return confirm('¿Eliminar este producto?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
        </form>
        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">← Volver</a>
    </div>
</div>

<div class="card" style="display:flex; gap:2rem; flex-wrap:wrap;">
    @if(!empty($product['image']))
        <div>
            <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" class="product-image-lg">
        </div>
    @endif

    <div style="flex:1; min-width:280px;">
        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span class="detail-value">{{ $product['id'] }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Título</span>
            <span class="detail-value">{{ $product['title'] }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Precio</span>
            <span class="detail-value price">${{ number_format($product['price'], 2) }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Categoría</span>
            <span class="detail-value">
                <span class="badge badge-primary">{{ $product['category'] ?? '—' }}</span>
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Descripción</span>
            <span class="detail-value">{{ $product['description'] ?? '—' }}</span>
        </div>
        @if(isset($product['rating']))
        <div class="detail-row">
            <span class="detail-label">Rating</span>
            <span class="detail-value">★ {{ $product['rating']['rate'] }} ({{ $product['rating']['count'] }} reseñas)</span>
        </div>
        @endif
    </div>
</div>
@endsection
