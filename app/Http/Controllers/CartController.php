<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);
        $items = MenuItem::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($items->count() !== count($cart)) {
            $cart = array_intersect_key($cart, $items->all());
            session()->put('cart', $cart);

            return to_route('cart.index')->with('error', 'Un plat indisponible a été retiré du panier.');
        }

        return view('cart.index', [
            'rows' => $this->cartRows($items, $cart),
        ]);
    }

    public function add(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'between:1,20'],
        ]);
        $cart = session()->get('cart', []);
        $id = (string) $menuItem->id;
        $cart[$id] = min(20, ($cart[$id] ?? 0) + ($validated['quantity'] ?? 1));
        session()->put('cart', $cart);

        return to_route('cart.index')->with('success', 'Plat ajouté au panier.');
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'between:1,20'],
        ]);
        $cart = session()->get('cart', []);
        $id = (string) $menuItem->id;

        if (array_key_exists($id, $cart)) {
            $cart[$id] = $validated['quantity'];
            session()->put('cart', $cart);
        }

        return to_route('cart.index')->with('success', 'Panier mis à jour.');
    }

    public function remove(MenuItem $menuItem): RedirectResponse
    {
        $cart = session()->get('cart', []);
        unset($cart[(string) $menuItem->id]);
        session()->put('cart', $cart);

        return to_route('cart.index')->with('success', 'Plat retiré du panier.');
    }

    public function checkout(): View|RedirectResponse
    {
        [$items, $cart] = $this->availableItems();

        if ($items->count() !== count($cart)) {
            return to_route('cart.index')->with('error', 'Un plat indisponible a été retiré du panier.');
        }

        if ($cart === []) {
            return to_route('cart.index')->with('error', 'Votre panier est vide.');
        }

        return view('cart.checkout', [
            'rows' => $this->cartRows($items, $cart),
            'total' => $this->total($items, $cart),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'fulfillment' => ['required', 'in:delivery,pickup'],
            'delivery_address' => ['required_if:fulfillment,delivery', 'nullable', 'string', 'max:1000'],
        ]);
        $cart = session()->get('cart', []);

        if ($cart === []) {
            return to_route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $order = DB::transaction(function () use ($cart, $validated): Order {
            $items = MenuItem::query()
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($items->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Un plat du panier n’est plus disponible. Vérifiez votre panier avant de recommander.',
                ]);
            }

            $totalCents = 0;
            foreach ($cart as $id => $quantity) {
                $item = $items->get((int) $id);
                $totalCents += (int) round((float) $item->price * 100) * (int) $quantity;
            }

            $order = Order::query()->create([
                ...$validated,
                'number' => 'CMD-'.Str::upper((string) Str::ulid()),
                'user_id' => auth()->id(),
                'payment_method' => $validated['fulfillment'] === 'delivery'
                    ? 'cash_on_delivery'
                    : 'pay_at_pickup',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'total' => number_format($totalCents / 100, 2, '.', ''),
            ]);

            foreach ($cart as $id => $quantity) {
                $item = $items->get((int) $id);
                $order->items()->create([
                    'menu_item_id' => $item->id,
                    'name' => $item->name,
                    'unit_price' => $item->price,
                    'quantity' => $quantity,
                ]);
            }

            return $order;
        });

        session()->forget('cart');
        session()->put('last_order_id', $order->id);

        return to_route('orders.confirmation');
    }

    public function confirmation(): View|RedirectResponse
    {
        $orderId = session()->get('last_order_id');

        if (! $orderId) {
            return to_route('home');
        }

        return view('cart.confirmation', [
            'order' => Order::query()->with('items')->findOrFail($orderId),
        ]);
    }

    private function availableItems(): array
    {
        $cart = session()->get('cart', []);
        $items = MenuItem::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return [$items, $cart];
    }

    private function cartRows(Collection $items, array $cart): Collection
    {
        return collect($cart)->map(fn ($quantity, $id) => [
            'item' => $items->get((int) $id),
            'quantity' => (int) $quantity,
        ])->filter(fn ($row) => $row['item'] !== null)->values();
    }

    private function total(Collection $items, array $cart): string
    {
        $cents = 0;
        foreach ($cart as $id => $quantity) {
            $cents += (int) round((float) $items->get((int) $id)->price * 100) * (int) $quantity;
        }

        return number_format($cents / 100, 2, '.', '');
    }
}
