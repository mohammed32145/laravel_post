@extends('users.layouts.app')

@section('title', 'تعديل البوست')

@section('content')
<div class="container-fluid px-4">
    <div class="mb-4">
        <h2 class="mb-0">
            <i class="fas fa-edit text-warning me-2"></i>
            تعديل البوست
        </h2>
        <p class="text-muted">قم بتعديل بيانات بوستك</p>
    </div>

    <!-- عرض أخطاء التحقق -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>حدثت بعض الأخطاء:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="fas fa-edit text-warning me-2"></i>
                تعديل البوست: {{ $post->title }}
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('update_post_user', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- عنوان البوست -->
                <div class="mb-3">
                    <label for="title" class="form-label">
                        <i class="fas fa-heading text-primary me-1"></i>
                        عنوان البوست <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           class="form-control form-control-lg @error('title') is-invalid @enderror" 
                           value="{{ old('title', $post->title) }}" 
                           placeholder="أدخل عنوان البوست"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- محتوى البوست -->
                <div class="mb-3">
                    <label for="content" class="form-label">
                        <i class="fas fa-paragraph text-primary me-1"></i>
                        محتوى البوست <span class="text-danger">*</span>
                    </label>
                    <textarea name="content" 
                              id="content" 
                              class="form-control @error('content') is-invalid @enderror" 
                              rows="10"
                              placeholder="أدخل محتوى البوست..."
                              required>{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <!-- حالة البوست -->
                    <div class="col-md-6">
                        <label for="status" class="form-label">
                            <i class="fas fa-info-circle text-primary me-1"></i>
                            الحالة <span class="text-danger">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                required>
                            <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>
                                <i class="fas fa-check-circle text-success"></i> منشور
                            </option>
                            <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>
                                <i class="fas fa-pencil-alt text-warning"></i> مسودة
                            </option>
                        </select>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            البوست المنشور يظهر للجميع، المسودة تظهر لك فقط
                        </small>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- صورة البوست -->
                    <div class="col-md-6">
                        <label for="image" class="form-label">
                            <i class="fas fa-image text-primary me-1"></i>
                            صورة البوست
                        </label>
                        <input type="file" 
                               name="image" 
                               id="image" 
                               class="form-control form-control-lg @error('image') is-invalid @enderror"
                               accept="image/*">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            اتركه فارغاً إذا كنت لا تريد تغيير الصورة
                        </small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- عرض الصورة الحالية إذا وجدت -->
                @if($post->image)
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-image text-primary me-1"></i>
                        الصورة الحالية
                    </label>
                    <div class="border rounded p-3 bg-light">
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             alt="{{ $post->title }}" 
                             class="img-fluid rounded"
                             style="max-width: 200px; max-height: 150px;">
                        <br>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            يمكنك رفع صورة جديدة لاستبدالها
                        </small>
                    </div>
                </div>
                @endif

                <!-- معلومات إضافية -->
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>معلومات البوست:</strong>
                    <ul class="mb-0 mt-2">
                        <li>تاريخ الإنشاء: {{ $post->created_at->format('Y-m-d h:i A') }}</li>
                        <li>آخر تحديث: {{ $post->updated_at->format('Y-m-d h:i A') }}</li>
                        <li>المعرف: #{{ $post->id }}</li>
                    </ul>
                </div>

                <!-- أزرار الإجراءات -->
                <div class="mt-4 d-flex gap-3">
                    <button type="submit" class="btn btn-warning btn-lg px-5">
                        <i class="fas fa-save me-2"></i>
                        تحديث البوست
                    </button>
                    <a href="{{ route('my_posts') }}" class="btn btn-secondary btn-lg px-4">
                        <i class="fas fa-times me-2"></i>
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Simple textarea character count
    const contentTextarea = document.getElementById('content');
    if (contentTextarea) {
        const charCount = document.createElement('small');
        charCount.className = 'text-muted mt-1 d-block';
        charCount.innerHTML = '<i class="fas fa-keyboard me-1"></i> عدد الأحرف: ' + contentTextarea.value.length;
        contentTextarea.parentNode.appendChild(charCount);
        
        contentTextarea.addEventListener('input', function() {
            const count = this.value.length;
            charCount.innerHTML = '<i class="fas fa-keyboard me-1"></i> عدد الأحرف: ' + count;
        });
    }
</script>
@endpush