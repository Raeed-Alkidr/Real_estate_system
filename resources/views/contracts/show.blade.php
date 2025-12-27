@extends('layouts.app')

@section('title', 'تفاصيل العقد')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">تفاصيل العقد #{{ $contract->id }}</h4>
                    
                    @if(auth()->user()->role === 'owner')
                    <span class="badge bg-warning">
                        <i class="fas fa-crown me-1"></i> مالك العقار
                    </span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>معلومات العقد</h5>
                        <p><strong>رقم العقد:</strong> #{{ $contract->id }}</p>
                        <p><strong>الحالة:</strong> 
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
                                {{ $contract->status }}
                            </span>
                        </p>
                        <p><strong>تاريخ البدء:</strong> {{ $contract->start_date ? date('Y-m-d', strtotime($contract->start_date)) : 'غير محدد' }}</p>
                        <p><strong>تاريخ الانتهاء:</strong> {{ $contract->end_date ? date('Y-m-d', strtotime($contract->end_date)) : 'غير محدد' }}</p>
                        <p><strong>الإيجار الشهري:</strong> {{ $contract->monthly_rent ? number_format($contract->monthly_rent) . ' $' : 'غير محدد' }}</p>
                        @if($contract->security_deposit)
                        <p><strong>الوديعة:</strong> {{ number_format($contract->security_deposit) . ' $' }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h5>المستأجر</h5>
                        <p><strong>الاسم:</strong> {{ $contract->user->name ?? 'غير محدد' }}</p>
                        <p><strong>البريد:</strong> {{ $contract->user->email ?? 'غير محدد' }}</p>
                        <p><strong>الهاتف:</strong> {{ $contract->user->phone ?? 'غير محدد' }}</p>
                        <p><strong>الدور:</strong> {{ $contract->user->role ?? 'غير محدد' }}</p>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">معلومات العقار</h6>
                        @if($contract->property)
                            <span class="badge bg-info">
                                <i class="fas fa-home me-1"></i> {{ $contract->property->type ?? 'عقار' }}
                            </span>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($contract->property)
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>العقار:</strong> {{ $contract->property->title }}</p>
                                    <p><strong>النوع:</strong> {{ $contract->property->type }}</p>
                                    <p><strong>الموقع:</strong> {{ $contract->property->location }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>السعر:</strong> {{ $contract->property->price ? number_format($contract->property->price) . ' $' : 'غير محدد' }}</p>
                                    <p><strong>حالة العقار:</strong> 
                                        <span class="badge 
                                            @if($contract->property->status === 'متاح') bg-success
                                            @elseif($contract->property->status === 'مؤجر') bg-primary
                                            @else bg-warning @endif">
                                            {{ $contract->property->status }}
                                        </span>
                                    </p>
                                    @if(auth()->user()->role === 'owner')
                                    <p><strong>المالك:</strong> 
                                        <span class="badge bg-warning">
                                            <i class="fas fa-user me-1"></i> أنت
                                        </span>
                                    </p>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                لم يتم العثور على معلومات العقار
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">تفاصيل الإيجار</h6>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 rounded bg-light">
                            @if($contract->rental_details)
                                {!! nl2br(e($contract->rental_details)) !!}
                            @else
                                <p class="text-muted mb-0">لا توجد تفاصيل للإيجار</p>
                            @endif
                        </div>
                    </div>
                </div>


                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">الشروط المالية</h6>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 rounded bg-light">
                            @if($contract->financial_terms)
                                {!! nl2br(e($contract->financial_terms)) !!}
                            @else
                                <p class="text-muted mb-0">لا توجد شروط مالية</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-file-invoice-dollar me-1"></i>
                            فواتير هذا العقد ({{ $contract->invoices->count() }})
                        </h6>
                        
                        @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                            <i class="fas fa-plus me-1"></i> إنشاء فاتورة
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($contract->invoices && $contract->invoices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>رقم الفاتورة</th>
                                        <th>المبلغ</th>
                                        <th>تاريخ الاستحقاق</th>
                                        <th>الحالة</th>
                                        <th class="text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contract->invoices as $invoice)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $invoice->invoice_number ?? 'غير محدد' }}</strong>
                                            @if($invoice->description)
                                                <br>
                                                <small class="text-muted">{{ Str::limit($invoice->description, 30) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">
                                                {{ $invoice->amount ? number_format($invoice->amount, 2) . ' $' : 'غير محدد' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($invoice->due_date)
                                                {{ date('Y-m-d', strtotime($invoice->due_date)) }}
                                                @if($invoice->due_date < now() && $invoice->status !== 'مدفوعة')
                                                    <span class="badge bg-danger">متأخر</span>
                                                @endif
                                            @else
                                                غير محدد
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $invoiceStatusColors = [
                                                    'مدفوعة' => 'success',
                                                    'غير_مدفوعة' => 'warning',
                                                    'ملغية' => 'danger',
                                                    'متأخرة' => 'danger'
                                                ];
                                                $invoiceColor = $invoiceStatusColors[$invoice->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $invoiceColor }}">
                                                {{ $invoice->status ?? 'غير محدد' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('invoices.show', $invoice) }}" 
                                               class="btn btn-sm btn-info px-3"
                                               title="عرض الفاتورة">
                                                <i class="fas fa-eye me-1"></i> عرض
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">لا توجد فواتير لهذا العقد</p>
                        </div>
                        @endif
                    </div>
                </div>

                @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                <div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">إنشاء فاتورة جديدة</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('invoices.store') }}">
                                @csrf
                                <input type="hidden" name="contract_id" value="{{ $contract->id }}">
                                <input type="hidden" name="user_id" value="{{ $contract->user_id }}">
                                <input type="hidden" name="status" value="غير_مدفوعة">
                                
                                <div class="modal-body">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        يتم إنشاء رقم فاتورة تلقائياً
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">العقد</label>
                                        <input type="text" class="form-control" value="عقد #{{ $contract->id }}" readonly>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">المستأجر</label>
                                        <input type="text" class="form-control" value="{{ $contract->user->name }}" readonly>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">المبلغ ($) *</label>
                                        <input type="number" step="0.01" class="form-control" 
                                               id="amount" name="amount" 
                                               value="{{ $contract->monthly_rent }}" 
                                               min="0" required>
                                        <div class="form-text">
                                            الإيجار الشهري الحالي: {{ number_format($contract->monthly_rent) }} $
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="due_date" class="form-label">تاريخ الاستحقاق *</label>
                                        <input type="date" class="form-control" 
                                               id="due_date" name="due_date" 
                                               value="{{ now()->addMonth()->format('Y-m-d') }}" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="description" class="form-label">الوصف (اختياري)</label>
                                        <textarea class="form-control" id="description" name="description" rows="2"
                                                  placeholder="فاتورة إيجار شهر {{ now()->translatedFormat('F Y') }}">{{ old('description') }}</textarea>
                                    </div>
                                </div>
                                
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-1"></i> إنشاء الفاتورة
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif


                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('contracts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-1"></i> رجوع للقائمة
                    </a>
                    

                    @if(in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin']))
                    <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> تعديل العقد
                    </a>
                    @endif
                    

                    @if(auth()->user()->role === 'admin')
                    <form action="{{ route('contracts.destroy', $contract) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm(' هل أنت متأكد من حذف العقد؟ سيتم تغيير حالة العقار إلى متاح.')">
                            <i class="fas fa-trash me-1"></i> حذف العقد
                        </button>
                    </form>
                    @endif
                </div>


                @if(auth()->user()->role === 'owner')
                <div class="mt-4 pt-3 border-top">
                    <h6 class="mb-3"><i class="fas fa-link me-2"></i>وصلات سريعة</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('properties.show', $contract->property_id) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-home me-1"></i> عرض العقار
                        </a>
                        <a href="{{ route('maintenance.index', ['property_id' => $contract->property_id]) }}" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-tools me-1"></i> طلبات صيانة العقار
                        </a>
                        <a href="{{ route('invoices.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-file-invoice-dollar me-1"></i> جميع الفواتير
                        </a>
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-money-bill-wave me-1"></i> المدفوعات
                        </a>
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer text-muted">
                <div class="d-flex justify-content-between align-items-center">
                    <small>
                        <strong>تاريخ الإنشاء:</strong> {{ $contract->created_at ? $contract->created_at->format('Y-m-d H:i') : 'غير محدد' }}
                        | <strong>آخر تحديث:</strong> {{ $contract->updated_at ? $contract->updated_at->format('Y-m-d H:i') : 'غير محدد' }}
                    </small>
                    
                    @if(auth()->user()->role === 'owner')
                    <small class="text-warning">
                        <i class="fas fa-shield-alt me-1"></i> عرض للقراءة فقط
                    </small>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    border-radius: 0.25rem;
}

.btn-info {
    min-width: 70px;
}

.table td, .table th {
    vertical-align: middle;
}
</style>

@endsection