@extends('users.layouts.app')

@section('title', 'إضافة بوست جديد')

@section('content')
<div class="container-fluid px-4">
    <div class="mb-4">
        <h2 class="mb-0">
            <i class="fas fa-plus-circle text-primary me-2"></i>
            إضافة بوست جديد
        </h2>
        <p class="text-muted">أضف بوست جديد إلى حسابك</p>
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
                <i class="fas fa-edit text-primary me-2"></i>
                بيانات البوست الجديد
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('store_post_user') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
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
                           value="{{ old('title') }}" 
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
                              required>{{ old('content') }}</textarea>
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
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                                <i class="fas fa-check-circle text-success"></i> منشور
                            </option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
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
                            الصورة غير مطلوبة، يمكنك تركها فارغة
                        </small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- معلومات إضافية -->
                <div class="alert alert-info mt-3">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>نصائح:</strong>
                    <ul class="mb-0 mt-2">
                        <li>اجعل عنوان البوست واضحاً وجذاباً</li>
                        <li>استخدم الفقرات لتقسيم المحتوى</li>
                        <li>يمكنك إضافة صورة لتوضيح المحتوى</li>
                        <li>المنشور ينشر فوراً، يمكنك حفظه كمسودة للمراجعة</li>
                    </ul>
                </div>

                <!-- أزرار الإجراءات -->
                <div class="mt-4 d-flex gap-3">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i>
                        نشر البوست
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
    // Simple textarea character count (optional)
    const contentTextarea = document.getElementById('content');
    if (contentTextarea) {
        const charCount = document.createElement('small');
        charCount.className = 'text-muted mt-1 d-block';
        charCount.innerHTML = '<i class="fas fa-keyboard me-1"></i> عدد الأحرف: 0';
        contentTextarea.parentNode.appendChild(charCount);
        
        contentTextarea.addEventListener('input', function() {
            const count = this.value.length;
            charCount.innerHTML = '<i class="fas fa-keyboard me-1"></i> عدد الأحرف: ' + count;
        });
    }
</script>
@endpush