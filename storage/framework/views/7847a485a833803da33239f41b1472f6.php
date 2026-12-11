

<?php $__env->startSection('title', 'Quản lý Bookings'); ?>
<?php $__env->startSection('page-title', 'Quản lý Bookings'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .bookings-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .bookings-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .bookings-header p {
        opacity: 0.95;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    /* Stats Cards */
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
        height: 100%;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--card-color-1), var(--card-color-2));
    }

    .stat-card.primary {
        --card-color-1: #667eea;
        --card-color-2: #764ba2;
    }

    .stat-card.warning {
        --card-color-1: #f59e0b;
        --card-color-2: #d97706;
    }

    .stat-card.success {
        --card-color-1: #10b981;
        --card-color-2: #059669;
    }

    .stat-card.info {
        --card-color-1: #3b82f6;
        --card-color-2: #2563eb;
    }

    .stat-card .card-body {
        padding: 1.5rem;
    }

    .stat-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }

    .stat-content h6 {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 0.5rem;
    }

    .stat-content h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
    }

    /* Main Card */
    .bookings-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .bookings-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.5rem;
    }

    .bookings-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Filter Section */
    .filter-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1.5rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-control, .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-reset {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        padding: 0.6rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .btn-reset:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
        color: #475569;
    }

    /* Table */
    .table-bookings {
        margin-bottom: 0;
    }

    .table-bookings thead {
        background: #f8fafc;
    }

    .table-bookings thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: #64748b;
        padding: 1rem 1.25rem;
        border-bottom: 2px solid #e2e8f0;
        border-top: none;
    }

    .table-bookings tbody td {
        padding: 1.25rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-bookings tbody tr {
        transition: all 0.2s ease;
    }

    .table-bookings tbody tr:hover {
        background-color: #f8fafc;
    }

    .booking-code {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.8rem;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #667eea;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.9rem;
        font-family: 'Courier New', monospace;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .customer-details h6 {
        margin-bottom: 0.25rem;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .customer-details small {
        color: #64748b;
        font-size: 0.8rem;
    }

    .homestay-info strong {
        color: #1e293b;
        font-weight: 600;
    }

    .homestay-info small {
        color: #64748b;
        font-size: 0.85rem;
    }

    .date-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.7rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .date-badge.checkin {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #059669;
    }

    .date-badge.checkout {
        background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
        color: #dc2626;
    }

    .nights-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.8rem;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #2563eb;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }

    .price-display {
        font-size: 1.1rem;
        font-weight: 700;
        color: #667eea;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-badge.pending {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #d97706;
    }

    .status-badge.confirmed {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #2563eb;
    }

    .status-badge.checked_in {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #059669;
    }

    .status-badge.checked_out {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #667eea;
    }

    .status-badge.cancelled {
        background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
        color: #dc2626;
    }

    .btn-view {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2);
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        color: white;
    }

    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .empty-state-icon i {
        font-size: 3.5rem;
        color: #94a3b8;
    }

    .empty-state h5 {
        color: #475569;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #94a3b8;
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .bookings-header {
            padding: 1.5rem;
        }

        .filter-section {
            padding: 1rem;
        }

        .customer-info {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Header -->
<div class="bookings-header">
    <h2><i class="fas fa-calendar-check me-2"></i>Quản lý Bookings</h2>
    <p><i class="fas fa-clipboard-list me-2"></i>Quản lý và theo dõi tất cả đặt phòng trong hệ thống</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h6>Tổng Bookings</h6>
                    <h3><?php echo e($bookings->total()); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h6>Chờ xác nhận</h6>
                    <h3><?php echo e($bookings->where('booking_status', 'pending')->count()); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h6>Đã xác nhận</h6>
                    <h3><?php echo e($bookings->where('booking_status', 'confirmed')->count()); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-content">
                    <h6>Đang ở</h6>
                    <h3><?php echo e($bookings->where('booking_status', 'checked_in')->count()); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="card bookings-card">
    <div class="card-header">
        <h5>
            <i class="fas fa-list"></i>
            Danh sách Đặt phòng
        </h5>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <form action="<?php echo e(route('admin.bookings.index')); ?>" method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-search me-1"></i>Tìm kiếm
                    </label>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Mã booking, tên khách..." 
                           value="<?php echo e(request('search')); ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-filter me-1"></i>Trạng thái booking
                    </label>
                    <select name="booking_status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="pending" <?php echo e(request('booking_status') == 'pending' ? 'selected' : ''); ?>>Chờ xác nhận</option>
                        <option value="confirmed" <?php echo e(request('booking_status') == 'confirmed' ? 'selected' : ''); ?>>Đã xác nhận</option>
                        <option value="checked_in" <?php echo e(request('booking_status') == 'checked_in' ? 'selected' : ''); ?>>Đang ở</option>
                        <option value="checked_out" <?php echo e(request('booking_status') == 'checked_out' ? 'selected' : ''); ?>>Hoàn thành</option>
                        <option value="cancelled" <?php echo e(request('booking_status') == 'cancelled' ? 'selected' : ''); ?>>Đã hủy</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-money-bill me-1"></i>Thanh toán
                    </label>
                    <select name="payment_status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="pending" <?php echo e(request('payment_status') == 'pending' ? 'selected' : ''); ?>>Chưa TT</option>
                        <option value="deposit_paid" <?php echo e(request('payment_status') == 'deposit_paid' ? 'selected' : ''); ?>>Đã cọc</option>
                        <option value="fully_paid" <?php echo e(request('payment_status') == 'fully_paid' ? 'selected' : ''); ?>>Đã TT đủ</option>
                        <option value="refunded" <?php echo e(request('payment_status') == 'refunded' ? 'selected' : ''); ?>>Đã hoàn tiền</option>
                    </select>
                </div>

                <div class="col-md-3 align-self-end">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-filter flex-grow-1">
                            <i class="fas fa-filter me-2"></i>Lọc
                        </button>
                        <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-reset">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bookings">
                <thead>
                    <tr>
                        <th>Booking</th>
                        <th>Khách hàng</th>
                        <th>Homestay</th>
                        <th>Thời gian</th>
                        <th>Giá</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="booking-code">
                                <i class="fas fa-ticket-alt"></i>
                                <?php echo e($booking->booking_code); ?>

                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i><?php echo e($booking->created_at->format('d/m/Y H:i')); ?>

                                </small>
                            </div>
                        </td>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">
                                    <?php echo e(strtoupper(substr($booking->user->name, 0, 2))); ?>

                                </div>
                                <div class="customer-details">
                                    <h6 class="mb-0"><?php echo e($booking->user->name); ?></h6>
                                    <small class="d-block"><?php echo e($booking->user->email); ?></small>
                                    <small><?php echo e($booking->user->phone); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="homestay-info">
                                <strong class="d-block"><?php echo e($booking->room->homestay->name); ?></strong>
                                <small class="d-block">
                                    <i class="fas fa-bed me-1"></i><?php echo e($booking->room->roomType->name ?? 'N/A'); ?>

                                </small>
                                <small>
                                    <i class="fas fa-users me-1"></i><?php echo e($booking->guests); ?> khách
                                </small>
                            </div>
                        </td>
                        <td>
                            <div class="date-badge checkin">
                                <i class="fas fa-sign-in-alt"></i>
                                <?php echo e($booking->check_in->format('d/m/Y')); ?>

                            </div>
                            <div class="date-badge checkout mt-1">
                                <i class="fas fa-sign-out-alt"></i>
                                <?php echo e($booking->check_out->format('d/m/Y')); ?>

                            </div>
                            <div class="nights-badge">
                                <i class="fas fa-moon"></i>
                                <?php echo e($booking->getTotalNights()); ?> đêm
                            </div>
                        </td>
                        <td>
                            <div class="price-display">
                                <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?>đ
                            </div>
                            <?php if($booking->payment_method == '50_percent' && $booking->payment_status == 'deposit_paid'): ?>
                                <small class="text-muted d-block mt-1">
                                    Còn: <?php echo e(number_format($booking->getRemainingAmount(), 0, ',', '.')); ?>đ
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge <?php echo e($booking->booking_status); ?>">
                                <i class="fas fa-<?php echo e($booking->booking_status == 'pending' ? 'clock' : ($booking->booking_status == 'confirmed' ? 'check' : ($booking->booking_status == 'checked_in' ? 'user-check' : ($booking->booking_status == 'checked_out' ? 'check-double' : 'times')))); ?>"></i>
                                <?php echo e($booking->booking_status == 'pending' ? 'Chờ xác nhận' : ($booking->booking_status == 'confirmed' ? 'Đã xác nhận' : ($booking->booking_status == 'checked_in' ? 'Đang ở' : ($booking->booking_status == 'checked_out' ? 'Hoàn thành' : 'Đã hủy')))); ?>

                            </span>
                            <div class="mt-2">
                                <span class="status-badge <?php echo e($booking->payment_status); ?>">
                                    <i class="fas fa-<?php echo e($booking->payment_status == 'pending' ? 'hourglass-half' : ($booking->payment_status == 'deposit_paid' ? 'percentage' : 'check-circle')); ?>"></i>
                                    <?php echo e($booking->payment_status == 'pending' ? 'Chưa TT' : ($booking->payment_status == 'deposit_paid' ? 'Đã cọc' : ($booking->payment_status == 'refunded' ? 'Đã hoàn tiền' : ($booking->payment_status == 'fully_paid' ? 'Đã TT đủ' : 'Chưa xác định')))); ?>

                                </span>
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo e(route('admin.bookings.show', $booking->id)); ?>" 
                               class="btn btn-view btn-sm">
                                <i class="fas fa-eye me-1"></i>Chi tiết
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="border-0 p-0">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <h5>Chưa có booking nào</h5>
                                <p>Danh sách đặt phòng sẽ hiển thị ở đây</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($bookings->hasPages()): ?>
        <div class="border-top p-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted mb-0 small">
                        Hiển thị <?php echo e($bookings->firstItem()); ?> - <?php echo e($bookings->lastItem()); ?> 
                        trong tổng số <?php echo e($bookings->total()); ?> booking
                    </p>
                </div>
                <div class="col-md-6">
                    <nav class="d-flex justify-content-md-end mt-3 mt-md-0">
                        <?php echo e($bookings->links()); ?>

                    </nav>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>