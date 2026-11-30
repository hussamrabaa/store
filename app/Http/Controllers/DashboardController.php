<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = $user->orders();

        return view('dashboard', [
            'user' => $user,
            'ordersCount' => $orders->count(),
            'latestOrder' => $user->orders()->latest()->first(),
        ]);
    }
}
