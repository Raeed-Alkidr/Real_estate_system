
@extends('layouts.app')

@section('title', 'المستخدمين')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
            </a>
            <h1>المستخدمين</h1>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('users.create') }}" class="btn btn-primary">إضافة مستخدم جديد</a>
            @endif
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الهاتف</th>
                                <th>الدور</th>
                                <th>تاريخ التسجيل</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? 'غير محدد' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($user->isSuperAdmin()) 
                                            bg-danger  <!-- اللون الأحمر للمدير العام -->
                                        @elseif($user->role === 'admin') 
                                            {{ $user->is_trusted ? 'bg-warning' : 'bg-info' }}
                                        @elseif($user->role === 'owner') bg-primary
                                        @else bg-success @endif">
                                        
                                        @if($user->isSuperAdmin())
                                            مدير عام 
                                        @elseif($user->role === 'admin')
                                            {{ $user->is_trusted ? 'مدير موثوق' : 'مدير عادي' }}
                                        @else
                                            {{ $user->role === 'owner' ? 'مالك' : 'مستأجر' }}
                                        @endif
                                    </span>
                                    

                                    @if($user->created_by_admin_id && !$user->isSuperAdmin())
                                        <small class="d-block text-muted mt-1">
                                            أنشأه: {{ $user->creator->name ?? 'غير معروف' }}
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info">عرض</a>
                                    

                                    @if(auth()->user()->role === 'admin')
                                        @if(auth()->user()->canEditUser($user))
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">تعديل</a>
                                        @endif
                                    @endif
                                    
                                    @if(auth()->user()->role === 'admin')
                                        @if(auth()->user()->canDeleteUser($user))
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('هل أنت متأكد من حذف {{ $user->name }}؟')">
                                                    حذف
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection