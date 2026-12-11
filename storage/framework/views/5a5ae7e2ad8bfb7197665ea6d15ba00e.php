

<?php $__env->startSection('title', 'Thanh toán thành công'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body p-5">
                    <i class="fas fa-check-circle text-success mb-4" style="font-size: 80px;"></i>
                    <h2 class="text-success mb-3">Thanh toán thành công!</h2>
                    <p class="lead">Đặt phòng của bạn đã được xác nhận.</p>
                    
                    <div class="alert alert-info text-start mt-4">
                        <h5>Thông tin đặt phòng:</h5>
                        <p><strong>Mã đặt phòng:</strong> <?php echo e($booking->booking_code); ?></p>
                        <p><strong>Homestay:</strong> <?php echo e($booking->room->homestay->name); ?></p>
                        <p><strong>Check-in:</strong> <?php echo e($booking->check_in->format('d/m/Y')); ?></p>
                        <p><strong>Check-out:</strong> <?php echo e($booking->check_out->format('d/m/Y')); ?></p>
                    </div>

                    <div class="alert alert-success text-start">
                        <p><strong>Số tiền đã thanh toán:</strong> <?php echo e(number_format($payment->amount, 0, ',', '.')); ?>đ</p>
                        <p><strong>Mã giao dịch:</strong> <?php echo e($payment->transaction_id); ?></p>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="<?php echo e(route('bookings.show', $booking->id)); ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-eye"></i> Xem chi tiết đặt phòng
                        </a>
                        <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-home"></i> Về trang chủ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/payments/success.blade.php ENDPATH**/ ?>