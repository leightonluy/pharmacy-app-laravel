<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Medicine;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin' || $user->role === 'pharmacist') {
            $orders = Order::with('user', 'orderItems')->paginate(15);
        } else {
            $orders = $user->orders()->with('orderItems')->paginate(15);
        }
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $medicines = Medicine::all();
        return view('orders.create', compact('medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
            'prescription_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $total = 0;
        $order = new Order([
            'user_id' => Auth::id(),
            'status' => 'pending_payment',
            'total_price' => 0,
        ]);

        if ($request->hasFile('prescription_file')) {
            $order->prescription_file = $request->file('prescription_file')->store('prescriptions', 'private');
        }

        $order->save();

        foreach ($validated['items'] as $item) {
            $medicine = Medicine::find($item['medicine_id']);
            $price = $medicine->price;
            $itemTotal = $price * $item['quantity'];
            $total += $itemTotal;

            OrderItem::create([
                'order_id' => $order->id,
                'medicine_id' => $item['medicine_id'],
                'quantity' => $item['quantity'],
                'price' => $price,
            ]);
        }

        $order->update(['total_price' => $total]);

        return redirect('/orders')->with('success', 'Order created successfully');
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('user', 'orderItems.medicine', 'verifier');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $user = Auth::user();
        // Allow admin to view any order, otherwise check ownership
        if ($user->role !== 'admin') {
            $this->authorizeOrder($order);
        }
        
        // Get all medicines for the dropdown if customer is editing
        $medicines = Medicine::all();
        
        return view('orders.edit', compact('order', 'medicines'));
    }

    public function update(Request $request, Order $order)
    {
        $user = Auth::user();
        // Allow admin to edit any order, otherwise check ownership
        if ($user->role !== 'admin') {
            $this->authorizeOrder($order);
        }

        // Role-based updates
        if ($user->role === 'customer') {
            // Customers can edit order items but not status
            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.medicine_id' => 'required|exists:medicines,id',
                'items.*.quantity' => 'required|integer|min:1',
            ]);

            // Delete existing order items
            $order->orderItems()->delete();

            // Add new items and calculate total
            $total = 0;
            foreach ($validated['items'] as $item) {
                $medicine = Medicine::find($item['medicine_id']);
                $price = $medicine->price;
                $itemTotal = $price * $item['quantity'];
                $total += $itemTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_id' => $item['medicine_id'],
                    'quantity' => $item['quantity'],
                    'price' => $price,
                ]);
            }

            $order->update(['total_price' => $total]);
            return redirect("/orders/{$order->id}")->with('success', 'Order items updated successfully');
        } elseif ($user->role === 'admin') {
            // Admins can set any status
            $validated = $request->validate([
                'status' => 'required|in:pending_payment,pending_verification,processing,completed,rejected',
                'rejection_reason' => 'nullable|string|required_if:status,rejected',
            ]);
            $order->update($validated);
            return redirect("/orders/{$order->id}")->with('success', 'Order status updated successfully');
        } elseif ($user->role === 'pharmacist') {
            // Pharmacists can only set to processing or rejected
            $validated = $request->validate([
                'status' => 'required|in:pending_verification,processing,rejected',
                'rejection_reason' => 'nullable|string|required_if:status,rejected',
            ]);
            $order->update($validated);
            return redirect("/orders/{$order->id}")->with('success', 'Order status updated successfully');
        }

        abort(403, 'Unauthorized action');
    }

    public function destroy(Order $order)
    {
        $this->authorizeOrder($order);
        $order->delete();
        return redirect('/orders')->with('success', 'Order deleted successfully');
    }

    public function verify(Order $order)
    {
        $user = Auth::user();
        if ($user->role !== 'pharmacist') {
            abort(403, 'Only pharmacists can verify orders');
        }
        $order->update([
            'status' => 'processing',
            'verified_by' => Auth::id(),
        ]);
        return redirect("/orders/{$order->id}")->with('success', 'Order verified successfully');
    }

    protected function authorizeOrder(Order $order)
    {
        $user = Auth::user();
        if ($user->id !== $order->user_id && $user->role === 'customer') {
            abort(403);
        }
    }
}
