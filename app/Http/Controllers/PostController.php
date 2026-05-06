<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // عرض لوحة التحكم
    public function dashboard()
    {
        $posts = Auth::user()->posts()->latest()->take(5)->get();
        return view('users.dashboard', compact('posts'));
    }

    // عرض بوستات المستخدم الحالي
    public function myPosts()
    {
        $posts = Auth::user()->posts()->latest()->paginate(10);
        return view('users.my_posts', compact('posts'));
    }

    // عرض نموذج إضافة بوست
    public function create()
    {
        return view('users.create_post_user');
    }

    // إضافة بوست جديد
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:published,draft',
        ], [
            'title.required' => 'عنوان البوست مطلوب',
            'content.required' => 'محتوى البوست مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'الصورة يجب أن تكون jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة لا يتجاوز 2 ميجابايت',
            'status.required' => 'حالة البوست مطلوبة',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Auth::user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('my_posts')
            ->with('success', 'تم إضافة البوست بنجاح');
    }

    // عرض نموذج تعديل بوست
    public function edit($id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);
        return view('users.edit_post', compact('post'));
    }

    // تحديث بوست
    public function update(Request $request, $id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:published,draft',
        ], [
            'title.required' => 'عنوان البوست مطلوب',
            'content.required' => 'محتوى البوست مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'الصورة يجب أن تكون jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة لا يتجاوز 2 ميجابايت',
            'status.required' => 'حالة البوست مطلوبة',
        ]);

        $data = [
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()
            ->route('my_posts')
            ->with('success', 'تم تحديث البوست بنجاح');
    }

    // حذف بوست
    public function destroy($id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()
            ->route('my_posts')
            ->with('success', 'تم حذف البوست بنجاح');
    }
}