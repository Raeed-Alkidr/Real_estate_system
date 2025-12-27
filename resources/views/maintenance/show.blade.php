@extends('layouts.app')

@section('title', 'تفاصيل طلب الصيانة')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">تفاصيل طلب الصيانة #{{ $maintenanceRequest->id }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>معلومات الطلب</h5>
                            <p><strong>رقم الطلب:</strong> #{{ $maintenanceRequest->id }}</p>
                            <p><strong>الحالة:</strong> 
                                <span class="badge 
                                    @if($maintenanceRequest->status === 'معلق') bg-secondary
                                    @elseif($maintenanceRequest->status === 'قيد المعالجة') bg-warning
                                    @else bg-success @endif">
                                    {{ $maintenanceRequest->status }}
                                </span>
                            </p>
                            <p><strong>الأولوية:</strong> 
                                <span class="badge 
                                    @if($maintenanceRequest->priority === 'عاجل') bg-danger
                                    @else bg-info @endif">
                                    {{ $maintenanceRequest->priority }}
                                </span>
                            </p>
                            <p><strong>المشكلة:</strong> {{ $maintenanceRequest->problem }}</p>
                            <p><strong>مكان الصيانة:</strong> {{ $maintenanceRequest->maintenance_location }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>معلومات المقدم</h5>
                            <p><strong>الاسم:</strong> {{ $maintenanceRequest->user->name ?? 'غير محدد' }}</p>
                            <p><strong>البريد:</strong> {{ $maintenanceRequest->user->email ?? 'غير محدد' }}</p>
                            <p><strong>الهاتف:</strong> {{ $maintenanceRequest->user->phone ?? 'غير محدد' }}</p>
                            <p><strong>الدور:</strong> {{ $maintenanceRequest->user->role ?? 'غير محدد' }}</p>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">معلومات العقار</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>العقار:</strong> {{ $maintenanceRequest->property->title ?? 'غير محدد' }}</p>
                            <p><strong>النوع:</strong> {{ $maintenanceRequest->property->type ?? 'غير محدد' }}</p>
                            <p><strong>الموقع:</strong> {{ $maintenanceRequest->property->location ?? 'غير محدد' }}</p>
                            <p><strong>حالة العقار:</strong> {{ $maintenanceRequest->property->status ?? 'غير محدد' }}</p>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">وصف مفصل للمشكلة</h6>
                        </div>
                        <div class="card-body">
                            <p class="border p-3 rounded bg-light">{{ $maintenanceRequest->description ?? 'لا يوجد وصف' }}</p>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع للقائمة
                        </a>

                        @if(auth()->user()->role === 'admin' || auth()->id() === $maintenanceRequest->user_id)
                        <a href="{{ route('maintenance.edit', $maintenanceRequest) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> تعديل الطلب
                        </a>
                        @endif

                        @if(auth()->user()->role === 'admin' || auth()->id() === $maintenanceRequest->user_id)
                        <form action="{{ route('maintenance.destroy', $maintenanceRequest) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('⚠️ هل أنت متأكد من حذف طلب الصيانة؟')">
                                <i class="fas fa-trash"></i> حذف الطلب
                            </button>
                        </form>
                        @endif

                        @if(auth()->user()->role === 'admin' && $maintenanceRequest->status !== 'مكتمل')
                                            <form action="{{ route('maintenance.update', $maintenanceRequest) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="مكتمل">
                            <input type="hidden" name="problem" value="{{ $maintenanceRequest->problem }}">
                            <input type="hidden" name="maintenance_location" value="{{ $maintenanceRequest->maintenance_location }}">
                            <input type="hidden" name="priority" value="{{ $maintenanceRequest->priority }}">
                            <input type="hidden" name="description" value="{{ $maintenanceRequest->description }}">
                            <input type="hidden" name="property_id" value="{{ $maintenanceRequest->property_id }}">

                            <button type="submit" class="btn btn-success" onclick="return confirm('هل تريد وضع الطلب كمكتمل؟')">
                                <i class="fas fa-check"></i> إكمال المهمة
                            </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div class="card-footer text-muted">
                    <small>
                        <strong>تاريخ الإنشاء:</strong> {{ $maintenanceRequest->created_at ? $maintenanceRequest->created_at->format('Y-m-d H:i') : 'غير محدد' }}
                        | <strong>آخر تحديث:</strong> {{ $maintenanceRequest->updated_at ? $maintenanceRequest->updated_at->format('Y-m-d H:i') : 'غير محدد' }}
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection