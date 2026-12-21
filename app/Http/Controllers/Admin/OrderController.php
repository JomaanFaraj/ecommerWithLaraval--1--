<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString());

        $orders = Order::with('user')
            ->withCount('items')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->string('q')->toString();
                $q->where(fn ($q) => $q
                    ->where('number', 'like', "%{$term}%")
                    ->orWhere('shipping_name', 'like', "%{$term}%")
                    ->orWhere('shipping_phone', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => OrderStatus::cases(),
            'current' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('update', $order);
        $this->orders->changeStatus($order, OrderStatus::from($request->validated('status')));

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }
}
