<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المستخدم - نظام العقارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🏠 نظام العقارات</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-white text-center">
                        <h4 class="mb-0">تعديل المستخدم: {{ $user->name }}</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('users.update', $user) }}" id="editForm">
                            @csrf
                            @method('PUT')
                            
                            @if(!auth()->user()->canEditUser($user))
                                <div class="alert alert-warning mb-3">
                                    <i class="fas fa-ban"></i> 
                                    لا يمكنك تعديل أي بيانات لمدير آخر. المدراء متساوون.
                                </div>
                            @endif
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">الاسم *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', $user->name) }}" required
                                       @if(!auth()->user()->canEditUser($user)) disabled @endif>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                                <small class="text-muted">لا يمكن تغيير البريد الإلكتروني</small>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">رقم الهاتف *</label>
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone', $user->phone) }}" required
                                       @if(!auth()->user()->canEditUser($user)) disabled @endif>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">الدور *</label>
                                <select class="form-select" id="role" name="role" required 
                                        @if($user->role === 'admin' && !auth()->user()->canEditAdminRole($user)) disabled @endif>

                                    @if($user->role === 'admin' && !auth()->user()->canEditAdminRole($user))
                                   
                                        <option value="admin" selected>مدير</option>
                                        <input type="hidden" name="role" value="admin">
                                    @else
                                     
                                        <option value="owner" {{ old('role', $user->role) == 'owner' ? 'selected' : '' }}>مالك</option>
                                        <option value="tenant" {{ old('role', $user->role) == 'tenant' ? 'selected' : '' }}>مستأجر</option>
                                        @if(auth()->user()->canManageAdmins())
                                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير</option>
                                        @endif
                                    @endif
                                </select>
                                
                                @if($user->role === 'admin' && !auth()->user()->canEditAdminRole($user))
                                    <small class="text-danger d-block">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        لا يمكن تغيير دور مدير آخر
                                    </small>
                                @endif
                            </div>

                            @if($user->role === 'admin' && auth()->user()->canManageAdmins())
                                <div class="mb-3">
                                    <label class="form-label">نوع المدير</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="is_trusted" name="is_trusted" value="1"
                                               {{ old('is_trusted', $user->is_trusted) ? 'checked' : '' }}
                                               {{ !auth()->user()->canEditAdminRole($user) ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="is_trusted">
                                            مدير موثوق
                                            <small class="text-muted d-block">
                                                ✓ يمكنه إضافة مدراء جدد<br>
                                                ✓ يمكنه حذف المستخدمين الذين أنشأهم
                                            </small>
                                        </label>
                                    </div>
                                    
                                    @if(!auth()->user()->canEditAdminRole($user))
                                        <small class="text-danger d-block">
                                            <i class="fas fa-exclamation-triangle"></i> 
                                            لا يمكن تغيير نوع مدير آخر
                                        </small>
                                    @endif
                                </div>
                            @endif

                            <div class="d-flex gap-2">
                                @if(!auth()->user()->canEditUser($user))

                                    <button type="button" class="btn btn-secondary" disabled>
                                        <i class="fas fa-ban"></i> غير مسموح بالتعديل
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save"></i> حفظ التغييرات
                                    </button>
                                @endif
                                <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> إلغاء
                                </a>
                            </div>
                        </form>


                        @if(auth()->user()->role === 'admin')
                            <div class="mt-4 pt-3 border-top">
                                @if(auth()->id() == $user->id)
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-exclamation-triangle"></i> تحذير</h6>
                                        <p class="mb-2">لا يمكنك حذف حسابك الخاص.</p>
                                    </div>
                                @elseif(!auth()->user()->canDeleteUser($user))
                      
                                    <div class="alert alert-danger">
                                        <h6><i class="fas fa-ban"></i> غير مسموح</h6>
                                        <p class="mb-2">لا يمكنك حذف هذا المستخدم.</p>
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        <h6><i class="fas fa-exclamation-triangle"></i> منطقة خطرة</h6>
                                        <p class="mb-2">حذف المستخدم نهائي ولا يمكن التراجع عنه</p>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" id="deleteForm">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                                <i class="fas fa-trash"></i> حذف المستخدم نهائياً
                                            </button>
                                        </form>
                                    </div>
                                @endif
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
    <script>
        function confirmDelete() {
            if (confirm('هل أنت متأكد من حذف {{ $user->name }}؟ هذا الإجراء لا يمكن التراجع عنه.')) {
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>