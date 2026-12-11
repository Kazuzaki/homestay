

<?php $__env->startSection('title', 'Báo cáo & Thống kê'); ?>
<?php $__env->startSection('page-title', 'Báo cáo & Thống kê'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .reports-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .reports-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .reports-header p {
        opacity: 0.95;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    /* Filter Card */
    .filter-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .filter-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }

    .filter-card .card-header h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-card .card-body {
        padding: 1.5rem;
    }

    .period-tabs {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .period-tab {
        padding: 0.6rem 1.2rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: white;
        color: #64748b;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .period-tab:hover {
        border-color: #667eea;
        color: #667eea;
        background: #f8fafc;
    }

    .period-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .date-inputs {
        display: none;
    }

    .date-inputs.active {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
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

    .btn-apply {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-apply:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-export {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        font-size: 0.9rem;
    }

    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        color: white;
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

    .stat-card.success {
        --card-color-1: #10b981;
        --card-color-2: #059669;
    }

    .stat-card.warning {
        --card-color-1: #f59e0b;
        --card-color-2: #d97706;
    }

    .stat-card.danger {
        --card-color-1: #ef4444;
        --card-color-2: #dc2626;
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
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stat-trend {
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .stat-trend.up {
        color: #10b981;
    }

    .stat-trend.down {
        color: #ef4444;
    }

    /* Chart Card */
    .chart-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        height: 100%;
    }

    .chart-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chart-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .chart-card .card-body {
        padding: 1.5rem;
    }

    /* Top List */
    .top-list-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        height: 100%;
    }

    .top-list-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }

    .top-list-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .top-list-card .card-body {
        padding: 1rem;
        max-height: 400px;
        overflow-y: auto;
    }

    .top-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        margin-bottom: 0.75rem;
        background: #f8fafc;
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .top-item:hover {
        background: #f1f5f9;
        transform: translateX(4px);
    }

    .top-item:last-child {
        margin-bottom: 0;
    }

    .top-item-rank {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .top-item-rank.rank-1 {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
    }

    .top-item-rank.rank-2 {
        background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        color: white;
    }

    .top-item-rank.rank-3 {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
        color: white;
    }

    .top-item-rank.rank-other {
        background: #e2e8f0;
        color: #64748b;
    }

    .top-item-info {
        flex-grow: 1;
    }

    .top-item-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
        font-size: 0.95rem;
    }

    .top-item-meta {
        font-size: 0.8rem;
        color: #64748b;
    }

    .top-item-value {
        text-align: right;
    }

    .top-item-amount {
        font-weight: 700;
        color: #667eea;
        font-size: 1rem;
    }

    .top-item-count {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    /* Export Section */
    .export-section {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    /* Table Homestay Revenue */
    .table-homestay {
        margin-bottom: 0;
    }

    .table-homestay thead th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        color: #1e293b;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
        white-space: nowrap;
    }

    .table-homestay tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
    }

    .table-homestay tbody tr {
        transition: all 0.2s ease;
    }

    .table-homestay tbody tr:hover {
        background: #f8fafc;
    }

    .homestay-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .homestay-address {
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .badge-stat {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .badge-revenue {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .badge-bookings {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .badge-average {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .badge-customers {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }

    @media (max-width: 768px) {
        .reports-header {
            padding: 1.5rem;
        }

        .period-tabs {
            flex-direction: column;
        }

        .period-tab {
            width: 100%;
            text-align: center;
        }

        .date-inputs.active {
            flex-direction: column;
        }

        .export-section {
            flex-direction: column;
        }

        .btn-export {
            width: 100%;
        }

        .table-homestay {
            font-size: 0.85rem;
        }

        .table-homestay thead th,
        .table-homestay tbody td {
            padding: 0.75rem 0.5rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Header -->
<div class="reports-header">
    <h2><i class="fas fa-chart-bar me-2"></i>Báo cáo & Thống kê</h2>
    <p><i class="fas fa-calendar-alt me-2"></i>Phân tích chi tiết doanh thu và hoạt động kinh doanh</p>
</div>

<!-- Filter Card -->
<div class="card filter-card">
    <div class="card-header">
        <h5><i class="fas fa-filter"></i>Bộ lọc báo cáo</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.reports.index')); ?>" id="filterForm">
            <input type="hidden" name="period" id="periodInput" value="<?php echo e(request('period', 'this_month')); ?>">
            
            <div class="period-tabs">
                <button type="button" class="period-tab <?php echo e(request('period') == 'today' ? 'active' : ''); ?>" data-period="today">
                    <i class="fas fa-calendar-day me-1"></i>Hôm nay
                </button>
                <button type="button" class="period-tab <?php echo e(request('period') == 'yesterday' ? 'active' : ''); ?>" data-period="yesterday">
                    <i class="fas fa-calendar-day me-1"></i>Hôm qua
                </button>
                <button type="button" class="period-tab <?php echo e(request('period') == 'this_week' ? 'active' : ''); ?>" data-period="this_week">
                    <i class="fas fa-calendar-week me-1"></i>Tuần này
                </button>
                <button type="button" class="period-tab <?php echo e(request('period') == 'last_week' ? 'active' : ''); ?>" data-period="last_week">
                    <i class="fas fa-calendar-week me-1"></i>Tuần trước
                </button>
                <button type="button" class="period-tab <?php echo e(!request('period') || request('period') == 'this_month' ? 'active' : ''); ?>" data-period="this_month">
                    <i class="fas fa-calendar-alt me-1"></i>Tháng này
                </button>
                <button type="button" class="period-tab <?php echo e(request('period') == 'last_month' ? 'active' : ''); ?>" data-period="last_month">
                    <i class="fas fa-calendar-alt me-1"></i>Tháng trước
                </button>
                <button type="button" class="period-tab <?php echo e(request('period') == 'this_year' ? 'active' : ''); ?>" data-period="this_year">
                    <i class="fas fa-calendar me-1"></i>Năm nay
                </button>
                <button type="button" class="period-tab <?php echo e(request('period') == 'custom' ? 'active' : ''); ?>" data-period="custom">
                    <i class="fas fa-calendar-plus me-1"></i>Tùy chỉnh
                </button>
            </div>

            <div class="date-inputs <?php echo e(request('period') == 'custom' ? 'active' : ''); ?>" id="customDateInputs">
                <div class="flex-grow-1">
                    <label class="form-label">Từ ngày</label>
                    <input type="date" name="from_date" class="form-control" 
                           value="<?php echo e(request('from_date', now()->startOfMonth()->format('Y-m-d'))); ?>">
                </div>
                <div class="flex-grow-1">
                    <label class="form-label">Đến ngày</label>
                    <input type="date" name="to_date" class="form-control" 
                           value="<?php echo e(request('to_date', now()->format('Y-m-d'))); ?>">
                </div>
                <div class="align-self-end">
                    <button type="submit" class="btn btn-apply">
                        <i class="fas fa-search me-2"></i>Áp dụng
                    </button>
                </div>
            </div>
        </form>

        <div class="export-section mt-3">
            <a href="<?php echo e(route('admin.reports.export.revenue', request()->all())); ?>" class="btn btn-export">
                <i class="fas fa-file-excel me-2"></i>Xuất báo cáo doanh thu
            </a>
            <a href="<?php echo e(route('admin.reports.export.bookings', request()->all())); ?>" class="btn btn-export">
                <i class="fas fa-file-excel me-2"></i>Xuất báo cáo đặt phòng
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-content">
                    <h6>Tổng doanh thu</h6>
                    <h3><?php echo e(number_format($report['total_revenue'], 0, ',', '.')); ?>đ</h3>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+12% so với kỳ trước</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h6>Tổng đặt phòng</h6>
                    <h3><?php echo e(number_format($report['total_bookings'])); ?></h3>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+8% so với kỳ trước</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stat-content">
                    <h6>Khách hàng mới</h6>
                    <h3><?php echo e(number_format($report['new_customers'])); ?></h3>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+24% tăng trưởng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card danger">
            <div class="card-body">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <h6>Trung bình/booking</h6>
                    <h3><?php echo e(number_format($report['average_booking'], 0, ',', '.')); ?>đ</h3>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+5% so với kỳ trước</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card chart-card">
            <div class="card-header">
                <h5><i class="fas fa-chart-area"></i>Biểu đồ doanh thu theo thời gian</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card top-list-card">
            <div class="card-header">
                <h5><i class="fas fa-trophy"></i>Top Homestays</h5>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $topHomestays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="top-item">
                    <div class="top-item-rank <?php echo e($index === 0 ? 'rank-1' : ($index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : 'rank-other'))); ?>">
                        <?php echo e($index + 1); ?>

                    </div>
                    <div class="top-item-info">
                        <div class="top-item-name"><?php echo e($item->homestay_name); ?></div>
                        <div class="top-item-meta"><?php echo e($item->bookings_count); ?> đặt phòng</div>
                    </div>
                    <div class="top-item-value">
                        <div class="top-item-amount"><?php echo e(number_format($item->revenue, 0, ',', '.')); ?>đ</div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                    <p>Chưa có dữ liệu</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Homestay Revenue Table -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card chart-card">
            <div class="card-header">
                <h5><i class="fas fa-home"></i>Thống kê doanh thu theo Homestay</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-homestay">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Homestay</th>
                                <th class="text-center">Số booking</th>
                                <th class="text-end">Doanh thu</th>
                                <th class="text-end">TB/Booking</th>
                                <th class="text-center">Khách hàng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $homestayRevenue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>
                                <td>
                                    <div class="homestay-name"><?php echo e($item->name); ?></div>
                                    <div class="homestay-address">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo e(Str::limit($item->address, 50)); ?>

                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge-stat badge-bookings">
                                        <i class="fas fa-calendar-check"></i>
                                        <?php echo e(number_format($item->total_bookings)); ?>

                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="badge-stat badge-revenue">
                                        <i class="fas fa-dollar-sign"></i>
                                        <?php echo e(number_format($item->total_revenue, 0, ',', '.')); ?>đ
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="badge-stat badge-average">
                                        <i class="fas fa-chart-line"></i>
                                        <?php echo e(number_format($item->average_booking, 0, ',', '.')); ?>đ
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge-stat badge-customers">
                                        <i class="fas fa-users"></i>
                                        <?php echo e(number_format($item->unique_customers)); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                    <p>Chưa có dữ liệu</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <?php if($homestayRevenue->isNotEmpty()): ?>
                        <tfoot>
                            <tr style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); font-weight: 700;">
                                <td colspan="2" class="text-end" style="padding: 1rem;">TỔNG CỘNG:</td>
                                <td class="text-center">
                                    <span class="badge-stat badge-bookings">
                                        <i class="fas fa-calendar-check"></i>
                                        <?php echo e(number_format($homestayRevenue->sum('total_bookings'))); ?>

                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="badge-stat badge-revenue">
                                        <i class="fas fa-dollar-sign"></i>
                                        <?php echo e(number_format($homestayRevenue->sum('total_revenue'), 0, ',', '.')); ?>đ
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="badge-stat badge-average">
                                        <i class="fas fa-chart-line"></i>
                                        <?php echo e(number_format($homestayRevenue->avg('average_booking'), 0, ',', '.')); ?>đ
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge-stat badge-customers">
                                        <i class="fas fa-users"></i>
                                        <?php echo e(number_format($homestayRevenue->sum('unique_customers'))); ?>

                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Customers -->
<div class="row g-4">
    <div class="col-12">
        <div class="card top-list-card">
            <div class="card-header">
                <h5><i class="fas fa-users"></i>Top Khách hàng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php $__empty_1 = true; $__currentLoopData = $topCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="top-item">
                            <div class="top-item-rank <?php echo e($index === 0 ? 'rank-1' : ($index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : 'rank-other'))); ?>">
                                <?php echo e($index + 1); ?>

                            </div>
                            <div class="top-item-info">
                                <div class="top-item-name"><?php echo e($customer->name); ?></div>
                                <div class="top-item-meta"><?php echo e($customer->email); ?></div>
                            </div>
                            <div class="top-item-value">
                                <div class="top-item-amount"><?php echo e(number_format($customer->total_spent, 0, ',', '.')); ?>đ</div>
                                <div class="top-item-count"><?php echo e($customer->bookings_count); ?> đặt phòng</div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12 text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                        <p>Chưa có dữ liệu</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Period filter
document.querySelectorAll('.period-tab').forEach(tab => {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        
        const period = this.dataset.period;
        const customInputs = document.getElementById('customDateInputs');
        const periodInput = document.getElementById('periodInput');
        
        if (period === 'custom') {
            // Remove active from all tabs
            document.querySelectorAll('.period-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            customInputs.classList.add('active');
            periodInput.value = 'custom';
        } else {
            // Auto redirect với period parameter
            window.location.href = '<?php echo e(route('admin.reports.index')); ?>?period=' + period;
        }
    });
});

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const gradient = revenueCtx.createLinearGradient(0, 0, 0, 300);
gradient.addColorStop(0, 'rgba(102, 126, 234, 0.3)');
gradient.addColorStop(1, 'rgba(102, 126, 234, 0)');

new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chartData['labels']); ?>,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: <?php echo json_encode($chartData['data']); ?>,
            borderColor: '#667eea',
            backgroundColor: gradient,
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 5,
            pointBackgroundColor: '#667eea',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointHoverRadius: 7,
            pointHoverBackgroundColor: '#667eea',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'end',
                labels: {
                    boxWidth: 12,
                    boxHeight: 12,
                    borderRadius: 6,
                    useBorderRadius: true,
                    padding: 15,
                    font: {
                        size: 12,
                        weight: 600
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                borderRadius: 8,
                titleFont: {
                    size: 13,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                callbacks: {
                    label: function(context) {
                        return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + 'đ';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    font: {
                        size: 11
                    },
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', { notation: 'compact' }).format(value);
                    }
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>