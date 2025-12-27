
@extends('layouts.app')

@section('title', 'الفواتير')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
               <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
            </a>
            <h1>الفواتير</h1>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                <a href="{{ route('invoices.create') }}" class="btn btn-primary">إنشاء فاتورة جديدة</a>
                @endif
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم الفاتورة</th>
                                    <th>العقد</th>
                                    <th>المستأجر</th>
                                    <th>المبلغ</th>
                                    <th>تاريخ الاستحقاق</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $invoice)
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>
                                      <td>{{ $invoice->invoice_number }}</td>
                                      <td>{{ $invoice->contract->property->title }}</td>
                                      <td>{{ $invoice->user->name }}</td>
                                      <td>{{ number_format($invoice->amount, 2) }} $</td>
                                  <td>
                                      @if($invoice->due_date instanceof \Carbon\Carbon)
                                          {{ $invoice->due_date->format('Y-m-d') }}
                                      @else
                                          {{ $invoice->due_date }}
                                      @endif
                                  </td>
                                      <td>
                                          <span class="badge 
                                              @if($invoice->status === 'مدفوعة') bg-success
                                              @elseif($invoice->status === 'غير_مدفوعة') bg-danger
                                              @else bg-warning @endif">
                                              {{ $invoice->status }}
                                          </span>
                                      </td>
                                      <td>
                                          <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-info">عرض</a>
                                          @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                                          <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-warning">تعديل</a>
                                          @endif
                                      </td>
                                  </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($invoices->count() === 0)
            <div class="text-center py-5">
                <h4 class="text-muted">لا توجد فواتير</h4>
                <p class="text-muted">لم يتم إنشاء أي فواتير بعد</p>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                <a href="{{ route('invoices.create') }}" class="btn btn-primary">إنشاء فاتورة جديدة</a>
                @endif
            </div>
            @endif
        </div>
    </div>
@endsection