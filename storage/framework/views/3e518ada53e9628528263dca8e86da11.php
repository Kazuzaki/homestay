

<?php $__env->startSection('title', 'Chi tiết đặt phòng - Homestay Ngọc Khánh'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12 mb-4">
        <h2><i class="fas fa-receipt"></i> Chi tiết đặt phòng</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('bookings.index')); ?>">Đặt phòng của tôi</a></li>
                <li class="breadcrumb-item active"><?php echo e($booking->booking_code); ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Booking Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Trạng thái đặt phòng</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-6 mb-3">
                        <h6>Trạng thái đặt phòng</h6>
                        <?php switch($booking->booking_status):
                            case ('pending'): ?>
                                <span class="badge bg-warning fs-6">Chờ xác nhận</span>
                                <?php break; ?>
                            <?php case ('confirmed'): ?>
                                <span class="badge bg-info fs-6">Đã xác nhận</span>
                                <?php break; ?>
                            <?php case ('checked_in'): ?>
                                <span class="badge bg-success fs-6">Đang ở</span>
                                <?php break; ?>
                            <?php case ('checked_out'): ?>
                                <span class="badge bg-primary fs-6">Đã hoàn thành</span>
                                <?php break; ?>
                            <?php case ('cancelled'): ?>
                                <span class="badge bg-danger fs-6">Đã hủy</span>
                                <?php break; ?>
                        <?php endswitch; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Trạng thái thanh toán</h6>
                        <?php switch($booking->payment_status):
                            case ('pending'): ?>
                                <span class="badge bg-secondary fs-6">Chưa thanh toán</span>
                                <?php break; ?>
                            <?php case ('deposit_paid'): ?>
                                <span class="badge bg-warning fs-6">Đã cọc 50%</span>
                                <?php break; ?>
                            <?php case ('fully_paid'): ?>
                                <span class="badge bg-success fs-6">Đã thanh toán</span>
                                <?php break; ?>
                            <?php case ('refunded'): ?>
                                <span class="badge bg-info fs-6">Đã hoàn tiền</span>
                                <?php break; ?>
                        <?php endswitch; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Details -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Thông tin đặt phòng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-muted">Mã đặt phòng</p>
                        <h5><code><?php echo e($booking->booking_code); ?></code></h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-muted">Ngày đặt</p>
                        <h5><?php echo e($booking->created_at->format('d/m/Y H:i')); ?></h5>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-muted"><i class="fas fa-calendar"></i> Check-in</p>
                        <h5><?php echo e($booking->check_in->format('d/m/Y')); ?></h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-muted"><i class="fas fa-calendar"></i> Check-out</p>
                        <h5><?php echo e($booking->check_out->format('d/m/Y')); ?></h5>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-moon"></i> 
                    <strong>Tổng số đêm:</strong> <?php echo e($booking->getTotalNights()); ?> đêm
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-muted"><i class="fas fa-users"></i> Số khách</p>
                        <h5><?php echo e($booking->guests); ?> người</h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-muted"><i class="fas fa-credit-card"></i> Phương thức</p>
                        <h5><?php echo e($booking->payment_type == '50_percent' ? 'Đặt cọc 50%' : 'Thanh toán 100%'); ?></h5>
                    </div>
                </div>

                <?php if($booking->notes): ?>
                <div class="mb-3">
                    <p class="mb-1 text-muted"><i class="fas fa-comment"></i> Ghi chú</p>
                    <p><?php echo e($booking->notes); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Homestay & Room Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-building"></i> Thông tin homestay & phòng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <?php if($booking->room->homestay->images->where('is_primary', true)->first()): ?>
                            <img src="<?php echo e(asset('storage/' . $booking->room->homestay->images->where('is_primary', true)->first()->image_url)); ?>" 
                                 class="img-fluid rounded"
                                 alt="<?php echo e($booking->room->homestay->name); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-8">
                        <h4>
                            <a href="<?php echo e(route('homestays.show', $booking->room->homestay->id)); ?>">
                                <?php echo e($booking->room->homestay->name); ?>

                            </a>
                        </h4>
                        <p class="text-muted">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo e($booking->room->homestay->address); ?>, <?php echo e($booking->room->homestay->city); ?>

                        </p>
                        <hr>
                        <p><strong>Phòng:</strong> <?php echo e($booking->room->roomType->name); ?></p>
                        <p><strong>Loại phòng:</strong> <?php echo e($booking->room->roomType->name); ?></p>
                        <p><strong>Sức chứa:</strong> Tối đa <?php echo e($booking->room->max_guests); ?> khách</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <?php if($booking->payments->count() > 0): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Lịch sử thanh toán</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Ngày</th>
                                <th>Loại</th>
                                <th>Số tiền</th>
                                <th>Phương thức</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $booking->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($payment->created_at->format('d/m/Y H:i')); ?></td>
                                <td>
                                    <?php switch($payment->payment_type):
                                        case ('deposit'): ?> Đặt cọc <?php break; ?>
                                        <?php case ('full'): ?> Toàn bộ <?php break; ?>
                                        <?php case ('remaining'): ?> Còn lại <?php break; ?>
                                    <?php endswitch; ?>
                                </td>
                                <td><strong><?php echo e(number_format($payment->amount, 0, ',', '.')); ?>đ</strong></td>
                                <td><?php echo e(strtoupper($payment->payment_method)); ?></td>
                                <td>
                                    <?php switch($payment->status):
                                        case ('success'): ?>
                                            <span class="badge bg-success">Thành công</span>
                                            <?php break; ?>
                                        <?php case ('pending'): ?>
                                            <span class="badge bg-warning">Chờ xử lý</span>
                                            <?php break; ?>
                                        <?php case ('failed'): ?>
                                            <span class="badge bg-danger">Thất bại</span>
                                            <?php break; ?>
                                    <?php endswitch; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <!-- QR Code -->
        <?php if($booking->qr_code): ?>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-qrcode"></i> QR Code Check-in</h5>
            </div>
            <div class="card-body text-center">
                <img src="<?php echo e(asset('storage/' . $booking->qr_code)); ?>" 
                     alt="QR Code" 
                     class="img-fluid"
                     style="max-width: 250px;">
                <p class="text-muted mt-2 mb-0">
                    <small>Xuất trình QR này khi check-in</small>
                </p>
            </div>
        </div>
        <?php endif; ?>

    
<div class="card mb-4">
    <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h5 class="mb-0"><i class="fas fa-calculator"></i> Chi tiết thanh toán</h5>
    </div>
    <div class="card-body">
        <?php
            // ⭐ TÍNH LẠI HOÀN TOÀN TỪ DATABASE
            $checkIn = $booking->check_in;
            $checkOut = $booking->check_out;
            $totalNights = $booking->getTotalNights();
            
            // Lấy giá phòng từ room
            $room = $booking->room;
            $weekdayPrice = $room->price_per_night ?? $room->base_price ?? 0;
            $weekendPrice = $room->vip_price ?? $weekdayPrice;
            
            // Tính số đêm thường và cuối tuần
            $weekdayNights = 0;
            $weekendNights = 0;
            
            $currentDate = clone $checkIn;
            for ($i = 0; $i < $totalNights; $i++) {
                $dayOfWeek = $currentDate->dayOfWeek;
                if ($dayOfWeek == 0 || $dayOfWeek == 6) { // Sunday = 0, Saturday = 6
                    $weekendNights++;
                } else {
                    $weekdayNights++;
                }
                $currentDate->addDay();
            }
            
            // Tính tổng từng loại
            $weekdayTotal = $weekdayNights * $weekdayPrice;
            $weekendTotal = $weekendNights * $weekendPrice;
            $calculatedTotal = $weekdayTotal + $weekendTotal;
        ?>

        
        <?php if($weekdayNights > 0): ?>
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar-day me-3 text-primary fs-4"></i>
                <div>
                    <small class="text-muted d-block">Ngày thường (T2-T6)</small>
                    <strong class="fs-6"><?php echo e($weekdayNights); ?> đêm × <?php echo e(number_format($weekdayPrice, 0, ',', '.')); ?>đ</strong>
                </div>
            </div>
            <strong class="fs-5 text-primary"><?php echo e(number_format($weekdayTotal, 0, ',', '.')); ?>đ</strong>
        </div>
        <?php endif; ?>

        <?php if($weekendNights > 0): ?>
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded" style="background: #fff3cd;">
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar-week me-3 text-warning fs-4"></i>
                <div>
                    <small class="text-muted d-block">Cuối tuần (T7, CN)</small>
                    <strong class="fs-6"><?php echo e($weekendNights); ?> đêm × <?php echo e(number_format($weekendPrice, 0, ',', '.')); ?>đ</strong>
                </div>
            </div>
            <strong class="fs-5 text-warning"><?php echo e(number_format($weekendTotal, 0, ',', '.')); ?>đ</strong>
        </div>
        <?php endif; ?>

        <hr class="my-3">
        
        <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div>
                <small class="d-block opacity-75">Tổng cộng</small>
                <strong class="fs-5"><i class="fas fa-moon"></i> <?php echo e($totalNights); ?> đêm</strong>
            </div>
            <div class="text-end">
                <small class="d-block opacity-75">Thanh toán</small>
                <strong class="fs-3"><?php echo e(number_format($booking->total_price, 0, ',', '.')); ?>đ</strong>
            </div>
        </div>

        
        <?php if(abs($calculatedTotal - $booking->total_price) > 1000): ?>
        <div class="alert alert-warning mt-3 mb-0">
            <i class="fas fa-info-circle"></i>
            <small>
                <strong>Lưu ý:</strong> Tổng tiền được tính dựa trên giá tại thời điểm đặt phòng.
            </small>
        </div>
        <?php endif; ?>

        
        <?php if($booking->payment_type == '50_percent'): ?>
        <hr class="my-3">
        
        <div class="p-3 rounded <?php echo e($booking->payment_status == 'deposit_paid' ? 'bg-warning bg-opacity-10 border border-warning' : 'bg-info bg-opacity-10 border border-info'); ?>">
            <?php if($booking->payment_status == 'deposit_paid'): ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-success">
                        <i class="fas fa-check-circle"></i> Đã đặt cọc 50%
                    </span>
                    <strong><?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?>đ</strong>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between align-items-center">
                    <strong class="text-danger">
                        <i class="fas fa-exclamation-triangle"></i> Còn lại cần thanh toán
                    </strong>
                    <h5 class="mb-0 text-danger"><?php echo e(number_format($booking->getRemainingAmount(), 0, ',', '.')); ?>đ</h5>
                </div>
            <?php elseif($booking->payment_status == 'pending'): ?>
                <div class="d-flex justify-content-between align-items-center">
                    <strong class="text-warning">
                        <i class="fas fa-hand-holding-usd"></i> Cần đặt cọc 50%
                    </strong>
                    <h5 class="mb-0 text-warning"><?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?>đ</h5>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if($booking->payment_status == 'fully_paid'): ?>
        <div class="alert alert-success mt-3 mb-0">
            <i class="fas fa-check-circle"></i>
            <strong>Đã thanh toán đầy đủ</strong>
        </div>
        <?php endif; ?>
    </div>
</div>


        <!-- Actions -->
        <div class="card">
            <div class="card-body">
                <?php if($booking->payment_status == 'pending'): ?>
                <a href="<?php echo e(route('payments.create', $booking->id)); ?>" class="btn btn-success w-100 mb-2">
                    <i class="fas fa-credit-card"></i> Thanh toán ngay
                </a>
                <?php endif; ?>

                <?php if($booking->payment_status == 'deposit_paid'): ?>
                <a href="<?php echo e(route('payments.create', $booking->id)); ?>" class="btn btn-warning w-100 mb-2">
                    <i class="fas fa-credit-card"></i> Thanh toán phần còn lại
                </a>
                <?php endif; ?>

                <?php if(in_array($booking->booking_status, ['pending', 'confirmed'])): ?>
                <form action="<?php echo e(route('bookings.cancel', $booking->id)); ?>" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đặt phòng?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn btn-danger w-100 mb-2">
                        <i class="fas fa-times"></i> Hủy đặt phòng
                    </button>
                </form>
                <?php endif; ?>

          

                <a href="<?php echo e(route('bookings.index')); ?>" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/bookings/show.blade.php ENDPATH**/ ?>