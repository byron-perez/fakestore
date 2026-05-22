@extends('layouts.app')

@section('title', 'Crear Carrito')

@section('content')
<div class="page-header">
    <h1>Crear Carrito</h1>
</div>

<div class="card">
    <form action="{{ route('carts.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="userId">User ID *</label>
            <input type="number" name="userId" id="userId" class="form-control"
                   value="{{ old('userId', 1) }}" min="1" required>
        </div>

        <div class="form-group">
            <label>Productos *</label>
            <p class="text-muted" style="font-size:.8rem;margin-bottom:.5rem">
                Selecciona los productos que deseas agregar al carrito.
            </p>
            <div id="product-selector" style="max-height:300px;overflow-y:auto;border:1px solid var(--color-border);border-radius:var(--radius);padding:.5rem;">
                @foreach($products as $product)
                <label style="display:flex;align-items:center;gap:.5rem;padding:.4rem .5rem;cursor:pointer;border-radius:4px;"
                       onmouseover="this.style.background='var(--color-surface-hover)'"
                       onmouseout="this.style.background='transparent'">
                    <input type="checkbox" name="products[][id]" value="{{ $product['id'] }}">
                    @if(!empty($product['image']))
                        <img src="{{ $product['image'] }}" alt="" class="product-thumb" style="width:28px;height:28px;">
                    @endif
                    <span style="flex:1;font-size:.85rem;">{{ $product['title'] }}</span>
                    <span class="price" style="font-size:.8rem;">${{ number_format($product['price'], 2) }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Crear Carrito</button>
            <a href="{{ route('carts.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
