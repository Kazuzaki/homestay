

<?php $__env->startSection('title', 'Quản lý Tags'); ?>
<?php $__env->startSection('page-title', 'Quản lý Tags'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .tags-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .tags-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .tags-header p {
        opacity: 0.95;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .tags-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .tags-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.5rem;
    }

    .tags-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-add-tag {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-add-tag:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    }

    .table-tags {
        margin-bottom: 0;
    }

    .table-tags thead {
        background: #f8fafc;
    }

    .table-tags thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: #64748b;
        padding: 1rem 1.25rem;
        border-bottom: 2px solid #e2e8f0;
        border-top: none;
    }

    .table-tags tbody td {
        padding: 1.25rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-tags tbody tr {
        transition: all 0.2s ease;
    }

    .table-tags tbody tr:hover {
        background-color: #f8fafc;
        transform: scale(1.01);
    }

    .tag-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        font-size: 0.95rem;
        font-weight: 600;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
    }

    .count-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 8px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.2);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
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

    .id-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #667eea;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .pagination {
        margin-top: 1.5rem;
    }

    .pagination .page-link {
        border: none;
        border-radius: 8px;
        margin: 0 0.25rem;
        color: #667eea;
        font-weight: 600;
        padding: 0.5rem 1rem;
    }

    .pagination .page-link:hover {
        background: #f1f5f9;
        color: #667eea;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }

    @media (max-width: 768px) {
        .tags-header {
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
<div class="tags-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-tags me-2"></i>Quản lý Tags</h2>
            <p><i class="fas fa-info-circle me-2"></i>Quản lý các tags để phân loại homestay</p>
        </div>
        <a href="<?php echo e(route('admin.tags.create')); ?>" class="btn btn-light btn-add-tag">
            <i class="fas fa-plus me-2"></i>Thêm Tag Mới
        </a>
    </div>
</div>

<!-- Tags List Card -->
<div class="card tags-card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-list me-2"></i>Danh sách Tags (<?php echo e($tags->total()); ?>)</h5>
            <div class="d-flex align-items-center gap-2">
                <small class="text-muted">
                    <i class="fas fa-layer-group me-1"></i>
                    Tổng: <strong><?php echo e($tags->total()); ?></strong> tags
                </small>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-tags">
                <thead>
                    <tr>
                        <th width="8%">ID</th>
                        <th width="35%">Tên Tag</th>
                        <th width="20%">Homestays</th>
                        <th width="20%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <span class="id-badge">#<?php echo e($tag->id); ?></span>
                        </td>
                        <td>
                            <span class="tag-badge">
                                <i class="fas fa-tag"></i>
                                <?php echo e($tag->name); ?>

                            </span>
                        </td>
                        <td>
                            <span class="count-badge">
                                <i class="fas fa-home"></i>
                                <?php echo e($tag->homestays_count); ?> homestay<?php echo e($tag->homestays_count != 1 ? 's' : ''); ?>

                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo e(route('admin.tags.edit', $tag->id)); ?>" 
                                   class="btn btn-action btn-edit"
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                    <span class="d-none d-md-inline">Sửa</span>
                                </a>
                                <form action="<?php echo e(route('admin.tags.destroy', $tag->id)); ?>" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('⚠️ Xác nhận xóa tag này?\n\nTag sẽ bị gỡ khỏi <?php echo e($tag->homestays_count); ?> homestay(s).\nHành động này không thể hoàn tác!')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="btn btn-action btn-delete"
                                            title="Xóa">
                                        <i class="fas fa-trash-alt"></i>
                                        <span class="d-none d-md-inline">Xóa</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="border-0 p-0">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <h5>Chưa có tag nào</h5>
                                <p>Hãy tạo tag đầu tiên để bắt đầu phân loại homestay của bạn</p>
                                <a href="<?php echo e(route('admin.tags.create')); ?>" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Tạo Tag Đầu Tiên
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($tags->hasPages()): ?>
        <div class="px-4 pb-4">
            <?php echo e($tags->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/tags/index.blade.php ENDPATH**/ ?>