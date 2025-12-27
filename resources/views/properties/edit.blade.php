<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل العقار - نظام العقارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🏠 نظام العقارات</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-white text-center">
                        <h4 class="mb-0">تعديل العقار: {{ $property->title }}</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('properties.update', $property) }}" id="editForm">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">عنوان العقار *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="{{ old('title', $property->title) }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="type" class="form-label">نوع العقار *</label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="شقة" {{ $property->type == 'شقة' ? 'selected' : '' }}>شقة</option>
                                            <option value="فيلا" {{ $property->type == 'فيلا' ? 'selected' : '' }}>فيلا</option>
                                            <option value="مكتب" {{ $property->type == 'مكتب' ? 'selected' : '' }}>مكتب</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">السعر ($) *</label>
                                        <input type="number" step="0.01" class="form-control" id="price" name="price" 
                                               value="{{ old('price', $property->price) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">الموقع *</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="{{ old('location', $property->location) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">حالة العقار *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="متاح" {{ $property->status == 'متاح' ? 'selected' : '' }}>متاح</option>
                                    <option value="مؤجر" {{ $property->status == 'مؤجر' ? 'selected' : '' }}>مؤجر</option>
                                    <option value="صيانة" {{ $property->status == 'صيانة' ? 'selected' : '' }}>صيانة</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">الوصف</label>
                                <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $property->description) }}</textarea>
                            </div>

                            <div class="alert alert-info">
                                <small>العقار مملوك لـ: <strong>{{ $property->user->name }}</strong></small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-warning">حفظ التغييرات</button>
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-secondary">إلغاء</a>
                            </div>
                        </form>

                        @if(auth()->id() === $property->user_id || auth()->user()->role === 'admin')
                        <div class="mt-4 pt-3 border-top">
                            <div class="alert alert-danger">
                                <h6> منطقة خطرة</h6>
                                <p class="mb-2">حذف العقار نهائي ولا يمكن التراجع عنه</p>
                                <form action="{{ route('properties.destroy', $property) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                         حذف العقار نهائياً
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger mt-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>