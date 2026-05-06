<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    // عرض جميع البوستات
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(15);
        return view('admin.posts_all', compact('posts'));
    }

    // عرض بوستات مستخدم معين
    public function userPosts($userId)
    {
        $user = User::findOrFail($userId);
        $posts = $user->posts()->latest()->paginate(10);
        return view('admin.posts.user-posts', compact('user', 'posts'));
    }

    // عرض نموذج إضافة بوست لمستخدم
    public function createForUser($userId)
    {
        $user = User::findOrFail($userId);
        return view('admin.posts.create', compact('user'));
    }

    // إضافة بوست لمستخدم
    public function storeForUser(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:published,draft',
        ], [
            'title.required' => 'عنوان البوست مطلوب',
            'content.required' => 'محتوى البوست مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'نوع الصورة غير مدعوم',
            'image.max' => 'حجم الصورة لا يتجاوز 2 ميجابايت',
            'status.required' => 'حالة البوست مطلوبة',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $user->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.users.posts', $userId)
            ->with('success', 'تم إضافة البوست بنجاح');
    }

    // تعديل بوست (للأدمن)
    public function edit($postId)
    {
        $post = Post::with('user')->findOrFail($postId);
        return view('admin.post_edit', compact('post'));
    }

    // تحديث بوست (للأدمن)
    public function update(Request $request, $postId)
    {
        $post = Post::findOrFail($postId);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:published,draft',
        ], [
            'title.required' => 'عنوان البوست مطلوب',
            'content.required' => 'محتوى البوست مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'نوع الصورة غير مدعوم',
            'image.max' => 'حجم الصورة لا يتجاوز 2 ميجابايت',
            'status.required' => 'حالة البوست مطلوبة',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status,
        ]);

        if ($request->hasFile('image')) {
            // حذف الصورة القديمة إذا كانت موجودة
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
            $post->update(['image' => $imagePath]);
        }

        return redirect()->route('admin.posts_all')
            ->with('success', 'تم تحديث البوست بنجاح');
    }

    // حذف بوست (للأدمن)
    public function destroy($postId)
    {
        $post = Post::findOrFail($postId);
        
        // حذف الصورة إذا كانت موجودة
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();

        return redirect()->back()
            ->with('success', 'تم حذف البوست بنجاح');
    }
        public function create_add_post()
    {
        $users = User::all(); // جلب جميع المستخدمين
        return view('admin.add_post', compact('users'));
    }

    // حفظ البوست الجديد
    public function store_add_post(Request $request)
    {
        
        // التحقق من البيانات
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:published,draft',
        ], [
            'user_id.required' => 'يرجى اختيار المستخدم',
            'user_id.exists' => 'المستخدم غير موجود',
            'title.required' => 'عنوان البوست مطلوب',
            'content.required' => 'محتوى البوست مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'الصورة يجب أن تكون jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة لا يتجاوز 2 ميجابايت',
            'status.required' => 'حالة البوست مطلوبة',
        ]);

        // رفع الصورة إذا وجدت
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // إنشاء البوست الجديد
        Post::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        // إعادة توجيه مع رسالة نجاح
        return redirect()
            ->route('admin.posts_all')
            ->with('success', 'تم إضافة البوست بنجاح');
    }
}