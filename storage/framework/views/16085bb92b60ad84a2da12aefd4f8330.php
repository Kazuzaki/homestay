

<?php $__env->startSection('title', 'Chi tiết User'); ?>
<?php $__env->startSection('page-title', 'Chi tiết User'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .profile-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 2rem;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 20px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #667eea;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        flex-shrink: 0;
    }

    .profile-info h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .profile-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        opacity: 0.95;
    }

    .profile-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .info-cards-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .info-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .info-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }

    .info-card .card-header h5 {
        font-size: 1rem;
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

    .info-item {
        display: flex;
        align-items: start;
        padding: 1rem;
        margin-bottom: 0.75rem;
        background: #f8fafc;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .info-item:hover {
        background: #f1f5f9;
        transform: translateX(4px);
    }

    .info-item:last-child {
        margin-bottom: 0;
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

    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .role-badge.admin {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.2);
    }

    .role-badge.customer {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2);
    }

    .stats-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .stats-card .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border: none;
    }

    .stats-card .card-header h5 {
        font-weight: 700;
        margin-bottom: 0;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .stats-card .card-body {
        padding: 2rem 1.5rem;
    }

    .stat-item {
        text-align: center;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
        margin: 0 auto 1rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
        color: white;
    }

    .btn-back {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .btn-back:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
        color: #475569;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
        color: white;
    }

    @media (max-width: 768px) {
        .profile-header {
            padding: 2rem 1.5rem;
        }

        .profile-content {
            flex-direction: column;
            text-align: center;
        }

        .profile-meta {
            justify-content: center;
        }

        .info-cards-row {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Profile Header -->
<div class="profile-header">
    <div class="profile-content">
        <div class="profile-avatar">
            <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

        </div>
        <div class="profile-info">
            <h2><?php echo e($user->name); ?></h2>
            <div class="profile-meta">
                <div class="profile-meta-item">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo e($user->email); ?></span>
                </div>
                <div class="profile-meta-item">
                    <i class="fas fa-phone"></i>
                    <span><?php echo e($user->phone ?? 'Chưa cập nhật'); ?></span>
                </div>
                <div class="profile-meta-item">
                    <span class="role-badge <?php echo e($user->role); ?>">
                        <i class="fas fa-<?php echo e($user->role == 'admin' ? 'user-shield' : 'user'); ?>"></i>
                        <?php echo e($user->role); ?>

                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="info-cards-row">
    <!-- Personal Info -->
    <div class="card info-card">
        <div class="card-header">
            <h5>
                <i class="fas fa-user-circle"></i>
                Thông tin cá nhân
            </h5>
        </div>
        <div class="card-body">
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Họ và tên</div>
                    <div class="info-value"><?php echo e($user->name); ?></div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo e($user->email); ?></div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Điện thoại</div>
                    <div class="info-value"><?php echo e($user->phone ?? 'Chưa cập nhật'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Info -->
    <div class="card info-card">
        <div class="card-header">
            <h5>
                <i class="fas fa-shield-alt"></i>
                Thông tin tài khoản
            </h5>
        </div>
        <div class="card-body">
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Vai trò</div>
                    <div class="info-value">
                        <span class="role-badge <?php echo e($user->role); ?>">
                            <i class="fas fa-<?php echo e($user->role == 'admin' ? 'user-shield' : 'user'); ?>"></i>
                            <?php echo e($user->role); ?>

                        </span>
                    </div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Ngày tạo</div>
                    <div class="info-value"><?php echo e($user->created_at->format('d/m/Y H:i')); ?></div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Cập nhật lần cuối</div>
                    <div class="info-value"><?php echo e($user->updated_at->format('d/m/Y H:i')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="card stats-card">
    <div class="card-header">
        <h5>
            <i class="fas fa-chart-bar"></i>
            Thống kê hoạt động
        </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-value"><?php echo e($user->bookings()->count()); ?></div>
                    <div class="stat-label">Tổng Bookings</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-value"><?php echo e(number_format($user->bookings()->sum('total_price'), 0, ',', '.')); ?>đ</div>
                    <div class="stat-label">Tổng Chi Tiêu</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value"><?php echo e($user->created_at->diffForHumans()); ?></div>
                    <div class="stat-label">Thành Viên</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="action-buttons mt-4">
    <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" class="btn btn-edit">
        <i class="fas fa-edit me-2"></i>Chỉnh sửa
    </a>
    <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-back">
        <i class="fas fa-arrow-left me-2"></i>Quay lại
    </a>
    <?php if($user->id !== auth()->id()): ?>
    <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('⚠️ Xác nhận xóa user này?\n\nHành động này không thể hoàn tác!')">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-delete">
            <i class="fas fa-trash-alt me-2"></i>Xóa User
        </button>
    </form>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/users/show.blade.php ENDPATH**/ ?>