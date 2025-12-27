@extends('layouts.app')

@section('title', 'طلب تأجير عقار')

@section('content')
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>طلب تأجير: {{ $property->title }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('rental-requests.store', $property) }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">رسالة إلى الإدارة</label>
                        <textarea class="form-control" name="message" rows="5" required
                            placeholder="أدخل رسالة توضح سبب رغبتك في تأجير هذا العقار..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        سيتم مراجعة طلبك من قبل الإدارة، وسيتم إعلامك بالقرار
                    </div>

                    <button type="submit" class="btn btn-primary">إرسال الطلب</button>
                    <a href="{{ route('properties.show', $property) }}" class="btn btn-secondary">إلغاء</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection