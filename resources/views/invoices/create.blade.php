@extends('layouts.app')

@section('title', 'إنشاء فاتورة')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">إنشاء فاتورة جديدة</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="contract_id" class="form-label">اختر العقد *</label>
                        <select class="form-select @error('contract_id') is-invalid @enderror" 
                                id="contract_id" name="contract_id" required>
                            <option value="">اختر العقد</option>
                            @foreach($contracts as $contract)
                            <option value="{{ $contract->id }}" 
                                {{ old('contract_id') == $contract->id ? 'selected' : '' }}
                                data-rent="{{ $contract->monthly_rent }}"
                                data-tenant="{{ $contract->user_id }}">
                                عقد #{{ $contract->id }} - {{ $contract->property->title }} - {{ $contract->user->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('contract_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" id="user_id" name="user_id" value="{{ old('user_id') }}">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">المبلغ ($) *</label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" required readonly>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="due_date" class="form-label">تاريخ الاستحقاق *</label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                       id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">إنشاء الفاتورة</button>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contractSelect = document.getElementById('contract_id');
    const amountInput = document.getElementById('amount');
    const userIdInput = document.getElementById('user_id');
    
    if (contractSelect && amountInput && userIdInput) {
        contractSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const rentAmount = selectedOption.getAttribute('data-rent');
            const tenantId = selectedOption.getAttribute('data-tenant');
            
            if (rentAmount) {
                amountInput.value = rentAmount;
            }
            
            if (tenantId) {
                userIdInput.value = tenantId;
            }
        });
        
        if (contractSelect.value) {
            contractSelect.dispatchEvent(new Event('change'));
        }
    }
});
</script>
@endsection