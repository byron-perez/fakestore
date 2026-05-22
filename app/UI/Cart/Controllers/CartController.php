<?php

declare(strict_types=1);

namespace App\UI\Cart\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Src\Cart\Application\Create\CartCreator;
use Src\Cart\Application\Delete\CartDeleter;
use Src\Cart\Application\Read\CartFinder;
use Src\Cart\Application\Read\CartsLister;
use Src\Cart\Application\Update\CartUpdater;
use Src\Product\Application\Read\ProductsLister;

class CartController extends Controller
{
    public function __construct(
        private readonly CartsLister $lister,
        private readonly CartFinder $finder,
        private readonly CartCreator $creator,
        private readonly CartUpdater $updater,
        private readonly CartDeleter $deleter,
        private readonly ProductsLister $productsLister,
    ) {}

    public function index(): View
    {
        $carts = ($this->lister)();

        return view('cart.index', compact('carts'));
    }

    public function create(): View
    {
        // Necesitamos la lista de productos para el formulario de selección
        $products = ($this->productsLister)();

        return view('cart.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'userId'       => 'required|integer|min:1',
            'products'     => 'required|array|min:1',
            'products.*.id' => 'required|integer',
        ]);

        ($this->creator)($data);

        return redirect()->route('carts.index')
            ->with('success', 'Carrito creado exitosamente.');
    }

    public function show(int $id): View
    {
        $cart = ($this->finder)($id);

        abort_if($cart === null, 404, 'Carrito no encontrado.');

        return view('cart.show', compact('cart'));
    }

    public function edit(int $id): View
    {
        $cart = ($this->finder)($id);

        abort_if($cart === null, 404, 'Carrito no encontrado.');

        $products = ($this->productsLister)();

        return view('cart.edit', compact('cart', 'products'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'userId'       => 'required|integer|min:1',
            'products'     => 'required|array|min:1',
            'products.*.id' => 'required|integer',
        ]);

        ($this->updater)($id, $data);

        return redirect()->route('carts.show', $id)
            ->with('success', 'Carrito actualizado exitosamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        ($this->deleter)($id);

        return redirect()->route('carts.index')
            ->with('success', 'Carrito eliminado exitosamente.');
    }
}
