@extends('layouts.app')

@section('title', 'Carritos')

@section('content')
<div class="page-header">
    <h1>Carritos</h1>
    <a href="{{ route('carts.create') }}" class="btn btn-primary">+ Nuevo Carrito</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Fecha</th>
                <th>Productos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($carts as $cart)
            <tr>
                <td>{{ $cart['id'] }}</td>
                <td>{{ $cart['userId'] }}</td>
                <td class="text-muted">
                    @if(!empty($cart['date']))
                        {{ \Carbon\Carbon::parse($cart['date'])->format('d/m/Y') }}
                    @else
                        —
                    @endif
                </td>
                <td>
                    <span class="badge badge-primary">{{ count($cart['products'] ?? []) }} items</span>
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('carts.show', $cart['id']) }}" class="btn btn-secondary btn-sm">Ver</a>
                        <a href="{{ route('carts.edit', $cart['id']) }}" class="btn btn-primary btn-sm">Editar</a>
                        <form action="{{ route('carts.destroy', $cart['id']) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este carrito?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-muted" style="text-align:center;padding:2rem">No hay carritos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
