

<?php $__env->startSection('title', 'Quản lý Users'); ?>
<?php $__env->startSection('page-title', 'Quản lý Users'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .users-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .users-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .users-header p {
        opacity: 0.95;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .users-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .users-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.5rem;
    }

    .users-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-add-user {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-add-user:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .table-users {
        margin-bottom: 0;
    }

    .table-users thead {
        background: #f8fafc;
    }

    .table-users thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: #64748b;
        padding: 1rem 1.25rem;
        border-bottom: 2px solid #e2e8f0;
        border-top: none;
    }

    .table-users tbody td {
        padding: 1.25rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-users tbody tr {
        transition: all 0.2s ease;
    }

    .table-users tbody tr:hover {
        background-color: #f8fafc;
        transform: scale(1.01);
    }

    .user-avatar {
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
        margin-right: 0.75rem;
        flex-shrink: 0;
    }

    .user-info {
        display: flex;
        align-items: center;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .user-email {
        font-size: 0.85rem;
        color: #64748b;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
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

    .booking-count {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.8rem;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        color: #0284c7;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.85rem;
    }

    .btn-view {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2);
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        color: white;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.2);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        color: white;
    }

    .id-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 0.5rem;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #667eea;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.9rem;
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
        margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
        .users-header {
            padding: 1.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-action {
            width: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Header -->
<div class="users-header">
    <h2><i class="fas fa-users me-2"></i>Quản lý Users</h2>
    <p><i class="fas fa-user-shield me-2"></i>Quản lý tài khoản người dùng và phân quyền</p>
</div>

<!-- Users List Card -->
<div class="card users-card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5>
                <i class="fas fa-list"></i>
                Danh sách Users (<?php echo e($users->total()); ?>)
            </h5>
            <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-add-user">
                <i class="fas fa-plus me-2"></i>Thêm User
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-users">
                <thead>
                    <tr>
                        <th width="8%">ID</th>
                        <th width="25%">Người dùng</th>
                        <th width="15%">Điện thoại</th>
                        <th width="12%">Role</th>
                        <th width="12%">Bookings</th>
                        <th width="12%">Ngày tạo</th>
                        <th width="16%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <span class="id-badge">#<?php echo e($user->id); ?></span>
                        </td>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">
                                    <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                                </div>
                                <div class="user-details">
                                    <span class="user-name"><?php echo e($user->name); ?></span>
                                    <span class="user-email"><?php echo e($user->email); ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <i class="fas fa-phone text-muted me-2"></i><?php echo e($user->phone ?? 'N/A'); ?>

                        </td>
                        <td>
                            <span class="role-badge <?php echo e($user->role); ?>">
                                <i class="fas fa-<?php echo e($user->role == 'admin' ? 'user-shield' : 'user'); ?>"></i>
                                <?php echo e($user->role); ?>

                            </span>
                        </td>
                        <td>
                            <span class="booking-count">
                                <i class="fas fa-calendar-check"></i>
                                <?php echo e($user->bookings_count); ?>

                            </span>
                        </td>
                        <td>
                            <i class="far fa-calendar text-muted me-2"></i><?php echo e($user->created_at->format('d/m/Y')); ?>

                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo e(route('admin.users.show', $user->id)); ?>" 
                                   class="btn btn-action btn-view"
                                   title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" 
                                   class="btn btn-action btn-edit"
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if($user->id !== auth()->id()): ?>
                                <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('⚠️ Xác nhận xóa user này?\n\nUser: <?php echo e($user->name); ?>\nSố bookings: <?php echo e($user->bookings_count); ?>\n\nHành động này không thể hoàn tác!')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="btn btn-action btn-delete"
                                            title="Xóa">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="border-0 p-0">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5>Chưa có user nào</h5>
                                <p>Hãy tạo user đầu tiên để bắt đầu quản lý hệ thống</p>
                                <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-add-user">
                                    <i class="fas fa-plus me-2"></i>Tạo User Đầu Tiên
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($users->hasPages()): ?>
        <div class="px-4 pb-4">
            <?php echo e($users->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/users/index.blade.php ENDPATH**/ ?>