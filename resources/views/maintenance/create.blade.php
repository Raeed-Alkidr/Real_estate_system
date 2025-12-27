
@extends('layouts.app')

@section('title', 'تقديم طلب صيانة')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">تقديم طلب صيانة</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('maintenance.store') }}">
                    @csrf
                    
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

                    <div class="mb-3">
                        <label for="problem" class="form-label">المشكلة *</label>
                        <input type="text" class="form-control @error('problem') is-invalid @enderror" 
                               id="problem" name="problem" value="{{ old('problem') }}" 
                               placeholder="وصف مختصر للمشكلة" required>
                        @error('problem')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="maintenance_location" class="form-label">مكان الصيانة *</label>
                        <input type="text" class="form-control @error('maintenance_location') is-invalid @enderror" 
                               id="maintenance_location" name="maintenance_location" 
                               value="{{ old('maintenance_location') }}" 
                               placeholder="مثال: الحمام الرئيسي - المطبخ" required>
                        @error('maintenance_location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="priority" class="form-label">الأولوية *</label>
                                <select class="form-select @error('priority') is-invalid @enderror" 
                                        id="priority" name="priority" required>
                                    <option value="">اختر الأولوية</option>
                                    <option value="عادي" {{ old('priority') == 'عادي' ? 'selected' : '' }}>عادي</option>
                                    <option value="عاجل" {{ old('priority') == 'عاجل' ? 'selected' : '' }}>عاجل</option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">وصف مفصل للمشكلة *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" 
                                  placeholder="صف المشكلة بالتفصيل..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">تقديم الطلب</button>
                        <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection