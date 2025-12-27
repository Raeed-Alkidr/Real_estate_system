@extends('layouts.app')

@section('title', $user->name)  

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    @if($user->profile && $user->profile->avatar)  
                        <img src="{{ asset('storage/' . $user->profile->avatar) }}" 
                             alt="{{ $user->name }}" class="rounded-circle" width="150" height="150">
                    @else
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 150px; height: 150px;">
                            <span class="text-white fs-1">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                <h4>{{ $user->name }}</h4> 
                <p class="text-muted">{{ $user->email }}</p> 
                <span class="badge 
                    @if($user->role === 'admin') bg-danger
                    @elseif($user->role === 'owner') bg-primary
                    @else bg-success @endif">
                    {{ $user->role }} 
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">المعلومات الشخصية</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>الهاتف:</strong> {{ $user->phone ?? 'غير محدد' }}</p>  
                        <p><strong>تاريخ الميلاد:</strong> {{ $user->profile->date_of_birth ?? 'غير محدد' }}</p>  
                    </div>
                    <div class="col-md-6">
                        <p><strong>المدينة:</strong> {{ $user->profile->city ?? 'غير محدد' }}</p>  
                        <p><strong>الحي:</strong> {{ $user->profile->neighborhood ?? 'غير محدد' }}</p> 
                    </div>
                </div>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6>العقارات</h6>
                        <h4>{{ $user->properties->count() }}</h4>  
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6>العقود</h6>
                        <h4>{{ $user->contracts->count() }}</h4>  
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6>طلبات الصيانة</h6>
                        <h4>{{ $user->maintenanceRequests->count() }}</h4>  
                    </div>
                </div>
            </div>
            <!-- 
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6>الفواتير</h6>
                        <h4>{{ $user->invoices->count() }}</h4>
                    </div>
                </div>
            </div>
            -->
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="d-flex gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">رجوع</a>
            @if(auth()->id() === $user->id || auth()->user()->role === 'admin')  
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">تعديل</a> 
            @endif
        </div>
    </div>
</div>
@endsection