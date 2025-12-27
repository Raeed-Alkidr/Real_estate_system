@extends('layouts.app')

@section('title', 'تسجيل دفعة جديدة')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">تسجيل دفعة جديدة</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('payments.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="invoice_id" class="form-label">اختر الفاتورة *</label>
                        <select class="form-select @error('invoice_id') is-invalid @enderror" 
                                id="invoice_id" name="invoice_id" required>
                            <option value="">اختر الفاتورة</option>
                            @foreach($invoices as $invoice)
                            <option value="{{ $invoice->id }}" 
                                {{ old('invoice_id') == $invoice->id ? 'selected' : '' }}
                                data-amount="{{ $invoice->amount }}"
                                data-due="{{ $invoice->due_date }}">
                                {{ $invoice->invoice_number }} - {{ $invoice->user->name }} - {{ number_format($invoice->amount, 2) }} $
                            </option>
                            @endforeach
                        </select>
                        @error('invoice_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">طريقة الدفع *</label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">اختر طريقة الدفع</option>
                                    <option value="بطاقة" {{ old('payment_method') == 'بطاقة' ? 'selected' : '' }}>بطاقة ائتمان</option>
                                    <option value="تحويل بنكي" {{ old('payment_method') == 'تحويل بنكي' ? 'selected' : '' }}>تحويل بنكي</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transaction_id" class="form-label">رقم العملية *</label>
                                <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" 
                                       id="transaction_id" name="transaction_id" value="{{ old('transaction_id') }}" 
                                       placeholder="أدخل رقم العملية" required>
                                @error('transaction_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">تسجيل الدفعة</button>
                        <a href="{{ route('payments.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('invoice_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const amount = selectedOption.getAttribute('data-amount');
    const dueDate = selectedOption.getAttribute('data-due');
    
    if (amount) {
        document.getElementById('amount').value = amount;
    }
});
</script>
@endsection