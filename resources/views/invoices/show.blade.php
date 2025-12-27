
@extends('layouts.app')

@section('title', 'تفاصيل الفاتورة')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">تفاصيل الفاتورة</h4>
                    <div>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
               
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>معلومات الفاتورة</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">رقم الفاتورة:</th>
                                <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            </tr>
                            <tr>
                                <th>التاريخ:</th>
                                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                            </tr>
                            <tr>
                                <th>تاريخ الاستحقاق:</th>
                                <td>
                                    {{ \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') }}
                                    @if($invoice->due_date < now() && $invoice->status !== 'مسدد')
                                        <span class="badge bg-danger">متأخر</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>الحالة:</th>
                                <td>
                                    <span class="badge 
                                        @if($invoice->status === 'مسدد') bg-success
                                        @elseif($invoice->status === 'متأخر') bg-danger
                                        @else bg-warning @endif">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h5>المعلومات المالية</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">المبلغ:</th>
                                <td class="fs-4 text-success">
                                    <strong>{{ number_format($invoice->amount, 2) }} $</strong>
                                </td>
                            </tr>
                            @if($invoice->paid_at)
                            <tr>
                                <th>تاريخ السداد:</th>
                                <td>{{ $invoice->paid_at->format('Y-m-d H:i') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>الوصف:</th>
                                <td>{{ $invoice->description ?? 'لا يوجد وصف' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <h5>معلومات العقد</h5>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>العقار:</strong> {{ $invoice->contract->property->title }}</p>
                                        <p><strong>المالك:</strong> {{ $invoice->contract->property->user->name ?? 'غير محدد' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>المستأجر:</strong> {{ $invoice->user->name }}</p>
                                        <p><strong>مدة العقد:</strong> 
                                            {{ \Carbon\Carbon::parse($invoice->contract->start_date)->format('Y-m-d') }} 
                                            إلى 
                                            {{ \Carbon\Carbon::parse($invoice->contract->end_date)->format('Y-m-d') }}
                                        </p>
                                        <p><strong>الإيجار الشهري:</strong> 
                                            {{ number_format($invoice->contract->monthly_rent ?? 0, 2) }} $
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($invoice->payments && $invoice->payments->count() > 0)
                <div class="row">
                    <div class="col-12">
                        <h5>سجل المدفوعات</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>رقم المعاملة</th>
                                        <th>المبلغ</th>
                                        <th>طريقة الدفع</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice->payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $payment->transaction_id ?? 'N/A' }}</td>
                                        <td>{{ number_format($payment->amount, 2) }} $</td>
                                        <td>{{ $payment->payment_method }}</td>
                                        <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $payment->status === 'مكتمل' ? 'success' : 'warning' }}">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> لا توجد مدفوعات مسجلة لهذه الفاتورة.
                </div>
                @endif


                <div class="d-flex gap-2 mt-4">
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                        @if($invoice->status !== 'مدفوعة')
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#markPaidModal">
                                <i class="fas fa-check"></i> تسديد الفاتورة
                            </button>
                        @endif

                        <button onclick="window.print()" class="btn btn-info">
                            <i class="fas fa-print"></i> طباعة الفاتورة
                        </button>
                    @endif
                    

                    @if(auth()->user()->id === $invoice->user_id && $invoice->status !== 'مسدد')
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">
                            <i class="fas fa-credit-card"></i> دفع الفاتورة
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


@if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
<div class="modal fade" id="markPaidModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تسديد الفاتورة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="مسدد">
                <div class="modal-body">
                    <p>هل أنت متأكد من تسديد الفاتورة رقم <strong>{{ $invoice->invoice_number }}</strong>؟</p>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">طريقة الدفع</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="نقدي">نقدي</option>
                            <option value="تحويل بنكي">تحويل بنكي</option>
                            <option value="شيك">شيك</option>
                            <option value="بطاقة ائتمان">بطاقة ائتمان</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="paid_at" class="form-label">تاريخ السداد</label>
                        <input type="date" class="form-control" id="paid_at" name="paid_at" 
                               value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">تأكيد التسديد</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->id === $invoice->user_id)
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">دفع الفاتورة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="amount" class="form-label">المبلغ</label>
                        <input type="number" step="0.01" class="form-control" 
                               id="amount" name="amount" value="{{ $invoice->amount }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">طريقة الدفع</label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="">اختر طريقة الدفع</option>
                            <option value="بطاقة ائتمان">بطاقة ائتمان</option>
                            <option value="تحويل بنكي">تحويل بنكي</option>
                            <option value="محفظة إلكترونية">محفظة إلكترونية</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="transaction_id" class="form-label">رقم المعاملة (اختياري)</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تأكيد الدفع</button>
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
    
    .fs-4 {
        font-size: 1.5rem !important;
    }
    
    @media print {
        .no-print, .modal, .btn {
            display: none !important;
        }
    }
</style>
@endpush