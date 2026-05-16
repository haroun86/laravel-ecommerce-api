<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

//! 1. Public Routes (متاحة للجميع بدون تسجيل)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

//! 2. Protected Routes (تتطلب تسجيل دخول كـ Customer أو Admin)
Route::middleware('auth:sanctum')->group(function () {

    // إدارة الحساب الشخصي
    Route::get('/user', function (Request $request) {
        return $request->user(); });
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // إتمام عملية الشراء (Checkout)
    Route::post('/checkout', [OrderController::class, 'checkout']);
});

//! 3. Admin Dashboard Routes (محمية وصالحة فقط للـ Admin)
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {

    // تقارير وإحصائيات لوحة التحكم
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // إدارة الطلبات (رؤية كل طلبات المتجر وتحديث حالتها لتأكيدها)
    Route::get('/orders', [OrderAdminController::class, 'index']);
    Route::patch('/orders/{id}/status', [OrderAdminController::class, 'updateStatus']);

    // التحكم الكامل بالأقسام (CRUD للأدمن عبر الـ Admin Controller)
    Route::apiResource('categories', CategoryAdminController::class);

    // التحكم الكامل بالمنتجات (CRUD للأدمن عبر الـ Admin Controller)
    Route::apiResource('products', ProductAdminController::class);
});