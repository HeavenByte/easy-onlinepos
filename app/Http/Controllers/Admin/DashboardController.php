<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const PAID = ['paid', 'shipped', 'completed'];

    public function index()
    {
        $today  = Carbon::today();
        $from30 = $today->copy()->subDays(29);

        $orders        = Order::where('created_at', '>=', $from30)->get(['id', 'total', 'status', 'created_at']);
        $revenueOrders = $orders->whereIn('status', self::PAID);
        $customers     = User::where('role', 'customer')->where('created_at', '>=', $from30)->get(['id', 'created_at']);

        // Perbandingan 7 hari terakhir vs 7 hari sebelumnya
        $weekStart = $today->copy()->subDays(6);
        $prevStart = $today->copy()->subDays(13);
        $prevEnd   = $today->copy()->subDays(7)->endOfDay();

        $thisWeek = $orders->filter(fn ($o) => $o->created_at->gte($weekStart));
        $prevWeek = $orders->filter(fn ($o) => $o->created_at->between($prevStart, $prevEnd));

        $changes = [
            'revenue' => $this->pct(
                $thisWeek->whereIn('status', self::PAID)->sum('total'),
                $prevWeek->whereIn('status', self::PAID)->sum('total')
            ),
            'orders'  => $this->pct($thisWeek->count(), $prevWeek->count()),
        ];

        $totals = [
            'revenue'         => (int) Order::whereIn('status', self::PAID)->sum('total'),
            'orders'          => Order::count(),
            'products'        => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock'       => Product::where('stock', '<=', 5)->count(),
            'customers'       => User::where('role', 'customer')->count(),
        ];

        $newCustomers = $customers->filter(fn ($u) => $u->created_at->gte($weekStart))->count();

        $sales = [
            'week'  => $this->series($revenueOrders, 7, $today, true),
            'month' => $this->series($revenueOrders, 30, $today, true),
        ];
        $salesTotals = [
            'week'  => array_sum($sales['week']['values']),
            'month' => array_sum($sales['month']['values']),
        ];
        $orderSpark = $this->series($orders, 7, $today, false);

        $paidOrdersQuery = fn () => DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', self::PAID)
            ->where('orders.created_at', '>=', $from30);

        $categorySales = $paidOrdersQuery()
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->selectRaw('categories.name as name, SUM(order_items.price * order_items.qty) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topProducts = $paidOrdersQuery()
            ->selectRaw('order_items.product_name as name, SUM(order_items.qty) as sold, SUM(order_items.price * order_items.qty) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        $recentOrders = Order::with('items')->latest()->limit(6)->get();

        return view('admin.dashboard', compact(
            'totals', 'changes', 'newCustomers', 'sales', 'salesTotals',
            'orderSpark', 'categorySales', 'topProducts', 'recentOrders'
        ));
    }

    private function pct(float|int $now, float|int $prev): ?float
    {
        return $prev > 0 ? round((($now - $prev) / $prev) * 100, 1) : null;
    }

    private function series(Collection $orders, int $days, Carbon $today, bool $sum): array
    {
        $labels = [];
        $values = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $d   = $today->copy()->subDays($i);
            $day = $orders->filter(fn ($o) => $o->created_at->isSameDay($d));

            $labels[] = $days <= 7
                ? $d->copy()->locale('id')->translatedFormat('D')
                : $d->format('d/m');
            $values[] = $sum ? (int) $day->sum('total') : $day->count();
        }

        return ['labels' => $labels, 'values' => $values];
    }
}