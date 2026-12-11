@extends('layouts.admin')

@section('title', 'Chỉnh sửa User')
@section('page-title', 'Chỉnh sửa User')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .page-header .user-preview {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.2rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        margin-top: 0.75rem;
        backdrop-filter: blur(10px);
    }

    .user-preview .avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: white;
        color: #667eea;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .user-preview .info {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .user-preview .name {
        font-weight: 700;
        font-size: 1rem;
    }

    .user-preview .email {
        font-size: 0.85rem;
        opacity: 0.9;
    }

    .form-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .form-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.5rem;
    }

    .form-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-card .card-body {
        padding: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label .required {
        color: #ef4444;
        font-size: 1.1rem;
    }

    .form-label .label-icon {
        color: #667eea;
        font-size: 0.85rem;
    }

    .form-control, .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .form-hint {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #64748b;
        padding: 0.75rem 1rem;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-radius: 8px;
        border-left: 3px solid #f59e0b;
    }

    .form-hint i {
        color: #f59e0b;
        margin-top: 0.15rem;
        font-size: 0.9rem;
    }

    .role-selector {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .role-option {
        position: relative;
    }

    .role-option input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .role-option label {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1.5rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: white;
    }

    .role-option input[type="radio"]:checked + label {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }

    .role-option label:hover {
        border-color: #667eea;
        transform: translateY(-2px);
    }

    .role-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
        font-size: 1.5rem;
    }

    .role-option input[type="radio"]:checked + label .role-icon.admin {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .role-option input[type="radio"]:not(:checked) + label .role-icon.admin {
        background: #fee2e2;
        color: #ef4444;
    }

    .role-option input[type="radio"]:checked + label .role-icon.customer {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }

    .role-option input[type="radio"]:not(:checked) + label .role-icon.customer {
        background: #dbeafe;
        color: #3b82f6;
    }

    .role-name {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .role-desc {
        font-size: 0.8rem;
        color: #64748b;
        text-align: center;
    }

    .info-alert {
        border: none;
        border-radius: 12px;
        padding: 1.25rem;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-left: 4px solid #3b82f6;
        margin-bottom: 1.5rem;
    }

    .info-alert .alert-content {
        display: flex;
        align-items: start;
        gap: 1rem;
    }

    .info-alert .alert-icon {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #3b82f6;
        flex-shrink: 0;
    }

    .info-alert .alert-text {
        flex-grow: 1;
    }

    .info-alert .alert-text strong {
        color: #1e40af;
        display: block;
        margin-bottom: 0.25rem;
    }

    .info-alert .alert-text p {
        color: #1e40af;
        margin: 0;
        font-size: 0.9rem;
    }

    .btn-update {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-cancel {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
        color: #475569;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .form-card .card-body {
            padding: 1.5rem;
        }

        .role-selector {
            grid-template-columns: 1fr;
        }

        .btn-update, .btn-cancel {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h2><i class="fas fa-user-edit me-2"></i>Chỉnh sửa User</h2>
    <div class="user-preview">
        <div class="avatar">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div class="info">
            <div class="name">{{ $user->name }}</div>
            <div class="email">{{ $user->email }}</div>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-user-edit"></i>
                    Thông tin User
                </h5>
            </div>
            <div class="card-body">
                <!-- Info Alert -->
                <div class="info-alert">
                    <div class="alert-content">
                        <div class="alert-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="alert-text">
                            <strong>Thông tin cập nhật</strong>
                            <p>Chỉ điền mật khẩu mới nếu bạn muốn thay đổi. Để trống nếu giữ nguyên mật khẩu hiện tại.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="label-icon fas fa-user"></i>
                            Họ và tên
                            <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $user->name) }}" 
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="label-icon fas fa-envelope"></i>
                            Email
                            <span class="required">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', $user->email) }}" 
                               required>
                        @error('email')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="label-icon fas fa-phone"></i>
                            Điện thoại
                            <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               value="{{ old('phone', $user->phone) }}" 
                               required>
                        @error('phone')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="label-icon fas fa-lock"></i>
                            Mật khẩu mới
                        </label>
                        <input type="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Để trống nếu không muốn thay đổi">
                        @error('password')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-hint">
                            <i class="fas fa-key"></i>
                            <span>Chỉ nhập mật khẩu mới nếu bạn muốn thay đổi. Để trống để giữ nguyên mật khẩu hiện tại.</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="label-icon fas fa-user-shield"></i>
                            Vai trò (Role)
                            <span class="required">*</span>
                        </label>
                        <div class="role-selector">
                            <div class="role-option">
                                <input type="radio" name="role" value="customer" id="role_customer" {{ old('role', $user->role) == 'customer' ? 'checked' : '' }}>
                                <label for="role_customer">
                                    <div class="role-icon customer">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="role-name">Customer</div>
                                    <div class="role-desc">Người dùng thông thường</div>
                                </label>
                            </div>
                            <div class="role-option">
                                <input type="radio" name="role" value="admin" id="role_admin" {{ old('role', $user->role) == 'admin' ? 'checked' : '' }}>
                                <label for="role_admin">
                                    <div class="role-icon admin">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <div class="role-name">Admin</div>
                                    <div class="role-desc">Quản trị viên hệ thống</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-save me-2"></i>Cập nhật
                        </button>
                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-cancel">
                            <i class="fas fa-times me-2"></i>Hủy bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection