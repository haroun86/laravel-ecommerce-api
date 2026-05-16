<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    // عرض كل طلبات المتجر للـ Admin مع بيانات العملاء (حل مشكلة N+1)
    public function index()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();

        return response()->json($orders, 200);
    }

    // تأكيد أو تغيير حالة الطلب (تحديث الـ Status)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => "تم تحديث حالة الطلب رقم #{$order->id} بنجاح إلى: {$order->status}",
            'order' => $order
        ], 200);
    }
}