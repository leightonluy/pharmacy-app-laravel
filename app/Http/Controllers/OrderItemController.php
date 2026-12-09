<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Medicine;
use Illuminate\Support\Facades\Auth;

class OrderItemController extends Controller
{
    public function store(Request $request)
    {
        $order = Order::find($request->order_id);
        $user = Auth::user();
        if ($user->id !== $order->user_id && $user->role !== 'admin' && $user->role !== 'pharmacist') {
            abort(403, 'Unauthorized to modify this order');
        }

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $medicine = Medicine::find($validated['medicine_id']);
        $price = $medicine->price;

        OrderItem::create([
            'order_id' => $validated['order_id'],
            'medicine_id' => $validated['medicine_id'],
            'quantity' => $validated['quantity'],
            'price' => $price,
        ]);

        return redirect("/orders/{$order->id}")->with('success', 'Item added to order');
    }

    public function destroy(OrderItem $orderItem)
    {
        $user = Auth::user();
        if ($user->id !== $orderItem->order->user_id && $user->role !== 'admin' && $user->role !== 'pharmacist') {
            abort(403, 'Unauthorized to modify this order');
        }
        $orderItem->delete();
        return redirect("/orders/{$orderItem->order->id}")->with('success', 'Item removed from order');
    }
}
