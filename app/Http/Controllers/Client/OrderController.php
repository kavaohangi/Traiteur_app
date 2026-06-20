<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Order;
use App\Models\Service;
use App\Support\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', 'string'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'payment' => ['nullable', 'in:paid,partial,unpaid'],
        ]);

        $query = Order::where('client_id', Auth::id())
            ->withCount('items')
            ->with('payments')
            ->latest();

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        // Filtre paiement basé sur les tranches approuvées.
        if (! empty($filters['payment'])) {
            $approved = fn ($q) => $q->where('status', 'approved');
            $approvedTranche = fn (int $t) => fn ($q) => $q->where('status', 'approved')->where('tranche', $t);

            match ($filters['payment']) {
                // Les 2 tranches approuvées
                'paid' => $query->whereHas('payments', $approvedTranche(1))
                    ->whereHas('payments', $approvedTranche(2)),
                // Aucune tranche approuvée
                'unpaid' => $query->whereDoesntHave('payments', $approved),
                // Au moins une tranche approuvée mais pas les deux
                'partial' => $query->whereHas('payments', $approved)
                    ->where(fn ($q) => $q->whereDoesntHave('payments', $approvedTranche(1))
                        ->orWhereDoesntHave('payments', $approvedTranche(2))),
            };
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('client.orders.index', [
            'orders' => $orders,
            'statuses' => Order::$statusLabels,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $services = Service::active()->where('is_available', true)->orderBy('name')->get();
        $eventTypes = EventType::where('is_active', true)->orderBy('name')->get();

        return view('client.orders.create', compact('services', 'eventTypes'));
    }

    public function store(Request $request)
    {
        $data = $this->validateOrder($request);

        // Le type "menus seuls" est toujours facturé automatiquement.
        $isEvent = $data['type'] === Order::TYPE_EVENT;
        $billingMode = $isEvent ? $data['billing_mode'] : Order::BILLING_AUTO;
        $isQuote = $billingMode === Order::BILLING_QUOTE;

        $order = DB::transaction(function () use ($data, $isEvent, $billingMode, $isQuote) {
            $order = Order::create([
                'client_id' => Auth::id(),
                'status' => Order::STATUS_PENDING,
                'type' => $data['type'],
                'billing_mode' => $billingMode,
                'event_type_id' => $isEvent ? ($data['event_type_id'] ?? null) : null,
                'contact_phone' => $data['contact_phone'],
                'guests_count' => $isEvent ? ($data['guests_count'] ?? null) : null,
                'vegetarian_count' => $isEvent ? ($data['vegetarian_count'] ?? null) : null,
                'allergens' => $isEvent ? ($data['allergens'] ?? null) : null,
                'allergic_count' => $isEvent ? ($data['allergic_count'] ?? null) : null,
                'quote_status' => $isQuote ? Order::QUOTE_REQUESTED : Order::QUOTE_NONE,
                'event_date' => $data['event_date'] ?? null,
                'delivery_address' => $data['delivery_address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total' => 0,
            ]);

            $itemsTotal = $this->syncItems($order, $data['items']);

            // Facturation auto : montant chiffré immédiatement.
            // Devis : montant fixé par l'admin lors de la soumission du devis.
            $order->update(['total' => $isQuote ? 0 : $itemsTotal]);

            return $order;
        });

        OrderNotifier::placed($order->load('client'));

        $message = $isQuote
            ? 'Demande de devis envoyée. L\'administrateur vous transmettra le devis à régler en 2 tranches.'
            : 'Commande créée. Veuillez régler la 1ère tranche (50%).';

        return redirect()->route('client.orders.show', $order)->with('success', $message);
    }

    public function show(Order $order)
    {
        $this->authorizeOwner($order);
        $order->load(['items', 'payments', 'team', 'livreur', 'eventType']);

        return view('client.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $this->authorizeOwner($order);
        abort_unless($order->isEditableByClient(), 403, 'Cette commande ne peut plus être modifiée.');

        $order->load('items');
        $services = Service::active()->where('is_available', true)->orderBy('name')->get();
        $eventTypes = EventType::where('is_active', true)->orderBy('name')->get();

        return view('client.orders.edit', compact('order', 'services', 'eventTypes'));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOwner($order);
        abort_unless($order->isEditableByClient(), 403, 'Cette commande ne peut plus être modifiée.');

        $data = $this->validateOrder($request);

        DB::transaction(function () use ($order, $data) {
            $order->update([
                'contact_phone' => $data['contact_phone'],
                'event_date' => $data['event_date'] ?? null,
                'delivery_address' => $data['delivery_address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'vegetarian_count' => $order->type === Order::TYPE_EVENT ? ($data['vegetarian_count'] ?? null) : null,
                'allergens' => $order->type === Order::TYPE_EVENT ? ($data['allergens'] ?? null) : null,
                'allergic_count' => $order->type === Order::TYPE_EVENT ? ($data['allergic_count'] ?? null) : null,
            ]);

            $order->items()->delete();
            $itemsTotal = $this->syncItems($order, $data['items']);
            // En mode devis non encore soumis, le total reste fixé par l'admin (0 ici).
            $order->update(['total' => $order->isQuoteMode() ? 0 : $itemsTotal]);
        });

        return redirect()
            ->route('client.orders.show', $order)
            ->with('success', 'Commande modifiée.');
    }

    public function destroy(Order $order)
    {
        $this->authorizeOwner($order);
        abort_unless($order->isEditableByClient(), 403);
        $order->delete();

        return redirect()->route('client.orders.index')->with('success', 'Commande annulée.');
    }

    public function confirmReception(Order $order)
    {
        $this->authorizeOwner($order);

        // (B) Acquittement autorisé uniquement si livré ET 2ème tranche approuvée.
        if (! $order->load('payments')->canConfirmReception()) {
            return back()->with('error', "Acquittement impossible : la livraison doit être confirmée et la 2ème tranche payée/validée.");
        }

        $order->update(['status' => Order::STATUS_COMPLETED]);

        OrderNotifier::receptionConfirmed($order->load('client'));

        return back()->with('success', 'Réception confirmée. Merci !');
    }

    protected function syncItems(Order $order, array $items): float
    {
        $total = 0;

        foreach ($items as $serviceId => $qty) {
            $qty = (int) $qty;
            if ($qty < 1) {
                continue;
            }

            $service = Service::find($serviceId);
            if (! $service || ! $service->is_available) {
                continue;
            }

            $subtotal = $service->price * $qty;
            $total += $subtotal;

            $order->items()->create([
                'service_id' => $service->id,
                'service_name' => $service->name,
                'unit_price' => $service->price,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ]);
        }

        return $total;
    }

    protected function validateOrder(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'in:menu,event'],
            'contact_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{6,30}$/'],
            'billing_mode' => ['required_if:type,event', 'in:auto,quote'],
            'event_type_id' => ['required_if:type,event', 'nullable', 'exists:event_types,id'],
            'guests_count' => ['required_if:type,event', 'nullable', 'integer', 'min:1'],
            'vegetarian_count' => ['nullable', 'integer', 'min:0'],
            'allergens' => ['nullable', 'string', 'max:255'],
            'allergic_count' => ['nullable', 'required_with:allergens', 'integer', 'min:1'],
            'event_date' => ['nullable', 'date'],
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0'],
        ], [
            'contact_phone.required' => 'Le numéro de téléphone de contact est obligatoire.',
            'contact_phone.regex' => 'Le numéro de téléphone n\'est pas valide.',
            'allergic_count.required_with' => 'Indiquez le nombre de personnes allergiques.',
        ]);

        $hasItem = collect($data['items'])->filter(fn ($q) => (int) $q > 0)->isNotEmpty();
        if (! $hasItem) {
            throw ValidationException::withMessages([
                'items' => 'Sélectionnez au moins un menu.',
            ]);
        }

        return $data;
    }

    protected function authorizeOwner(Order $order): void
    {
        abort_unless($order->client_id === Auth::id(), 403);
    }
}
