@extends('layouts.app')

@section('title', 'Carrito #' . $cart['id'])

@section('content')
<div class="page-header">
    <h1>Carrito #{{ $cart['id'] }}</h1>
    <div class="actions">
        <a href="{{ route('carts.edit', $cart['id']) }}" class="btn btn-primary btn-sm">Editar</a>
        <form action="{{ route('carts.destroy', $cart['id']) }}" method="POST"
              onsubmit="return confirm('¿Eliminar este carrito?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
        </form>
        <a href="{{ route('carts.index') }}" class="btn btn-secondary btn-sm">← Volver</a>
    </div>
</div>

<div class="card" style="margin-bottom:1.5rem;">
    <div class="detail-row">
        <span class="detail-label">ID</span>
        <span class="detail-value">{{ $cart['id'] }}</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">User ID</span>
        <span class="detail-value">{{ $cart['userId'] }}</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Fecha</span>
        <span class="detail-value">
            @if(!empty($cart['date']))
                {{ \Carbon\Carbon::parse($cart['date'])->format('d/m/Y H:i') }}
            @else
                —
            @endif
        </span>
    </div>
</div>

<h2 style="font-size:1.1rem;font-weight:600;margin-bottom:1rem;">
    Productos del Carrito ({{ count($cart['products'] ?? []) }})
</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio Unit.</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($cart['products'] ?? [] as $item)
                @php
                    $product = $item['product'] ?? null;
                    $qty = $item['quantity'] ?? 1;
                    $unitPrice = $product['price'] ?? 0;
                    $subtotal = $unitPrice * $qty;
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>
                        @if($product && !empty($product['image']))
                            <img src="{{ $product['image'] }}" alt="" class="product-thumb">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($product)
                            <a href="{{ route('products.show', $product['id']) }}" style="color:var(--color-accent);text-decoration:none;">
                                {{ $product['title'] }}
                            </a>
                        @else
                            <span class="text-muted">Producto #{{ $item['productId'] ?? '?' }}</span>
                        @endif
                    </td>
                    <td>
                        @if($product)
                            <span class="badge badge-primary">{{ $product['category'] ?? '—' }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td class="price">${{ number_format($unitPrice, 2) }}</td>
                    <td>{{ $qty }}</td>
                    <td class="price">${{ number_format($subtotal, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted" style="text-align:center;padding:2rem">Carrito vacío.</td></tr>
            @endforelse
        </tbody>
        @if($total > 0)
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right;font-weight:600;">Total</td>
                <td class="price" style="font-size:1rem;">${{ number_format($total, 2) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection
