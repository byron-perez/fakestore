<?php

declare(strict_types=1);

namespace App\UI\Product\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Src\Product\Application\Create\ProductCreator;
use Src\Product\Application\Delete\ProductDeleter;
use Src\Product\Application\Read\ProductFinder;
use Src\Product\Application\Read\ProductsLister;
use Src\Product\Application\Update\ProductUpdater;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductsLister $lister,
        private readonly ProductFinder $finder,
        private readonly ProductCreator $creator,
        private readonly ProductUpdater $updater,
        private readonly ProductDeleter $deleter,
    ) {}

    public function index(): View
    {
        $products = ($this->lister)();

        return view('product.index', compact('products'));
    }

    public function create(): View
    {
        return view('product.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'image'       => 'nullable|url',
        ]);

        ($this->creator)($data);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function show(int $id): View
    {
        $product = ($this->finder)($id);

        abort_if($product === null, 404, 'Producto no encontrado.');

        return view('product.show', compact('product'));
    }

    public function edit(int $id): View
    {
        $product = ($this->finder)($id);

        abort_if($product === null, 404, 'Producto no encontrado.');

        return view('product.edit', compact('product'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'image'       => 'nullable|url',
        ]);

        ($this->updater)($id, $data);

        return redirect()->route('products.show', $id)
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        ($this->deleter)($id);

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
