<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    // جلب كل المنتجات للأدمن مع الأقسام التابعة لها لتجنب الـ N+1
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return response()->json($products, 200);
    }

    // جلب تفاصيل منتج واحد محدد
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return response()->json($product, 200);
    }
    // إضافة منتج جديد
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name), // توليد الـ slug تلقائياً من الاسم
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
        ]);

        return response()->json(['message' => 'تم إضافة المنتج بنجاح!', 'product' => $product], 201);
    }

    // تعديل منتج
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock_quantity' => 'sometimes|integer|min:0',
        ]);

        $product->update($request->all());

        if ($request->has('name')) {
            $product->update(['slug' => Str::slug($request->name)]);
        }

        return response()->json(['message' => 'تم تحديث المنتج بنجاح', 'product' => $product], 200);
    }

    // حذف منتج
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'تم حذف المنتج بنجاح من قاعدة البيانات'], 200);
    }
}