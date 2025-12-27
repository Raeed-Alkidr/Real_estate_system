@extends('layouts.app')

@section('title', 'طلبات التأجير المعلقة')

@section('content')
<div class="row">
    <div class="col-12">
         <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
            </a>
        <h1>طلبات التأجير المعلقة</h1>
        
        @forelse($rentalRequests as $request)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5>عقار: {{ $request->property->title }}</h5>
                        <p><strong>المستأجر:</strong> {{ $request->tenant->name }}</p>
                        <p><strong>الرسالة:</strong> {{ $request->message }}</p>
                        <p class="text-muted">
                            <small>تاريخ الطلب: {{ $request->created_at->format('Y-m-d H:i') }}</small>
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <form action="{{ route('rental-requests.approve', $request) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check"></i> قبول وإنشاء عقد
                            </button>
                        </form>
                        
                        <form action="{{ route('rental-requests.reject', $request) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('هل أنت متأكد من رفض الطلب؟')">
                                <i class="fas fa-times"></i> رفض
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            لا توجد طلبات تأجير معلقة حالياً
        </div>
        @endforelse
    </div>
</div>
@endsection