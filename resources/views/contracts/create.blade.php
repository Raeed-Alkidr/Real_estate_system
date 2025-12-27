
@extends('layouts.app')

@section('title', 'إنشاء عقد جديد')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">إنشاء عقد جديد</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('contracts.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="property_id" class="form-label">اختر العقار *</label>
                                    <select class="form-select @error('property_id') is-invalid @enderror" 
                                            id="property_id" name="property_id" required>
                                        <option value="">اختر العقار</option>
                                        @foreach($properties as $property)
                                        <option value="{{ $property->id }}" 
                                            {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                            {{ $property->title }} - {{ $property->type }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('property_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="user_id" class="form-label">اختر المستأجر *</label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" 
                                            id="user_id" name="user_id" required>
                                        <option value="">اختر المستأجر</option>
                                        @foreach($tenants as $tenant)
                                        <option value="{{ $tenant->id }}" 
                                            {{ old('user_id') == $tenant->id ? 'selected' : '' }}>
                                            {{ $tenant->name }} - {{ $tenant->email }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">تاريخ البدء *</label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">تاريخ الانتهاء *</label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="monthly_rent" class="form-label">الإيجار الشهري ($) *</label>
                                    <input type="number" step="0.01" class="form-control @error('monthly_rent') is-invalid @enderror" 
                                           id="monthly_rent" name="monthly_rent" value="{{ old('monthly_rent') }}" required>
                                    @error('monthly_rent')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="security_deposit" class="form-label">الضمان ($)</label>
                                    <input type="number" step="0.01" class="form-control @error('security_deposit') is-invalid @enderror" 
                                           id="security_deposit" name="security_deposit" value="{{ old('security_deposit', 0) }}">
                                    @error('security_deposit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="rental_details" class="form-label">تفاصيل الإيجار *</label>
                            <textarea class="form-control @error('rental_details') is-invalid @enderror" 
                                      id="rental_details" name="rental_details" rows="3" required>{{ old('rental_details') }}</textarea>
                            @error('rental_details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="financial_terms" class="form-label">الشروط المالية *</label>
                            <textarea class="form-control @error('financial_terms') is-invalid @enderror" 
                                      id="financial_terms" name="financial_terms" rows="3" required>{{ old('financial_terms') }}</textarea>
                            @error('financial_terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">إنشاء العقد</button>
                            <a href="{{ route('contracts.index') }}" class="btn btn-secondary">إلغاء</a>

                            <a href="{{ route('contracts.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع للقائمة
                            </a>

                           
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection