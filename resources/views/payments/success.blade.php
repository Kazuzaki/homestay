@extends('layouts.app')

@section('title', 'Thanh toán thành công')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 text-center">
                <div class="card-body p-5">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" 
                             style="width: 120px; height: 120px;">
                            <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                        </div>
                    </div>
                    
                    <!-- Success Message -->
                    <h2 class="text-success mb-3">Thanh toán thành công!</h2>
                    <p class="text-muted mb-4">Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi</p>
                    
                    <!-- Booking Info -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Mã booking:</span>
                                <strong class="text-primary">{{ $booking->booking_code }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Homestay:</span>
                                <strong>{{ $booking->room->homestay->name }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Check-in:</span>
                                <strong>{{ $booking->check_in->format('d/m/Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Check-out:</span>
                                <strong>{{ $booking->check_out->format('d/m/Y') }}</strong>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email Notice -->
                    <div class="alert alert-info">
                        <i class="fas fa-envelope"></i>
                        Email xác nhận đã được gửi đến: <strong>{{ $booking->user->email }}</strong>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-eye"></i> Xem chi tiết booking
                        </a>
                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> Danh sách booking của tôi
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home"></i> Về trang chủ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 