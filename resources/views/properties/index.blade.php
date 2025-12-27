@extends('layouts.app')

@section('title', 'العقارات')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
           <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
            </a>
        <h1>العقارات</h1>
            
            @if(auth()->user()->role === 'owner' || auth()->user()->role === 'admin')
            <a href="{{ route('properties.create') }}" class="btn btn-primary">إضافة عقار جديد</a>
            @endif
        </div>

        <div class="row">
            @foreach($properties as $property)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($property->images->count() > 0)
                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" 
                    class="card-img-top image-hover-effect" 
                    alt="{{ $property->title }}" 
                    style="height: 200px; object-fit: cover;">
                    @else
                    <div class="bg-light d-flex align-items-center justify-content-center" 
                         style="height: 200px;">
                        <span class="text-muted">لا توجد صورة</span>
                    </div>
                    @endif
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $property->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($property->description, 100) }}</p>
                        
                        <div class="mb-2">
                            <span class="badge 
                                @if($property->status === 'متاح') bg-success
                                @elseif($property->status === 'مؤجر') bg-primary
                                @else bg-warning @endif">
                                {{ $property->status }}
                            </span>
                            <span class="badge bg-info">{{ $property->type }}</span>
                        </div>
                        
                        <p class="card-text">
                            <strong>السعر:</strong> {{ number_format($property->price) }} $
                        </p>
                        <p class="card-text">
                            <strong>الموقع:</strong> {{ $property->location }}
                        </p>
                        <p class="card-text">
                            <strong>المالك:</strong> {{ $property->user->name }}
                        </p>
                    </div>
                    
                    <div class="card-footer">
                        <div class="d-flex gap-2">
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-info">عرض</a>
                            @if(auth()->id() === $property->user_id || auth()->user()->role === 'admin')
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-warning">تعديل</a>
                            <form action="{{ route('properties.destroy', $property) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('هل أنت متأكد من حذف العقار؟')">حذف</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($properties->count() === 0)
        <div class="text-center py-5">
            <h4 class="text-muted">لا توجد عقارات</h4>
            <p class="text-muted">كن أول من يضيف عقاراً إلى النظام</p>
            <a href="{{ route('properties.create') }}" class="btn btn-primary">إضافة عقار جديد</a>
        </div>
        @endif
    </div>
</div>
@endsection