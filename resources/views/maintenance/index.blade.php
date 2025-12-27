
@extends('layouts.app')

@section('title', 'طلبات الصيانة')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
           <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
        </a>
        <h1>طلبات الصيانة</h1>
            <a href="{{ route('maintenance.create') }}" class="btn btn-primary">تقديم طلب صيانة</a>
        </div>

        <div class="row">
            @foreach($maintenanceRequests as $request)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">{{ $request->problem }}</h5>
                            <span class="badge 
                                @if($request->priority === 'عاجل') bg-danger
                                @elseif($request->priority === 'عالي') bg-warning
                                @else bg-info @endif">
                                {{ $request->priority }}
                            </span>
                        </div>
                        
                        <p class="card-text">{{ Str::limit($request->description, 150) }}</p>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <strong>العقار:</strong> {{ $request->property->title }}<br>
                                <strong>المكان:</strong> {{ $request->maintenance_location }}
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge 
                                @if($request->status === 'معلق') bg-secondary
                                @elseif($request->status === 'قيد المعالجة') bg-warning
                                @else bg-success @endif">
                                {{ $request->status }}
                            </span>
                            
                            <div class="btn-group">
                                <a href="{{ route('maintenance.show', $request) }}" class="btn btn-sm btn-info">عرض</a>
                                @if(auth()->id() === $request->user_id || auth()->user()->role === 'admin')
                                <a href="{{ route('maintenance.edit', $request) }}" class="btn btn-sm btn-warning">تعديل</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($maintenanceRequests->count() === 0)
        <div class="text-center py-5">
            <h4 class="text-muted">لا توجد طلبات صيانة</h4>
            <p class="text-muted">لم يتم تقديم أي طلبات صيانة بعد</p>
            <a href="{{ route('maintenance.create') }}" class="btn btn-primary">تقديم طلب صيانة</a>
        </div>
        @endif
    </div>
</div>
@endsection