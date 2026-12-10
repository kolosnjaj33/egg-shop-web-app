<?php

namespace App\Http\Controllers;

use App\Cart\SessionCart;
use App\Catalog\EggPackageCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function show(SessionCart $cart): View
    {
        $lines = $cart->lines();

        return view('cart.show', [
            'lines' => $lines,
            'total' => $cart->total(),
            'cartLines' => array_map(fn (array $line): array => [
                'id' => $line['package']['id'],
                'quantity' => $line['quantity'],
                'unitPrice' => $line['package']['price'],
            ], $lines),
        ]);
    }

    public function store(Request $request, SessionCart $cart): RedirectResponse
    {
        $validated = $request->validate([
            'package' => ['required', 'string', Rule::in(EggPackageCatalog::ids())],
        ]);

        $cart->add($validated['package']);

        return redirect()->route('cart.show');
    }

    public function update(Request $request, SessionCart $cart, string $package): RedirectResponse
    {
        abort_unless(EggPackageCatalog::find($package) !== null, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cart->update($package, $validated['quantity']);

        return redirect()->route('cart.show');
    }

    public function destroy(SessionCart $cart, string $package): RedirectResponse
    {
        abort_unless(EggPackageCatalog::find($package) !== null, 404);

        $cart->remove($package);

        return redirect()->route('cart.show');
    }
}
