<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

  
    // عرض قائمة المستخدمين
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.index', compact('users'));  // Changed to admin.users.index
    }

    // عرض نموذج إضافة مستخدم
    public function create()
    {
        return view('admin.create_user');  // Changed to admin.users.create
    }

    // إضافة مستخدم جديد (تم دمج الكودين)
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:user,admin',
        ], [
            'name.required' => 'الاسم مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'كلمة المرور غير متطابقة',
            'role.required' => 'الصلاحية مطلوبة',
        ]);

        // إنشاء المستخدم الجديد
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // رسالة نجاح وإعادة توجيه
        return redirect()
            ->route('index')
            ->with('success', 'تم إضافة المستخدم "' . $user->name . '" بنجاح');
    }

    // عرض نموذج تعديل مستخدم
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    // تحديث بيانات مستخدم
     public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,admin',
        ];

        $messages = [
            'name.required' => 'الاسم مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل',
            'role.required' => 'الصلاحية مطلوبة',
        ];

        // إذا تم إدخال كلمة مرور جديدة، تحقق منها
        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
            $messages['password.min'] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
            $messages['password.confirmed'] = 'كلمة المرور غير متطابقة';
        }

        $request->validate($rules, $messages);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // إذا تم إدخال كلمة مرور جديدة، قم بتشفيرها وحفظها
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('index')
            ->with('success', 'تم تحديث المستخدم "' . $user->name . '" بنجاح');
    }
    // حذف مستخدم
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف نفسك');
        }

        $user->delete();

        return redirect()
            ->route('admin.index')
            ->with('success', 'تم حذف المستخدم "' . $user->name . '" بنجاح');
    }
        

}