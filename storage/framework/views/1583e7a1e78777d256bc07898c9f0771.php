

<?php $__env->startSection('title', 'Đặt phòng - Homestay Ngọc Khánh'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12 mb-4">
        <h2><i class="fas fa-calendar-plus"></i> Xác nhận đặt phòng</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('homestays.show', $room->homestay->id)); ?>"><?php echo e($room->homestay->name); ?></a></li>
                <li class="breadcrumb-item active">Đặt phòng</li>
            </ol>
        </nav>
    </div>
</div>


<?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h5><i class="fas fa-exclamation-triangle"></i> Có lỗi xảy ra:</h5>
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?php echo e(route('bookings.store')); ?>" method="POST" id="bookingForm">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="room_id" value="<?php echo e($room->id); ?>">
    <input type="hidden" name="check_in" value="<?php echo e(request('check_in')); ?>">
    <input type="hidden" name="check_out" value="<?php echo e(request('check_out')); ?>">
    <input type="hidden" name="guests" value="<?php echo e(request('guests', 1)); ?>">
    <input type="hidden" name="total_price" value="<?php echo e(request('total_price', 0)); ?>">
    <input type="hidden" name="price_breakdown" value="<?php echo e(request('price_breakdown', '{}')); ?>">
    <input type="hidden" name="payment_method" value="vnpay">

    <?php
        $checkIn = new \DateTime(request('check_in', date('Y-m-d')));
        $checkOut = new \DateTime(request('check_out', date('Y-m-d', strtotime('+1 day'))));
        $nights = $checkOut->diff($checkIn)->days;
        $totalPrice = request('total_price', 0);
        
        $breakdown = request('price_breakdown');
        if ($breakdown && $breakdown != '{}') {
            $breakdown = json_decode($breakdown, true);
        } else {
            $breakdown = null;
        }
    ?>
    
    <div class="row">
        <!-- Left Column - Booking Form -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin đặt phòng</h5>
                </div>
                <div class="card-body">
                    <!-- Read-only booking info -->
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <small class="text-muted d-block">Nhận phòng</small>
                                <strong>
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo e($checkIn->format('d/m/Y')); ?>

                                </strong>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted d-block">Trả phòng</small>
                                <strong>
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo e($checkOut->format('d/m/Y')); ?>

                                </strong>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted d-block">Số khách</small>
                                <strong>
                                    <i class="fas fa-users"></i>
                                    <?php echo e(request('guests', 1)); ?> khách
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <?php if($breakdown): ?>
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="fas fa-calculator text-primary"></i> Chi tiết giá
                            </h6>
                            
                            <?php if($breakdown['weekdayNights'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>
                                    <i class="fas fa-calendar-day text-primary"></i>
                                    <?php echo e($breakdown['weekdayNights']); ?> đêm thường × <?php echo e(number_format($breakdown['weekdayPrice'])); ?>đ
                                </span>
                                <strong><?php echo e(number_format($breakdown['weekdayNights'] * $breakdown['weekdayPrice'])); ?>đ</strong>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($breakdown['weekendNights'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>
                                    <i class="fas fa-calendar-week text-warning"></i>
                                    <?php echo e($breakdown['weekendNights']); ?> đêm cuối tuần × <?php echo e(number_format($breakdown['weekendPrice'])); ?>đ
                                </span>
                                <strong><?php echo e(number_format($breakdown['weekendNights'] * $breakdown['weekendPrice'])); ?>đ</strong>
                            </div>
                            <?php endif; ?>
                            
                            <hr class="my-2">
                            
                            <div class="d-flex justify-content-between">
                                <strong>Tổng cộng (<?php echo e($nights); ?> đêm):</strong>
                                <strong class="text-primary fs-5"><?php echo e(number_format($totalPrice)); ?>đ</strong>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Guest Information Form -->
                    <h6 class="mb-3">
                        <i class="fas fa-user-edit text-primary"></i> Thông tin liên hệ
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="customer_name" class="form-label">
                                Họ và tên <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="customer_name" 
                                   name="customer_name" 
                                   value="<?php echo e(old('customer_name', auth()->user()->name)); ?>"
                                   required>
                            <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="customer_phone" class="form-label">
                                Số điện thoại <span class="text-danger">*</span>
                            </label>
                            <input type="tel" 
                                   class="form-control <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="customer_phone" 
                                   name="customer_phone" 
                                   value="<?php echo e(old('customer_phone', auth()->user()->phone)); ?>"
                                   required>
                            <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="customer_email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="customer_email" 
                                   name="customer_email" 
                                   value="<?php echo e(old('customer_email', auth()->user()->email)); ?>"
                                   required>
                            <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-comment"></i> Ghi chú (không bắt buộc)
                            </label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Yêu cầu đặc biệt, giờ check-in dự kiến..."><?php echo e(old('notes')); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method Card -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-credit-card"></i> Phương thức thanh toán</h5>
                </div>
                <div class="card-body">
                    <!-- Payment Gateway -->
                    <div class="text-center p-3 bg-light rounded mb-3">
                        <img src="https://vnpay.vn/s1/statics.vnpay.vn/2023/9/06ncktiwd6dc1694418196384.png" 
                             alt="VNPay" 
                             style="height: 50px;"
                             class="mb-2">
                        <p class="mb-0 text-muted">
                            <i class="fas fa-shield-alt text-success"></i> 
                            Thanh toán an toàn qua VNPay
                        </p>
                    </div>
                    
                    <!-- Payment Method Selection -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-money-bill-wave"></i> Chọn hình thức thanh toán <span class="text-danger">*</span>
                        </label>
                        
                        <div class="form-check p-3 border rounded mb-2">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="payment_type" 
                                   id="deposit_50" 
                                   value="50_percent"
                                   <?php echo e(old('payment_type', '50_percent') == '50_percent' ? 'checked' : ''); ?>

                                   required>
                            <label class="form-check-label w-100" for="deposit_50">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="text-primary">
                                            <i class="fas fa-percentage"></i> Đặt cọc 50%
                                        </strong>
                                        <p class="mb-0 small text-muted mt-1">
                                            Thanh toán 50% ngay, 50% còn lại khi nhận phòng
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-0 text-primary">
                                            <?php echo e(number_format($totalPrice / 2)); ?>đ
                                        </h5>
                                        <small class="text-muted">Cần thanh toán</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                        
                        <div class="form-check p-3 border rounded">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="payment_type" 
                                   id="full_payment" 
                                   value="100_percent"
                                   <?php echo e(old('payment_type') == '100_percent' ? 'checked' : ''); ?>>
                            <label class="form-check-label w-100" for="full_payment">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="text-success">
                                            <i class="fas fa-check-double"></i> Thanh toán 100%
                                        </strong>
                                        <p class="mb-0 small text-muted mt-1">
                                            Thanh toán toàn bộ ngay
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-0 text-success">
                                            <?php echo e(number_format($totalPrice)); ?>đ
                                        </h5>
                                        <small class="text-muted">Cần thanh toán</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> 
                        Hỗ trợ thanh toán bằng thẻ ATM, thẻ tín dụng, ví điện tử
                    </div>
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input <?php $__errorArgs = ['terms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       type="checkbox" 
                       id="terms" 
                       name="terms"
                       value="1"
                       <?php echo e(old('terms') ? 'checked' : ''); ?>

                       required>
                <label class="form-check-label" for="terms">
                    Tôi đồng ý với <a href="#" class="text-decoration-none">Điều khoản & Điều kiện</a>
                    và <a href="#" class="text-decoration-none">Chính sách hủy phòng</a>
                </label>
                <?php $__errorArgs = ['terms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 py-3" id="submitBtn">
                <i class="fas fa-arrow-right"></i> Tiếp tục thanh toán
            </button>
        </div>

        <!-- Right Column - Booking Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top shadow" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <!-- Homestay Info -->
                    <div class="mb-3">
                        <?php if($room->homestay->images->where('is_primary', true)->first()): ?>
                            <img src="<?php echo e(asset('storage/' . $room->homestay->images->where('is_primary', true)->first()->image_url)); ?>" 
                                 class="img-fluid rounded mb-2"
                                 style="height: 200px; width: 100%; object-fit: cover;"
                                 alt="<?php echo e($room->homestay->name); ?>">
                        <?php endif; ?>
                        <h6 class="mb-1"><?php echo e($room->homestay->name); ?></h6>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo e($room->homestay->address); ?>, <?php echo e($room->homestay->city); ?>

                        </p>
                    </div>

                    <hr>

                    <!-- Room Info -->
                    <div class="mb-3">
                        <p class="mb-2">
                            <i class="fas fa-bed text-primary"></i>
                            <strong>Phòng:</strong> <?php echo e($room->room_name ?? ($room->roomType->name . ' - ' . $room->room_number)); ?>

                        </p>
                        <p class="mb-0">
                            <i class="fas fa-users text-primary"></i>
                            <strong>Số khách:</strong> <?php echo e(request('guests', 1)); ?> / <?php echo e($room->max_guests); ?>

                        </p>
                    </div>

                    <hr>

                    <!-- Booking Details -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-calendar-day"></i> Check-in:</span>
                            <strong><?php echo e($checkIn->format('d/m/Y')); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-calendar-day"></i> Check-out:</span>
                            <strong><?php echo e($checkOut->format('d/m/Y')); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-moon"></i> Số đêm:</span>
                            <strong><?php echo e($nights); ?> đêm</strong>
                        </div>
                    </div>

                    <hr>

                    <!-- Total Price -->
                    <div class="bg-light p-3 rounded mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Tổng tiền phòng</small>
                                <h4 class="mb-0"><?php echo e(number_format($totalPrice)); ?>đ</h4>
                            </div>
                            <i class="fas fa-home fa-2x text-primary"></i>
                        </div>
                    </div>

                    <!-- Payment Amount (Dynamic) -->
                    <div class="bg-primary bg-opacity-10 p-3 rounded" id="payment_summary">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Cần thanh toán ngay</small>
                                <h4 class="mb-0 text-primary" id="payment_amount_display">
                                    <?php echo e(number_format($totalPrice / 2)); ?>đ
                                </h4>
                                <small class="badge bg-warning text-dark mt-1">Đặt cọc 50%</small>
                            </div>
                            <i class="fas fa-credit-card text-primary fa-2x"></i>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-3 mb-0">
                        <small>
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Lưu ý:</strong> Vui lòng kiểm tra kỹ thông tin trước khi xác nhận.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php $__env->startPush('scripts'); ?>
<script>
const totalPrice = <?php echo e($totalPrice); ?>;

document.addEventListener('DOMContentLoaded', function() {
    const paymentRadios = document.querySelectorAll('input[name="payment_type"]');
    const paymentSummary = document.getElementById('payment_summary');
    const bookingForm = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Update payment amount when radio changes
    if (paymentRadios.length && paymentSummary) {
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === '50_percent') {
                    const depositAmount = Math.round(totalPrice / 2);
                    paymentSummary.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Cần thanh toán ngay</small>
                                <h4 class="mb-0 text-primary">${depositAmount.toLocaleString('vi-VN')}đ</h4>
                                <small class="badge bg-warning text-dark mt-1">Đặt cọc 50%</small>
                            </div>
                            <i class="fas fa-credit-card text-primary fa-2x"></i>
                        </div>
                    `;
                } else {
                    paymentSummary.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Cần thanh toán ngay</small>
                                <h4 class="mb-0 text-success">${totalPrice.toLocaleString('vi-VN')}đ</h4>
                                <small class="badge bg-success mt-1">Thanh toán 100%</small>
                            </div>
                            <i class="fas fa-check-circle text-success fa-2x"></i>
                        </div>
                    `;
                }
            });
        });
    }
    
    // ⭐ SỬA LẠI FORM SUBMIT - KHÔNG CHẶN SUBMIT
    if (bookingForm && submitBtn) {
        bookingForm.addEventListener('submit', function(e) {
            // Kiểm tra validation cơ bản
            const totalPriceInput = parseFloat(document.querySelector('input[name="total_price"]').value);
            const termsCheckbox = document.getElementById('terms');
            
            if (!totalPriceInput || totalPriceInput <= 0) {
                e.preventDefault();
                alert('Giá phòng không hợp lệ. Vui lòng quay lại trang trước và thử lại.');
                return false;
            }
            
            if (!termsCheckbox.checked) {
                e.preventDefault();
                alert('Vui lòng đồng ý với điều khoản và điều kiện');
                termsCheckbox.focus();
                return false;
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
            
            // ⭐ KHÔNG return false - để form submit bình thường
        });
    }
    
    // ⭐ DEBUG: Log khi form được submit
    if (bookingForm) {
        bookingForm.addEventListener('submit', function() {
            console.log('Form is submitting...');
            console.log('Action:', this.action);
            console.log('Method:', this.method);
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/bookings/create.blade.php ENDPATH**/ ?>