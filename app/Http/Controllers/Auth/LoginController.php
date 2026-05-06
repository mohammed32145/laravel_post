<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * معالجة طلب تسجيل الدخول
     */
    public function login(Request $request)
    {
        // التحقق من صحة البيانات
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
        ]);

        // محاولة تسجيل الدخول
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // تجديد الجلسة لمنع هجمات Session Fixation
            $request->session()->regenerate();

            // التحقق من صلاحية المستخدم وتوجيهه للصفحة المناسبة
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                // أدمن → يروح للصفحة الرئيسية للأدمن
                return redirect()->route('index')->with('success', 'مرحباً بك في لوحة التحكم');
            }
            
            // مستخدم عادي → يروح للوحة تحكم المستخدم
            return redirect()->route('user.dashboard')->with('success', 'تم تسجيل الدخول بنجاح');
        }

        // فشل تسجيل الدخول
        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
        ])->onlyInput('email');
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}