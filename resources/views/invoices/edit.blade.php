@extends('layouts.app')

@section('title', 'تعديل الفاتورة')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">تعديل الفاتورة #{{ $invoice->invoice_number }}</h4>
                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> رجوع
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="contract_id" class="form-label">العقد *</label>
                        <select class="form-select @error('contract_id') is-invalid @enderror" 
                                id="contract_id" name="contract_id" required>
                            <option value="">اختر العقد</option>
                            @foreach($contracts as $contract)
                            <option value="{{ $contract->id }}" 
                                {{ old('contract_id', $invoice->contract_id) == $contract->id ? 'selected' : '' }}
                                data-rent="{{ $contract->monthly_rent }}">
                                {{ $contract->property->title }} - {{ $contract->user->name }}
                                ({{ number_format($contract->monthly_rent ?? 0, 2) }} $)
                            </option>
                            @endforeach
                        </select>
                        @error('contract_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">المبلغ ($) *</label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" 
                                       value="{{ old('amount', $invoice->amount) }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="due_date" class="form-label">تاريخ الاستحقاق *</label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                       id="due_date" name="due_date" 
                                       value="{{ old('due_date', \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d')) }}" required>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">الحالة *</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="غير_مدفوعة" {{ old('status', $invoice->status) == 'غير_مدفوعة' ? 'selected' : '' }}>
                                غير مدفوعة
                            </option>
                            <option value="مدفوعة" {{ old('status', $invoice->status) == 'مدفوعة' ? 'selected' : '' }}>
                                مدفوعة
                            </option>
                            <option value="ملغية" {{ old('status', $invoice->status) == 'ملغية' ? 'selected' : '' }}>
                                ملغية
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $invoice->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> تحديث الفاتورة
                        </button>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> إلغاء
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <button type="button" class="btn btn-danger ms-auto" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash"></i> حذف الفاتورة
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@if(auth()->user()->role === 'admin')
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">حذف الفاتورة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p>هل أنت متأكد من حذف الفاتورة رقم <strong>{{ $invoice->invoice_number }}</strong>؟</p>
                    <p class="text-danger"><strong>تحذير:</strong> هذا الإجراء لا يمكن التراجع عنه!</p>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contractSelect = document.getElementById('contract_id');
    const amountInput = document.getElementById('amount');
    
    if (contractSelect && amountInput) {
        contractSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const rentAmount = selectedOption.getAttribute('data-rent');
            
            if (rentAmount && rentAmount !== '0') {
                amountInput.value = rentAmount;
            }
        });
    }
    
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const dueDate = document.getElementById('due_date').value;
        const today = new Date().toISOString().split('T')[0];
        
        if (dueDate < today) {
            if (!confirm('تاريخ الاستحقاق قديم. هل تريد المتابعة؟')) {
                e.preventDefault();
            }
        }
    });
});
</script>
@endpush

@endsection