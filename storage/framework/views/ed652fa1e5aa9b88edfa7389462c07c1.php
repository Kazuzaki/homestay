

<?php $__env->startSection('title', 'Chi tiết đặt phòng'); ?>
<?php $__env->startSection('page-title', 'Chi tiết đặt phòng'); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Fix layout to work with admin sidebar */
.content-wrapper {
    width: 100%;
    padding: 0 15px;
}

.booking-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    position: relative;
    overflow: hidden;
}

.booking-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.booking-header-content {
    position: relative;
    z-index: 1;
}

.booking-code-display {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.5rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    backdrop-filter: blur(10px);
    font-size: 1.5rem;
    font-weight: 700;
    font-family: 'Courier New', monospace;
}

.breadcrumb-custom {
    background: transparent;
    padding: 0;
    margin-bottom: 1rem;
}

.breadcrumb-custom .breadcrumb-item {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.85rem;
}

.breadcrumb-custom .breadcrumb-item a {
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.breadcrumb-custom .breadcrumb-item.active {
    color: white;
    font-weight: 600;
}

.breadcrumb-custom .breadcrumb-item+.breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.6);
}

.info-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 1.5rem;
    background: white;
}

.info-card .card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 2px solid #e2e8f0;
    padding: 1.25rem 1.5rem;
}

.info-card .card-header h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-card .card-body {
    padding: 1.5rem;
}

.status-badges {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.2rem;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
}

.status-badge.pending {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #d97706;
    box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);
}

.status-badge.confirmed {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #2563eb;
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2);
}

.status-badge.checked_in {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #059669;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.2);
}

.status-badge.checked_out {
    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
    color: #667eea;
    box-shadow: 0 2px 6px rgba(102, 126, 234, 0.2);
}

.status-badge.cancelled {
    background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
    color: #dc2626;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.2);
}

.status-badge.fully_paid {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #059669;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.2);
}

.status-badge.deposit_paid {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #d97706;
    box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);
}

.info-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f1f5f9;
}

.info-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-title i {
    color: #667eea;
}

.info-item {
    display: flex;
    align-items: start;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 10px;
    margin-bottom: 0.75rem;
    transition: all 0.2s ease;
}

.info-item:hover {
    background: #f1f5f9;
    transform: translateX(4px);
}

.info-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-right: 1rem;
    flex-shrink: 0;
}

.info-content {
    flex-grow: 1;
}

.info-label {
    font-size: 0.8rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 1rem;
    color: #1e293b;
    font-weight: 600;
}

.date-display {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 10px;
    margin-bottom: 1rem;
}

.date-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.date-icon.checkin {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #059669;
}

.date-icon.checkout {
    background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
    color: #dc2626;
}

.nights-alert {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border-radius: 10px;
    color: #1e40af;
    font-weight: 600;
}

.price-table {
    background: #f8fafc;
    border-radius: 12px;
    padding: 1.5rem;
}

.price-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e2e8f0;
}

.price-row:last-child {
    border-bottom: none;
}

.price-row.total {
    padding-top: 1rem;
    margin-top: 0.5rem;
    border-top: 2px solid #cbd5e1;
}

.price-label {
    color: #64748b;
    font-weight: 500;
}

.price-value {
    font-weight: 700;
    color: #1e293b;
}

.price-value.highlight {
    font-size: 1.5rem;
    color: #667eea;
}

.price-value.success {
    color: #059669;
}

.price-value.danger {
    color: #dc2626;
}

.sidebar-sticky-wrapper {
    position: sticky;
    top: 20px; /* Cách top 20px khi fixed */
    max-height: calc(100vh - 40px); /* Chiều cao tối đa */
    overflow-y: auto; /* Cho phép scroll nếu nội dung dài */
    padding-bottom: 20px;
}

/* Custom scrollbar for sidebar */
.sidebar-sticky-wrapper::-webkit-scrollbar {
    width: 6px;
}

.sidebar-sticky-wrapper::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.sidebar-sticky-wrapper::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.sidebar-sticky-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.action-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 1.5rem;
    background: white;
    /* ⭐ REMOVE: position: sticky; top: 90px; */
}

.action-card .card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.25rem 1.5rem;
    border: none;
}

.action-card .card-header h5 {
    font-weight: 700;
    margin-bottom: 0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.action-card .card-body {
    padding: 1.5rem;
}

.qr-display {
    text-align: center;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 12px;
}

.qr-display img {
    max-width: 200px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.btn-action {
    width: 100%;
    padding: 0.75rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-bottom: 0.75rem;
    border: none;
}

.btn-action:last-child {
    margin-bottom: 0;
}

.btn-confirm {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    color: white;
}

.btn-checkin {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-checkin:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
    color: white;
}

.btn-checkout {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-cancel-booking {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.btn-cancel-booking:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
    color: white;
}

.btn-back {
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    color: #64748b;
}

.btn-back:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    color: #475569;
}

.timeline-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    background: white;
    /* ⭐ No sticky needed here - wrapped in sticky container */
}

.timeline-card .card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 2px solid #e2e8f0;
    padding: 1.25rem 1.5rem;
}

.timeline-card .card-body {
    padding: 1.5rem;
}

.timeline-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    margin-bottom: 0.75rem;
    background: #f8fafc;
    border-radius: 10px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.timeline-icon.success {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #059669;
}

.timeline-icon.info {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #2563eb;
}

@media (max-width: 768px) {
    .booking-header {
        padding: 1.5rem;
    }

    /* ⭐ Disable sticky on mobile */
    .sidebar-sticky-wrapper {
        position: static;
        max-height: none;
        overflow-y: visible;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Booking Header -->
    <div class="booking-header">
        <div class="booking-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('admin.dashboard')); ?>">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('admin.bookings.index')); ?>">Bookings</a>
                    </li>
                    <li class="breadcrumb-item active"><?php echo e($booking->booking_code); ?></li>
                </ol>
            </nav>
            <h2 class="mb-3"><i class="fas fa-file-invoice me-2"></i>Chi tiết Đặt phòng</h2>
            <div class="booking-code-display">
                <i class="fas fa-ticket-alt"></i>
                <?php echo e($booking->booking_code); ?>

            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Main Info Card -->
            <div class="info-card">
                <div class="card-header">
                    <h5>
                        <i class="fas fa-info-circle"></i>
                        Thông tin đặt phòng
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Status Badges -->
                    <div class="status-badges mb-4">
                        <span class="status-badge <?php echo e($booking->booking_status); ?>">
                            <i class="fas fa-<?php echo e($booking->booking_status == 'pending' ? 'clock' : ($booking->booking_status == 'confirmed' ? 'check-circle' : ($booking->booking_status == 'checked_in' ? 'user-check' : ($booking->booking_status == 'checked_out' ? 'check-double' : 'times-circle')))); ?>"></i>
                            <?php echo e($booking->booking_status == 'pending' ? 'Chờ xác nhận' : ($booking->booking_status == 'confirmed' ? 'Đã xác nhận' : ($booking->booking_status == 'checked_in' ? 'Đang ở' : ($booking->booking_status == 'checked_out' ? 'Hoàn thành' : 'Đã hủy')))); ?>

                        </span>
                        <span class="status-badge <?php echo e($booking->payment_status); ?>">
                            <i class="fas fa-<?php echo e($booking->payment_status == 'pending' ? 'hourglass-half' : ($booking->payment_status == 'deposit_paid' ? 'percentage' : 'check-circle')); ?>"></i>
                            <?php echo e($booking->payment_status == 'pending' ? 'Chưa thanh toán' : ($booking->payment_status == 'deposit_paid' ? 'Đã đặt cọc' : 'Đã thanh toán đủ')); ?>

                        </span>
                    </div>

                    <!-- Customer Info Section -->
                    <div class="info-section">
                        <h6 class="section-title">
                            <i class="fas fa-user"></i>
                            Thông tin khách hàng
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Họ và tên</div>
                                        <div class="info-value"><?php echo e($booking->user->name); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Email</div>
                                        <div class="info-value">
                                            <a href="mailto:<?php echo e($booking->user->email); ?>"><?php echo e($booking->user->email); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Số điện thoại</div>
                                        <div class="info-value">
                                            <a href="tel:<?php echo e($booking->user->phone); ?>"><?php echo e($booking->user->phone); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Số khách</div>
                                        <div class="info-value"><?php echo e($booking->guests); ?> người</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Homestay Info Section -->
                    <div class="info-section">
                        <h6 class="section-title">
                            <i class="fas fa-home"></i>
                            Homestay & Phòng
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Homestay</div>
                                        <div class="info-value"><?php echo e($booking->room->homestay->name); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-bed"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Loại phòng</div>
                                        <div class="info-value"><?php echo e($booking->room->roomType->name ?? 'N/A'); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Time Section -->
                    <div class="info-section">
                        <h6 class="section-title">
                            <i class="fas fa-calendar-alt"></i>
                            Thời gian lưu trú
                        </h6>
                        <div class="date-display">
                            <div class="date-icon checkin">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <div>
                                <div class="info-label">Check-in</div>
                                <div class="info-value"><?php echo e($booking->check_in->format('d/m/Y')); ?></div>
                                <small class="text-muted"><?php echo e($booking->check_in->diffForHumans()); ?></small>
                            </div>
                        </div>
                        <div class="date-display">
                            <div class="date-icon checkout">
                                <i class="fas fa-sign-out-alt"></i>
                            </div>
                            <div>
                                <div class="info-label">Check-out</div>
                                <div class="info-value"><?php echo e($booking->check_out->format('d/m/Y')); ?></div>
                                <small class="text-muted"><?php echo e($booking->check_out->diffForHumans()); ?></small>
                            </div>
                        </div>
                        <div class="nights-alert">
                            <i class="fas fa-moon"></i>
                            <strong><?php echo e($booking->getTotalNights()); ?> đêm</strong>
                        </div>
                    </div>

                    <!-- Payment Section -->
                    <div class="info-section">
                        <h6 class="section-title">
                            <i class="fas fa-money-bill-wave"></i>
                            Thanh toán
                        </h6>
                        <div class="price-table">
                            <div class="price-row">
                                <span class="price-label">Phương thức thanh toán:</span>
                                <span class="price-value">
                                    <?php echo e($booking->payment_type == '50_percent' ? 'Đặt cọc 50%' : 'Thanh toán 100%'); ?>

                                </span>
                            </div>
                            <?php if($booking->payment_type == '50_percent'): ?>
                            <div class="price-row">
                                <span class="price-label">Đã đặt cọc:</span>
                                <span class="price-value success">
                                    <?php echo e(number_format($booking->deposit_amount, 0, ',', '.')); ?>đ
                                </span>
                            </div>
                            <?php if($booking->payment_status == 'deposit_paid'): ?>
                            <div class="price-row">
                                <span class="price-label">Còn phải trả:</span>
                                <span class="price-value danger">
                                    <?php echo e(number_format($booking->getRemainingAmount(), 0, ',', '.')); ?>đ
                                </span>
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>
                            <div class="price-row total">
                                <span class="price-label"><strong>Tổng tiền:</strong></span>
                                <span class="price-value highlight">
                                    <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?>đ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <?php if($booking->notes): ?>
                    <div class="info-section">
                        <h6 class="section-title">
                            <i class="fas fa-sticky-note"></i>
                            Ghi chú
                        </h6>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-value"><?php echo e($booking->notes); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Payment History -->
            <?php if($booking->payments->count() > 0): ?>
            <div class="info-card">
                <div class="card-header">
                    <h5>
                        <i class="fas fa-history"></i>
                        Lịch sử thanh toán
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table payment-history-table">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Loại</th>
                                    <th>Số tiền</th>
                                    <th>Phương thức</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $booking->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div><?php echo e($payment->created_at->format('d/m/Y H:i')); ?></div>
                                        <small class="text-muted"><?php echo e($payment->created_at->diffForHumans()); ?></small>
                                    </td>
                                    <td>
                                        <?php echo e($payment->payment_type == 'deposit' ? 'Đặt cọc' : ($payment->payment_type == 'full' ? 'Thanh toán đủ' : 'Thanh toán còn lại')); ?>

                                    </td>
                                    <td>
                                        <strong class="text-primary"><?php echo e(number_format($payment->amount, 0, ',', '.')); ?>đ</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo e(strtoupper($payment->payment_method)); ?></span>
                                    </td>
                                    <td>
                                        <?php if($payment->status == 'success'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Thành công
                                        </span>
                                        <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Thất bại
                                        </span>
                                        <?php endif; ?>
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

        <!-- Right Sidebar -->
        <div class="col-lg-4">
    <!-- ⭐ Wrap everything in sticky wrapper -->
    <div class="sidebar-sticky-wrapper">
        
        <!-- QR Code -->
        <?php if($booking->qr_code): ?>
        <div class="action-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-qrcode"></i>
                    QR Code Check-in
                </h5>
            </div>
            <div class="card-body">
                <div class="qr-display">
                    <img src="<?php echo e(asset('storage/' . $booking->qr_code)); ?>" alt="QR Code" class="img-fluid">
                    <p class="text-muted mt-3 mb-0 small">
                        <i class="fas fa-info-circle me-1"></i>
                        Xuất trình khi check-in
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Actions -->
        <div class="action-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-tasks"></i>
                    Hành động
                </h5>
            </div>
            <div class="card-body">
                <?php if($booking->booking_status == 'pending'): ?>
                <form action="<?php echo e(route('admin.bookings.confirm', $booking->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn btn-action btn-confirm">
                        <i class="fas fa-check me-2"></i>Xác nhận đặt phòng
                    </button>
                </form>
                <?php endif; ?>

                <?php if($booking->booking_status == 'confirmed'): ?>
                <form action="<?php echo e(route('admin.bookings.checkin', $booking->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn btn-action btn-checkin">
                        <i class="fas fa-sign-in-alt me-2"></i>Check-in
                    </button>
                </form>
                <?php endif; ?>

                <?php if($booking->booking_status == 'checked_in'): ?>
                <form action="<?php echo e(route('admin.bookings.checkout', $booking->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn btn-action btn-checkout">
                        <i class="fas fa-sign-out-alt me-2"></i>Check-out
                    </button>
                </form>
                <?php endif; ?>

                <?php if(in_array($booking->booking_status, ['pending', 'confirmed'])): ?>
                <form action="<?php echo e(route('admin.bookings.cancel', $booking->id)); ?>" method="POST"
                    onsubmit="return confirm('⚠️ Bạn có chắc chắn muốn hủy đặt phòng này?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn btn-action btn-cancel-booking">
                        <i class="fas fa-times me-2"></i>Hủy đặt phòng
                    </button>
                </form>
                <?php endif; ?>

                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-action btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                </a>
            </div>
        </div>

        <!-- Timeline -->
        <div class="timeline-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-clock"></i>
                    Lịch sử
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline-item">
                    <div class="timeline-icon success">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div>
                        <div class="info-label">Đặt phòng</div>
                        <div class="info-value"><?php echo e($booking->created_at->format('d/m/Y H:i')); ?></div>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon info">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div>
                        <div class="info-label">Cập nhật</div>
                        <div class="info-value"><?php echo e($booking->updated_at->format('d/m/Y H:i')); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
   
</div>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/bookings/show.blade.php ENDPATH**/ ?>