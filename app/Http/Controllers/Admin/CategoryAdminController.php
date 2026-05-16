<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryAdminController extends Controller
{
    // 1. عرض كل الأقسام مع عدد المنتجات التابعة لكل قسم (باستخدام count محسّن)
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name', 'asc')->get();

        return response()->json($categories, 200);
    }

    // 2. إضافة قسم جديد تلقائياً مع الـ Slug
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name), // تحويل "Mobile Phones" إلى "mobile-phones"
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'تم إنشاء القسم بنجاح!',
            'category' => $category
        ], 201);
    }

    // 3. عرض تفاصيل قسم واحد مع المنتجات التابعة له
    public function show($id)
    {
        // جلب القسم وتضمين المنتجات التابعة له في استعلام واحد
        $category = Category::with('products')->findOrFail($id);

        return response()->json($category, 200);
    }

    // 4. تعديل بيانات القسم وتحديث الـ Slug إذا تغير الاسم
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string'
        ]);

        // تحديث البيانات المرسلة فقط
        $category->update($request->only(['name', 'description']));

        // إذا قام الأدمن بتغيير الاسم، نعيد توليد الـ Slug تلقائياً
        if ($request->has('name')) {
            $category->update([
                'slug' => Str::slug($request->name)
            ]);
        }

        return response()->json([
            'message' => 'تم تحديث القسم بنجاح',
            'category' => $category
        ], 200);
    }

    // 5. حذف القسم
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // الحذف سيتم بنجاح وسيتم حذف المنتجات المرتبطة به تلقائياً بناءً على الـ Cascade في الـ Migration
        $category->delete();

        return response()->json([
            'message' => 'تم حذف القسم وجميع المنتجات التابعة له بنجاح.'
        ], 200);
    }
}