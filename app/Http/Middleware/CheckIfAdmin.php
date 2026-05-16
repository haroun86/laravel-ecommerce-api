<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // أضف dd هنا للاختبار إذا كنت تريد رؤية قيمة الـ role الحقيقية في بوستمان
        // dd(auth()->user()->role);
        // التأكد من أن المستخدم مسجل دخول وأنه Admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }
        return response()->json(['message' => 'Unauthorized Access!'], 403);
    }
}
