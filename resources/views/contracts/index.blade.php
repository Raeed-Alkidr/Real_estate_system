
@extends('layouts.app')

@section('title', 'العقود')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>العقود</h1>

            <div class="d-flex gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
                </a>

                @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                    <a href="{{ route('contracts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إنشاء عقد جديد
                    </a>
                @endif
            </div>
        </div>


        @if(auth()->user()->role === 'owner')
        <div class="alert alert-info mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle me-2"></i>
                <div>
                    <strong>ملاحظة:</strong> أنت تري فقط العقود المرتبطة بعقاراته الخاصة
                </div>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-body">
                @if($contracts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>العقار</th>
                                <th>المستأجر</th>
                                <th>مدة العقد</th>
                                <th>الإيجار الشهري</th>
                                <th>الحالة</th>
                                <th class="text-center" width="220">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contracts as $contract)
                            @php
                            
                                $canView = true;
                                if(auth()->user()->role === 'owner') {
                                    $canView = $contract->property && $contract->property->user_id === auth()->id();
                                }
                            @endphp
                            
                            @if($canView)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($contract->property)
                                        {{ $contract->property->title }}
                                        @if(auth()->user()->role === 'owner')
                                        <br>
                                        <small class="text-muted">ملكي</small>
                                        @endif
                                    @else
                                        <span class="text-danger">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    @if($contract->user)
                                        {{ $contract->user->name }}
                                    @else
                                        <span class="text-danger">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    @if($contract->start_date && $contract->end_date)
                                        <div class="d-flex flex-column">
                                            <span class="text-primary">
                                                {{ date('Y-m-d', strtotime($contract->start_date)) }}
                                            </span>
                                            <span class="text-muted small">إلى</span>
                                            <span class="text-danger">
                                                {{ date('Y-m-d', strtotime($contract->end_date)) }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-warning">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    @if($contract->monthly_rent)
                                        <span class="fw-bold text-success">
                                            {{ number_format($contract->monthly_rent) }} $
                                        </span>
                                    @else
                                        <span class="text-warning">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'نشط' => 'success',
                                            'منتهي' => 'secondary',
                                            'ملغي' => 'danger',
                                            'معلق' => 'warning'
                                        ];
                                        $color = $statusColors[$contract->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">
                                        {{ $contract->status ?? 'غير محدد' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                       
                                        <a href="{{ route('contracts.show', $contract) }}" 
                                           class="btn btn-sm btn-info px-3" 
                                           title="عرض التفاصيل">
                                            <i class="fas fa-eye me-1"></i> عرض
                                        </a>
                                        
                                 
                                        @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                                            <a href="{{ route('contracts.edit', $contract) }}" 
                                               class="btn btn-sm btn-warning px-3"
                                               title="تعديل العقد">
                                                <i class="fas fa-edit me-1"></i> تعديل
                                            </a>
                                        @endif
                                        
                                    
                                        @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                                            @if($contract->status === 'نشط')
                                                <a href="{{ route('invoices.create', ['contract_id' => $contract->id]) }}" 
                                                   class="btn btn-sm btn-success px-3"
                                                   title="إنشاء فاتورة">
                                                    <i class="fas fa-file-invoice-dollar me-1"></i> فاتورة
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-file-contract fa-3x text-muted"></i>
                    </div>
                    <h4 class="text-muted">لا توجد عقود</h4>
                    <p class="text-muted mb-4">
                        @if(auth()->user()->role === 'owner')
                            لم يتم إنشاء أي عقود لعقاراته الخاصة بعد
                        @else
                            لم يتم إنشاء أي عقود بعد
                        @endif
                    </p>
                    
                    @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                        <a href="{{ route('contracts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> إنشاء عقد جديد
                        </a>
                    @endif
                    
                    @if(auth()->user()->role === 'owner')
                        <a href="{{ route('properties.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-home me-1"></i> عرض عقاراته
                        </a>
                    @endif
                </div>
                @endif
            </div>
        </div>


        @if(auth()->user()->role === 'owner' && $contracts->count() > 0)
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-0">العقود النشطة</h6>
                                <h3 class="mb-0 mt-2">
                                    {{ $contracts->where('status', 'نشط')->count() }}
                                </h3>
                            </div>
                            <i class="fas fa-check-circle fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-0">إجمالي الإيراد الشهري</h6>
                                <h3 class="mb-0 mt-2">
                                    {{ number_format($contracts->where('status', 'نشط')->sum('monthly_rent')) }} $
                                </h3>
                            </div>
                            <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-0">العقود المنتهية</h6>
                                <h3 class="mb-0 mt-2">
                                    {{ $contracts->where('status', 'منتهي')->count() }}
                                </h3>
                            </div>
                            <i class="fas fa-calendar-times fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-0">إجمالي العقود</h6>
                                <h3 class="mb-0 mt-2">{{ $contracts->count() }}</h3>
                            </div>
                            <i class="fas fa-file-contract fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    border-radius: 0.25rem;
    min-width: 80px;
}

.btn-info, .btn-warning, .btn-success {
    min-width: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.d-flex.gap-2 .btn {
    white-space: nowrap;
}

.table td, .table th {
    vertical-align: middle;
}


td:last-child .d-flex {
    flex-wrap: nowrap;
}


.btn-sm i {
    font-size: 0.8rem;
}

.btn-sm span {
    margin-right: 0.25rem;
}
</style>

@endsection 