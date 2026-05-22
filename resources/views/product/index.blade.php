@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="page-header">
    <h1>Productos</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Título</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Rating</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product['id'] }}</td>
                <td>
                    @if(!empty($product['image']))
                        <img src="{{ $product['image'] }}" alt="" class="product-thumb">
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="text-truncate">{{ $product['title'] }}</td>
                <td><span class="badge badge-primary">{{ $product['category'] ?? '—' }}</span></td>
                <td class="price">${{ number_format($product['price'], 2) }}</td>
                <td class="text-muted">
                    @if(isset($product['rating']))
                        ★ {{ $product['rating']['rate'] }} ({{ $product['rating']['count'] }})
                    @else
                        —
                    @endif
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('products.show', $product['id']) }}" class="btn btn-secondary btn-sm">Ver</a>
                        <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-primary btn-sm">Editar</a>
                        <form action="{{ route('products.destroy', $product['id']) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-muted" style="text-align:center;padding:2rem">No hay productos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
