@extends('layouts.app')

@section('title', $property->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        @if($property->images->count() > 0)
        <div id="propertyCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($property->images as $index => $image)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ Storage::url($image->image_path) }}" 
                         class="d-block w-100 rounded" 
                         alt="{{ $property->title }}" 
                         style="height: 400px; object-fit: cover;">
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        @else
        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-4" 
             style="height: 300px;">
            <span class="text-muted">لا توجد صور للعقار</span>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">تفاصيل العقار</h4>
            </div>
            <div class="card-body">
                <h5 class="card-title">{{ $property->title }}</h5>
                <p class="card-text">{{ $property->description }}</p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>نوع العقار:</strong> {{ $property->type }}</p>
                        <p><strong>الحالة:</strong> 
                            <span class="badge 
                                @if($property->status === 'متاح') bg-success
                                @elseif($property->status === 'مؤجر') bg-primary
                                @else bg-warning @endif">
                                {{ $property->status }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>السعر:</strong> {{ number_format($property->price) }} $</p>
                        <p><strong>الموقع:</strong> {{ $property->location }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">معلومات المالك</h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>الاسم:</strong> {{ $property->user->name }}</p>
                <p class="mb-2"><strong>البريد الإلكتروني:</strong> {{ $property->user->email }}</p>
                <p class="mb-0"><strong>الهاتف:</strong> {{ $property->user->phone ?? 'غير متوفر' }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if(auth()->id() === $property->user_id || auth()->user()->role === 'admin')
                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning">تعديل العقار</a>
                    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('هل أنت متأكد من حذف العقار؟')">حذف العقار</button>
                    </form>
                    @endif
                    

                    @if($property->status === 'متاح' && auth()->user()->role === 'tenant')
                    <a href="{{ route('rental-requests.create', $property) }}" 
                       class="btn btn-success">طلب تأجير</a>
                    @endif
                    
                    <a href="{{ route('properties.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection