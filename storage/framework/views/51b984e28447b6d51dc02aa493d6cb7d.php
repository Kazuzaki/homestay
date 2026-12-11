<!-- resources/views/payments/create.blade.php -->


<?php $__env->startSection('title', 'Thanh toán - ' . $booking->booking_code); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-credit-card"></i> Thanh Toán Đặt Phòng
                </h4>
            </div>
            <div class="card-body">
                <!-- Booking Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Thông tin đặt phòng</h5>
                        <p class="mb-1">
                            <strong>Mã đặt phòng:</strong> 
                            <span class="badge bg-info"><?php echo e($booking->booking_code); ?></span>
                        </p>
                        <p class="mb-1">
                            <strong>Homestay:</strong> <?php echo e($booking->room->homestay->name); ?>

                        </p>
                        <p class="mb-1">
                            <strong>Phòng:</strong> <?php echo e($booking->room->roomType->name); ?>  
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Thời gian</h5>
                        <p class="mb-1">
                            <strong>Check-in:</strong> <?php echo e($booking->check_in->format('d/m/Y')); ?>

                        </p>
                        <p class="mb-1">
                            <strong>Check-out:</strong> <?php echo e($booking->check_out->format('d/m/Y')); ?>

                        </p>
                        <p class="mb-1">
                            <strong>Số đêm:</strong> <?php echo e($booking->getTotalNights()); ?> đêm
                        </p>
                    </div>
                </div>

                <hr>

                <!-- Payment Details -->
                <div class="mb-4">
                    <h5>Chi tiết thanh toán</h5>
                    <table class="table">
                        <tr>
                            <td><strong>Tổng tiền:</strong></td>
                            <td class="text-end">
                                <strong class="text-primary">
                                    <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?> VNĐ
                                </strong>
                            </td>
                        </tr>
                        <?php if($booking->payment_status === 'pending'): ?>
                            <?php if($booking->payment_type === '50_percent'): ?>
                                <tr>
                                    <td>Đặt cọc 50%:</td>
                                    <td class="text-end">
                                        <?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?> VNĐ
                                    </td>
                                </tr>
                                <tr>
                                    <td>Thanh toán sau:</td>
                                    <td class="text-end">
                                        <?php echo e(number_format($booking->getRemainingAmount(), 0, ',', '.')); ?> VNĐ
                                    </td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td>Thanh toán 100%:</td>
                                    <td class="text-end">
                                        <?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?> VNĐ
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php elseif($booking->payment_status === 'deposit_paid'): ?>
                            <tr class="text-success">
                                <td><i class="fas fa-check-circle"></i> Đã đặt cọc:</td>
                                <td class="text-end">
                                    <?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?> VNĐ
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Còn phải trả:</strong></td>
                                <td class="text-end">
                                    <strong class="text-danger">
                                        <?php echo e(number_format($booking->getRemainingAmount(), 0, ',', '.')); ?> VNĐ
                                    </strong>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>

                <hr>

                <!-- Payment Form -->
                <form action="<?php echo e(route('payments.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="booking_id" value="<?php echo e($booking->id); ?>">

                    <div class="mb-4">
                        <h5>Chọn phương thức thanh toán</h5>
                        
                        <?php if($booking->payment_status === 'pending'): ?>
                            <?php if($booking->payment_type === '50_percent'): ?>
                                <div class="form-check mb-3 p-3 border rounded">
                                    <input class="form-check-input" type="radio" 
                                           name="payment_type" value="deposit" 
                                           id="deposit" checked>
                                    <label class="form-check-label" for="deposit">
                                        <strong>Thanh toán đặt cọc 50%</strong><br>
                                        <small class="text-muted">
                                            Số tiền: <?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?> VNĐ
                                        </small>
                                    </label>
                                </div>
                            <?php else: ?>
                                <div class="form-check mb-3 p-3 border rounded">
                                    <input class="form-check-input" type="radio" 
                                           name="payment_type" value="full" 
                                           id="full" checked>
                                    <label class="form-check-label" for="full">
                                        <strong>Thanh toán 100%</strong><br>
                                        <small class="text-muted">
                                            Số tiền: <?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?> VNĐ
                                        </small>
                                    </label>
                                </div>
                            <?php endif; ?>
                        <?php elseif($booking->payment_status === 'deposit_paid'): ?>
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" 
                                       name="payment_type" value="remaining" 
                                       id="remaining" checked>
                                <label class="form-check-label" for="remaining">
                                    <strong>Thanh toán phần còn lại</strong><br>
                                    <small class="text-muted">
                                        Số tiền: <?php echo e(number_format($booking->getRemainingAmount(), 0, ',', '.')); ?> VNĐ
                                    </small>
                                </label>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Payment Gateway -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Phương thức thanh toán:</strong> VNPay<br>
                        <small>Bạn sẽ được chuyển đến trang thanh toán VNPay để hoàn tất giao dịch.</small>
                    </div>

                    <!-- Buttons -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card"></i> 
                            Thanh toán qua VNPay
                        </button>
                        <a href="<?php echo e(route('bookings.show', $booking->id)); ?>" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>

                <!-- Payment Info -->
                <div class="mt-4">
                    <h6>Lưu ý:</h6>
                    <ul class="small text-muted">
                        <li>Vui lòng kiểm tra kỹ thông tin trước khi thanh toán</li>
                        <li>Giao dịch được bảo mật bởi VNPay</li>
                        <li>Sau khi thanh toán thành công, bạn sẽ nhận được email xác nhận</li>
<?php if($booking->payment_type === '50_percent' && $booking->payment_status === 'pending'): ?>
                            <li>Phần còn lại có thể thanh toán tại homestay hoặc online trước khi check-in</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/payments/create.blade.php ENDPATH**/ ?>