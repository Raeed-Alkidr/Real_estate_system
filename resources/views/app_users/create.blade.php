@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('إضافة مستخدم جديد') }}</div>

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('users.store') }}">
                            @csrf

                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('الاسم') }} *</label>
                                <div class="col-md-6">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="phone" class="col-md-4 col-form-label text-md-end">{{ __('الهاتف') }} *</label>
                                <div class="col-md-6">
                                    <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           name="phone" value="{{ old('phone') }}" required autocomplete="tel">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('البريد الإلكتروني') }} *</label>
                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email') }}" required autocomplete="email">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="role" class="col-md-4 col-form-label text-md-end">{{ __('الدور') }} *</label>
                                <div class="col-md-6">
                                    <select id="role" class="form-select @error('role') is-invalid @enderror" name="role" required
                                            onchange="toggleTrustedField()">
                                        <option value="" disabled selected>{{ __('اختر الدور') }}</option>
                                        <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>{{ __('مالك') }}</option>
                                        <option value="tenant" {{ old('role') == 'tenant' ? 'selected' : '' }}>{{ __('مستأجر') }}</option>
                                        @if(auth()->user()->canManageAdmins())
                                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>{{ __('مدير') }}</option>
                                        @endif
                                    </select>
                                    @error('role')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            @if(auth()->user()->isSuperAdmin())
                            <div class="row mb-3" id="trustedField" style="display: none;">
                                <label class="col-md-4 col-form-label text-md-end">{{ __('نوع المدير') }}</label>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="is_trusted" name="is_trusted" value="1"
                                               {{ old('is_trusted') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_trusted">
                                            {{ __('مدير موثوق') }}
                                            <small class="text-muted d-block">
                                                {{ __('يمكنه إضافة مدراء جدد') }}<br>
                                                {{ __('يمكنه حذف المستخدمين الذين أنشأهم') }}
                                            </small>
                                        </label>
                                    </div>
                                    @error('is_trusted')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            @endif

                            <div class="row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('كلمة المرور') }} *</label>
                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password" required autocomplete="new-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('تأكيد كلمة المرور') }} *</label>
                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-control" 
                                           name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('حفظ المستخدم') }}
                                    </button>
                                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                        {{ __('إلغاء') }}
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleTrustedField() {
            const roleSelect = document.getElementById('role');
            const trustedField = document.getElementById('trustedField');
            
            if (roleSelect && trustedField) {
                if (roleSelect.value === 'admin') {
                    trustedField.style.display = 'flex';
                } else {
                    trustedField.style.display = 'none';
                }
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            toggleTrustedField();
        });
    </script>
@endsection