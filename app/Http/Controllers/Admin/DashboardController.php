<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        //! get totalamount + orderscount + customerscount
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $ordersCount = Order::count();
        $customersCount = User::where('role', 'customer')->count(); 
        
        //! get data 
        $lowStockProducts = Product::with('category')
            ->where('stock_quantity', '<', 5)
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();

        //! الأكثر مبيعاة
        $topSellingProducts = DB::table('order_product')
            ->join('products', 'order_product.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                DB::raw('SUM(order_product.quantity) as total_units_sold'),
                DB::raw('SUM(order_product.quantity * order_product.price) as total_sales_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderBy('total_units_sold', 'desc')
            ->take(5)
            ->get();
           //! المبيعات الشهرية
           $monthlySales = Order::where('status', 'completed')
            ->whereYear('created_at', date('Y'))
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as earnings')
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        return response()->json([
            'summary' => [
                'total_revenue' => (float) $totalRevenue,
                'total_orders' => $ordersCount,
                'total_customers' => $customersCount,
            ],
            'low_stock_alerts' => $lowStockProducts->map(function ($product) {
                return [
                    'name' => $product->name,
                    'stock' => $product->stock_quantity,
                    // لن تسبب N+1 بسبب استخدام with()
                    'category' => $product->category->name,
                     
                ];
            }),
            'top_selling_products' => $topSellingProducts,
            'monthly_sales_chart' => $monthlySales
        ], 200);
    }
}