<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * عرض العملاء والبحث عنهم.
     */
    public function index(Request $request): View
    {
        $customers = User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * عرض تفاصيل العميل وطلباته.
     */
    public function show(User $customer): View
    {
        abort_unless($customer->role === 'customer', 404);

        $customer->loadCount('orders');

        $orders = $customer->orders()
            ->latest()
            ->paginate(10);

        return view('admin.customers.show', compact('customer', 'orders'));
    }
}
