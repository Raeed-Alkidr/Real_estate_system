@extends('layouts.app')

@section('title', 'المدفوعات')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
      
                <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
                </a>
                <h1>المدفوعات</h1>
                <a href="{{ route('payments.create') }}" class="btn btn-primary">تسجيل دفعة جديدة</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم العملية</th>
                                    <th>الفاتورة</th>
                                    <th>المبلغ</th>
                                    <th>طريقة الدفع</th>
                                    <th>تاريخ الدفع</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $payment->transaction_id }}</td>
                                        <td>{{ $payment->invoice->invoice_number }}</td>
                                        <td class="text-nowrap">
                                            @php
                                                $amount = $payment->amount ?? ($payment->invoice->amount ?? 0);
                                            @endphp
                                            <span class="{{ $amount > 0 ? 'text-success fw-bold' : 'text-danger' }}">
                                                {{ number_format($amount, 2) }} $
                                            </span>
                                        </td>
                                        <td>{{ $payment->payment_method }}</td>
                                        <td class="text-nowrap">
                                            @if($payment->payment_time)
                                                {{ \Carbon\Carbon::parse($payment->payment_time)->format('Y-m-d H:i') }}
                                            @elseif($payment->created_at)
                                                <span class="text-muted" title="مأخوذ من تاريخ الإنشاء">
                                                    {{ $payment->created_at->format('Y-m-d H:i') }}
                                                </span>
                                            @else
                                                <span class="text-muted">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge 
                                                        @if($payment->status === 'ناجح') bg-success
                                                        @else bg-danger @endif">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info">عرض</a>
                                            @if(auth()->user()->role === 'admin')
                                                <form action="{{ route('payments.destroy', $payment) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($payments->count() === 0)
                <div class="text-center py-5">
                    <h4 class="text-muted">لا توجد مدفوعات</h4>
                    <p class="text-muted">لم يتم تسجيل أي مدفوعات بعد</p>
                    <a href="{{ route('payments.create') }}" class="btn btn-primary">تسجيل دفعة جديدة</a>
                </div>
            @endif
        </div>
    </div>
@endsection