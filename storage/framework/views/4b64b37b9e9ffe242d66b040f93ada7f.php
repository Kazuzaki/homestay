

<?php $__env->startSection('title', 'Chỉnh sửa Tag'); ?>
<?php $__env->startSection('page-title', 'Chỉnh sửa Tag'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .page-header .tag-preview {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 0.5rem;
        backdrop-filter: blur(10px);
    }

    .form-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .form-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.5rem;
    }

    .form-card .card-header h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-card .card-body {
        padding: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .form-label .required {
        color: #ef4444;
        margin-left: 0.25rem;
    }

    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .invalid-feedback {
        font-size: 0.85rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .usage-alert {
        border: none;
        border-radius: 12px;
        padding: 1.25rem;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-left: 4px solid #3b82f6;
        margin-bottom: 1.5rem;
    }

    .usage-alert .alert-icon {
        width: 48px;
        height: 48px;
        background: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #3b82f6;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .usage-alert .alert-content h6 {
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }

    .usage-alert .alert-content p {
        color: #1e40af;
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .usage-alert .usage-count {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.8rem;
        background: white;
        color: #3b82f6;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }

    .btn-update {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-cancel {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
        color: #475569;
    }

    .info-card {
        border: none;
        border-radius: 16px;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        box-shadow: 0 2px 12px rgba(245, 158, 11, 0.08);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .info-card .card-body {
        padding: 1.5rem;
    }

    .info-card .info-icon {
        width: 48px;
        height: 48px;
        background: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #f59e0b;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .info-card h6 {
        font-weight: 700;
        color: #92400e;
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }

    .info-card ul {
        color: #92400e;
        margin-bottom: 0;
        padding-left: 1.25rem;
    }

    .info-card ul li {
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .info-card ul li:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .form-card .card-body {
            padding: 1.5rem;
        }

        .btn-update, .btn-cancel {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .usage-alert .alert-icon,
        .info-card .info-icon {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2><i class="fas fa-edit me-2"></i>Chỉnh sửa Tag</h2>
        <div class="tag-preview">
            <i class="fas fa-tag"></i>
            <span><?php echo e($tag->name); ?></span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Form Column -->
    <div class="col-lg-7">
        <div class="card form-card">
            <div class="card-header">
                <h5><i class="fas fa-edit me-2"></i>Thông tin Tag</h5>
            </div>
            <div class="card-body">
                <!-- Usage Alert -->
                <div class="usage-alert">
                    <div class="d-flex align-items-start">
                        <div class="alert-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="alert-content flex-grow-1">
                            <h6>Tag đang được sử dụng</h6>
                            <p>Tag này hiện đang được gắn cho các homestay trong hệ thống</p>
                            <div class="usage-count">
                                <i class="fas fa-home"></i>
                                <span><?php echo e($tag->homestays->count()); ?></span>
                                <span>homestay<?php echo e($tag->homestays->count() != 1 ? 's' : ''); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="<?php echo e(route('admin.tags.update', $tag->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            Tên Tag <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('name', $tag->name)); ?>" 
                               placeholder="Nhập tên tag"
                               required
                               autofocus>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-save me-2"></i>Cập nhật Tag
                        </button>
                        <a href="<?php echo e(route('admin.tags.index')); ?>" class="btn btn-cancel">
                            <i class="fas fa-times me-2"></i>Hủy bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Info Column -->
    <div class="col-lg-5">
        <div class="card info-card">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <div class="info-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6>Lưu ý khi chỉnh sửa</h6>
                        <ul>
                            <li>Thay đổi tên tag sẽ <strong>ảnh hưởng đến tất cả</strong> homestay đang sử dụng tag này</li>
                            <li>Tên tag nên <strong>ngắn gọn</strong> và <strong>dễ hiểu</strong> (2-4 từ)</li>
                            <li>Nếu muốn tạo tag mới, hãy <strong>thêm tag mới</strong> thay vì sửa tag hiện tại</li>
                            <li>Kiểm tra kỹ trước khi lưu để đảm bảo tag vẫn <strong>có ý nghĩa</strong> với các homestay đang sử dụng</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php if($tag->homestays->count() > 0): ?>
        <div class="card form-card">
            <div class="card-header">
                <h5><i class="fas fa-home me-2"></i>Homestays sử dụng tag này</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                    <?php $__currentLoopData = $tag->homestays->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $homestay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="list-group-item px-0 border-0 border-bottom py-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-building text-primary"></i>
                            <span class="text-truncate"><?php echo e($homestay->name); ?></span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($tag->homestays->count() > 10): ?>
                    <div class="list-group-item px-0 border-0 py-2 text-muted text-center small">
                        <i class="fas fa-ellipsis-h"></i>
                        Và <?php echo e($tag->homestays->count() - 10); ?> homestay khác
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/tags/edit.blade.php ENDPATH**/ ?>