

<?php $__env->startSection('title', 'Dashboard - Admin'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Custom Dashboard Styles */
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .dashboard-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .dashboard-header p {
        opacity: 0.95;
        font-size: 0.95rem;
    }

    /* Enhanced Stats Cards */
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
        flex-shrink: 0;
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
        line-height: 1;
    }

    .stat-trend {
        font-size: 0.75rem;
        margin-top: 0.5rem;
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

    /* Enhanced Chart Cards */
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

    .chart-card .card-header h5 i {
        color: #667eea;
    }

    .chart-card .card-body {
        padding: 1.5rem;
    }

    /* Enhanced Table */
    .booking-table-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .booking-table-card .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border: none;
    }

    .booking-table-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-responsive {
        border-radius: 0 0 16px 16px;
    }

    .table-hover thead {
        background: #f8fafc;
    }

    .table-hover thead th {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: #64748b;
        padding: 1rem 1.25rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-hover tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-hover tbody tr {
        transition: all 0.2s ease;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        padding: 0.4rem 0.75rem;
        font-weight: 600;
        font-size: 0.75rem;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    code {
        background: #f1f5f9;
        color: #667eea;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .btn-sm {
        padding: 0.4rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-outline-primary:hover {
        transform: scale(1.05);
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #94a3b8;
        font-size: 0.95rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-card .card-body {
            padding: 1.25rem;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            font-size: 1.5rem;
        }

        .stat-content h3 {
            font-size: 1.5rem;
        }

        .dashboard-header {
            padding: 1.5rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Dashboard Header -->
<div class="dashboard-header">
    <h2><i class="fas fa-chart-line me-2"></i>Tổng quan hệ thống</h2>
    <p><i class="far fa-calendar-alt me-2"></i><?php echo e(now()->format('l, d F Y')); ?> | Chào mừng quay trở lại!</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-content flex-grow-1">
                        <h6 class="mb-0">Tổng Homestay</h6>
                        <h3><?php echo e($stats['total_homestays'] ?? 0); ?></h3>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12% so với tháng trước</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content flex-grow-1">
                        <h6 class="mb-0">Đặt phòng hôm nay</h6>
                        <h3><?php echo e($stats['today_bookings'] ?? 0); ?></h3>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+8% so với hôm qua</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content flex-grow-1">
                        <h6 class="mb-0">Tổng Khách hàng</h6>
                        <h3><?php echo e($stats['total_users'] ?? 0); ?></h3>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+24% tăng trưởng</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card danger">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content flex-grow-1">
                        <h6 class="mb-0">Doanh thu tháng</h6>
                        <h3><?php echo e(number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.')); ?>đ</h3>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+18% so với tháng trước</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card chart-card">
            <div class="card-header">
                <h5><i class="fas fa-chart-line"></i> Biểu đồ doanh thu 30 ngày qua</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card chart-card">
            <div class="card-header">
                <h5><i class="fas fa-chart-pie"></i> Trạng thái đặt phòng</h5>
            </div>
            <div class="card-body">
                <canvas id="bookingStatusChart"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">Tổng đặt phòng:</small>
                        <strong><?php echo e(array_sum($bookingStatusData ?? [0,0,0,0,0])); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card booking-table-card">
    <div class="card-header">
        <h5><i class="fas fa-history"></i> Đặt phòng gần đây</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Mã đặt phòng</th>
                        <th>Khách hàng</th>
                        <th>Homestay</th>
                        <th>Check-in</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentBookings ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($booking->booking_code); ?></code></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.75rem; font-weight: 600;">
                                    <?php echo e(strtoupper(substr($booking->user->name, 0, 2))); ?>

                                </div>
                                <span><?php echo e($booking->user->name); ?></span>
                            </div>
                        </td>
                        <td><?php echo e($booking->room->homestay->name); ?></td>
                        <td><i class="far fa-calendar me-1"></i><?php echo e($booking->check_in->format('d/m/Y')); ?></td>
                        <td><strong><?php echo e(number_format($booking->total_price, 0, ',', '.')); ?>đ</strong></td>
                        <td>
                            <?php switch($booking->booking_status):
                                case ('pending'): ?>
                                    <span class="badge bg-warning">Chờ xác nhận</span>
                                    <?php break; ?>
                                <?php case ('confirmed'): ?>
                                    <span class="badge bg-info">Đã xác nhận</span>
                                    <?php break; ?>
                                <?php case ('checked_in'): ?>
                                    <span class="badge bg-success">Đang ở</span>
                                    <?php break; ?>
                                <?php case ('checked_out'): ?>
                                    <span class="badge bg-primary">Hoàn thành</span>
                                    <?php break; ?>
                                <?php case ('cancelled'): ?>
                                    <span class="badge bg-danger">Đã hủy</span>
                                    <?php break; ?>
                            <?php endswitch; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo e(route('admin.bookings.show', $booking->id)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="border-0">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p class="mb-0">Chưa có đặt phòng nào trong hệ thống</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Revenue Chart - Enhanced
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const gradient = revenueCtx.createLinearGradient(0, 0, 0, 300);
gradient.addColorStop(0, 'rgba(102, 126, 234, 0.2)');
gradient.addColorStop(1, 'rgba(102, 126, 234, 0)');

new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($revenueChartData['labels'] ?? []); ?>,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: <?php echo json_encode($revenueChartData['data'] ?? []); ?>,
            borderColor: '#667eea',
            backgroundColor: gradient,
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#667eea',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointHoverRadius: 6,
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

// Booking Status Chart - Enhanced
const bookingStatusCtx = document.getElementById('bookingStatusChart').getContext('2d');
new Chart(bookingStatusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Chờ xác nhận', 'Đã xác nhận', 'Đang ở', 'Hoàn thành', 'Đã hủy'],
        datasets: [{
            data: <?php echo json_encode($bookingStatusData ?? [10, 20, 5, 30, 3]); ?>,
            backgroundColor: [
                '#f59e0b',
                '#3b82f6',
                '#10b981',
                '#667eea',
                '#ef4444'
            ],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 12,
                    boxHeight: 12,
                    borderRadius: 6,
                    useBorderRadius: true,
                    padding: 12,
                    font: {
                        size: 11,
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
                }
            }
        },
        cutout: '65%'
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>