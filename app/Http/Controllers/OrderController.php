<?php

namespace App\Http\Controllers;

use App\Cart\SessionCart;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function store(Request $request, SessionCart $cart): RedirectResponse
    {
        $lines = $cart->lines();

        if ($lines === []) {
            return redirect()->route('cart.show');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(['cash_on_delivery', 'confirm_first'])],
        ]);

        $order = DB::transaction(function () use ($validated, $lines, $cart): Order {
            $order = Order::query()->create([
                'reference' => $this->reference(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'note' => $validated['note'] ?? null,
                'payment_method' => $validated['payment_method'],
                'total' => $cart->total(),
                'status' => 'received',
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'package_id' => $line['package']['id'],
                    'package_name' => $line['package']['name'],
                    'eggs' => $line['package']['eggs'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['package']['price'],
                    'line_total' => $line['line_total'],
                ]);
            }

            $cart->clear();

            return $order;
        });

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order): View
    {
        $order->load('items');

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    private function reference(): string
    {
        do {
            $reference = Str::upper(Str::random(8));
        } while (Order::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
