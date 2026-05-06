@extends('users.layouts.app')

@section('title', 'بوستاتي')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-newspaper text-primary me-2"></i>
            بوستاتي
        </h2>
        <a href="{{ route('create_post_user') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            بوست جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#ID</th>
                            <th width="20%">العنوان</th>
                            <th width="40%">المحتوى</th>
                            <th width="10%">الحالة</th>
                            <th width="15%">تاريخ النشر</th>
                            <th width="10%">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td><strong>{{ $post->title }}</strong></td>
                            <td>
                                <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ Str::limit($post->content, 80) }}
                                </div>
                            </td>
                            <td>
                                @if($post->status == 'published')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> منشور
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-pencil-alt me-1"></i> مسودة
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $post->created_at->format('Y-m-d') }}</small>
                                <br>
                                <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('edit_post_user', $post->id) }}" 
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $post->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal حذف -->
                                <div class="modal fade" id="deleteModal{{ $post->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">تأكيد الحذف</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <i class="fas fa-trash-alt fa-3x text-danger mb-3 d-block"></i>
                                                <p>هل أنت متأكد من حذف البوست <strong>"{{ $post->title }}"</strong>؟</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('destroy_post_user', $post->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">حذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-newspaper fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-0">لا توجد بوستات حالياً</p>
                                <a href="{{ route('create_post_user') }}" class="btn btn-primary btn-sm mt-3">
                                    <i class="fas fa-plus me-1"></i> أضف أول بوست
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($posts->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection