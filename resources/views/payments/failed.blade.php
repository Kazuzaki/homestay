@extends('layouts.app')

@section('title', 'Thanh toán thất bại')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 text-center">
                <div class="card-body p-5">
                    <!-- Error Icon -->
                    <div class="mb-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center" 
                             style="width: 120px; height: 120px;">
                            <i class="fas fa-times-circle text-danger" style="font-size: 5rem;"></i>
                        </div>
                    </div>
                    
                    <!-- Error Message -->
                    <h2 class="text-danger mb-3">Thanh toán thất bại!</h2>
                    
                    @if(isset($error))
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Lý do:</strong> {{ $error }}
                    </div>
                    @endif
                    
                    <p class="text-muted mb-4">Giao dịch không thành công. Vui lòng thử lại hoặc liên hệ hỗ trợ.</p>
                    
                    <!-- Booking Info -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Mã booking:</span>
                                <strong>{{ $booking->booking_code }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Trạng thái:</span>
                                <span class="badge bg-warning">Chưa thanh toán</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Support Info -->
                    <div class="alert alert-info">
                        <i class="fas fa-headset"></i>
                        <strong>Cần hỗ trợ?</strong><br>
                        Hotline: <a href="tel:0123456789">0123 456 789</a><br>
                        Email: <a href="mailto:support@ngockhanh.vn">support@ngockhanh.vn</a>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('payments.create', $booking->id) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-redo"></i> Thử lại thanh toán
                        </a>
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Xem chi tiết booking
                        </a>
                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list"></i> Danh sách booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection