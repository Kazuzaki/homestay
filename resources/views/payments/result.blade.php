
<!-- resources/views/payments/result.blade.php -->
@extends('layouts.app')

@section('title', $success ? 'Thanh toán thành công' : 'Thanh toán thất bại')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card text-center">
            @if($success)
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>
                    <h2 class="text-success mb-3">Thanh toán thành công!</h2>
                    <p class="lead">{{ $message }}</p>
                    
                    @if(isset($booking))
                        <div class="alert alert-info text-start">
                            <h5>Thông tin đặt phòng:</h5>
                            <p class="mb-1">
                                <strong>Mã đặt phòng:</strong> {{ $booking->booking_code }}
                            </p>
                            <p class="mb-1">
                                <strong>Homestay:</strong> {{ $booking->room->homestay->name }}
                            </p>
                            <p class="mb-1">
                                <strong>Check-in:</strong> {{ $booking->check_in->format('d/m/Y') }}
                            </p>
                            <p class="mb-0">
                                <strong>Check-out:</strong> {{ $booking->check_out->format('d/m/Y') }}
                            </p>
                        </div>

                        @if(isset($payment))
                            <div class="alert alert-success text-start">
                                <p class="mb-1">
                                    <strong>Số tiền đã thanh toán:</strong> 
                                    {{ number_format($payment->amount, 0, ',', '.') }} VNĐ
                                </p>
                                <p class="mb-0">
                                    <strong>Mã giao dịch:</strong> {{ $payment->transaction_id }}
                                </p>
                            </div>
                        @endif
                    @endif

                    <div class="d-grid gap-2 mt-4">
                        @if(isset($booking))
                            <a href="{{ route('bookings.show', $booking->id) }}" 
                               class="btn btn-primary btn-lg">
                                <i class="fas fa-eye"></i> Xem chi tiết đặt phòng
                            </a>
                            <a href="{{ route('bookings.qr', $booking->id) }}" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-qrcode"></i> Xem QR Code
                            </a>
                        @endif
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home"></i> Về trang chủ
                        </a>
                    </div>
                </div>
            @else
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 80px;"></i>
                    </div>
                    <h2 class="text-danger mb-3">Thanh toán thất bại!</h2>
                    <p class="lead">{{ $message }}</p>
                    
                    @if(isset($error_code))
                        <div class="alert alert-danger">
                            <strong>Mã lỗi:</strong> {{ $error_code }}
                        </div>
                    @endif

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-redo"></i> Thử lại
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home"></i> Về trang chủ
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection