<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'itemsCount' => MenuItem::query()->count(),
            'categoriesCount' => Category::query()->count(),
            'pendingOrdersCount' => Order::query()->where('status', 'pending')->count(),
            'unreadMessagesCount' => ContactMessage::query()->whereNull('read_at')->count(),
        ]);
    }
}
