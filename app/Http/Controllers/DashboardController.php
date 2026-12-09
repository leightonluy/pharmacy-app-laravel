<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = [
            'totalMedicines' => Medicine::count(),
            'totalOrders' => Order::count(),
            'totalUsers' => User::count(),
        ];

        if ($user->role === 'customer') {
            $data['myOrders'] = $user->orders()->count();
            $data['pendingOrders'] = $user->orders()->where('status', 'pending_payment')->count();
            return view('dashboard.customer', compact('data'));
        } elseif ($user->role === 'pharmacist') {
            $data['pendingVerification'] = Order::where('status', 'pending_verification')->count();
            $data['processingOrders'] = Order::where('status', 'processing')->count();
            return view('dashboard.pharmacist', compact('data'));
        } elseif ($user->role === 'admin') {
            $data['recentOrders'] = Order::latest()->take(10)->get();
            return view('dashboard.admin', compact('data'));
        }

        return view('dashboard.index', compact('data'));
    }
}
