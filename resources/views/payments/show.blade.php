@extends('layouts.app')

@section('title', 'تفاصيل الدفع')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">تفاصيل الدفع</h4>
                    <div>
                        <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <button type="button" class="btn btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>معلومات الدفع</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">رقم المعاملة:</th>
                                <td><strong>{{ $payment->transaction_id }}</strong></td>
                            </tr>
                            <tr>
                                <th>طريقة الدفع:</th>
                                <td>{{ $payment->payment_method }}</td>
                            </tr>
                            <tr>
                                <th>الحالة:</th>
                                <td>
                                    <span class="badge bg-{{ $payment->status === 'ناجح' ? 'success' : 'danger' }}">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>تاريخ الدفع:</th>
                                <td>
                                    @if($payment->payment_time)
                                        {{ \Carbon\Carbon::parse($payment->payment_time)->format('Y-m-d H:i') }}
                                    @elseif($payment->created_at)
                                        {{ $payment->created_at->format('Y-m-d H:i') }}
                                    @else
                                        <span class="text-muted">غير محدد</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>المبلغ:</th>
                                <td class="fs-5 text-success">
                                    <strong>
                                        @if($payment->amount)
                                            {{ number_format($payment->amount, 2) }} $
                                        @elseif($payment->invoice && $payment->invoice->amount)
                                            {{ number_format($payment->invoice->amount, 2) }} $
                                        @else
                                            0.00 $
                                        @endif
                                    </strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h5>معلومات المستخدم</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">اسم المستخدم:</th>
                                <td>{{ $payment->user->name ?? 'غير محدد' }}</td>
                            </tr>
                            <tr>
                                <th>البريد الإلكتروني:</th>
                                <td>{{ $payment->user->email ?? 'غير محدد' }}</td>
                            </tr>
                            <tr>
                                <th>رقم الهاتف:</th>
                                <td>{{ $payment->user->phone ?? 'غير محدد' }}</td>
                            </tr>
                            <tr>
                                <th>الدور:</th>
                                <td>
                                    @php
                                        $roleNames = [
                                            'admin' => 'مدير',
                                            'owner' => 'مالك',
                                            'tenant' => 'مستأجر'
                                        ];
                                    @endphp
                                    {{ $roleNames[$payment->user->role] ?? $payment->user->role }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <h5>معلومات الفاتورة</h5>
                        <div class="card">
                            <div class="card-body">
                                @if($payment->invoice)
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>رقم الفاتورة:</strong> 
                                            <a href="{{ route('invoices.show', $payment->invoice) }}">
                                                {{ $payment->invoice->invoice_number }}
                                            </a>
                                        </p>
                                        <p><strong>الحالة:</strong> 
                                            <span class="badge bg-{{ $payment->invoice->status === 'مسدد' ? 'success' : 'warning' }}">
                                                {{ $payment->invoice->status }}
                                            </span>
                                        </p>
                                        <p><strong>تاريخ الاستحقاق:</strong> 
                                            {{ \Carbon\Carbon::parse($payment->invoice->due_date)->format('Y-m-d') }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        @if($payment->invoice->contract)
                                        <p><strong>العقار:</strong> 
                                            {{ $payment->invoice->contract->property->title ?? 'غير محدد' }}
                                        </p>
                                        <p><strong>المستأجر:</strong> 
                                            {{ $payment->invoice->user->name ?? 'غير محدد' }}
                                        </p>
                                        <p><strong>مدة العقد:</strong> 
                                            @if($payment->invoice->contract->start_date && $payment->invoice->contract->end_date)
                                                {{ \Carbon\Carbon::parse($payment->invoice->contract->start_date)->format('Y-m-d') }} 
                                                إلى 
                                                {{ \Carbon\Carbon::parse($payment->invoice->contract->end_date)->format('Y-m-d') }}
                                            @else
                                                غير محدد
                                            @endif
                                        </p>
                                        @endif
                                    </div>
                                </div>
                                @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> لا توجد معلومات فاتورة مرتبطة بهذا الدفع.
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h5>معلومات إضافية</h5>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>تاريخ الإنشاء:</strong> 
                                            {{ $payment->created_at->format('Y-m-d H:i:s') }}
                                        </p>
                                        <p><strong>آخر تحديث:</strong> 
                                            {{ $payment->updated_at->format('Y-m-d H:i:s') }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        @if($payment->notes)
                                        <p><strong>ملاحظات:</strong></p>
                                        <div class="alert alert-info">
                                            {{ $payment->notes }}
                                        </div>
                                        @else
                                        <p class="text-muted"><i class="fas fa-info-circle"></i> لا توجد ملاحظات</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button onclick="window.print()" class="btn btn-info">
                        <i class="fas fa-print"></i> طباعة
                    </button>
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">حذف سجل الدفع</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('payments.destroy', $payment) }}">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p>هل أنت متأكد من حذف سجل الدفع رقم <strong>{{ $payment->transaction_id }}</strong>؟</p>
                    <p class="text-danger">
                        <strong>تحذير:</strong> 
                        @if($payment->invoice)
                        سيتم تغيير حالة الفاتورة {{ $payment->invoice->invoice_number }} من "مسدد" إلى حالتها السابقة.
                        @endif
                        هذا الإجراء لا يمكن التراجع عنه!
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection

@push('styles')
<style>
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    table th {
        background-color: #f8f9fa;
    }
    
    .fs-5 {
        font-size: 1.25rem !important;
    }
    
    @media print {
        .no-print, .modal, .btn {
            display: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteForm = document.querySelector('#deleteModal form');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            if (!confirm('هل أنت متأكد تماماً من حذف هذا الدفع؟')) {
                e.preventDefault();
            }
        });
    }
});
</script>
@endpush