

<?php $__env->startSection('title', 'Thêm Tag'); ?>
<?php $__env->startSection('page-title', 'Thêm Tag Mới'); ?>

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

    .page-header p {
        opacity: 0.95;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin-bottom: 0.5rem;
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

    .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.6);
    }

    .form-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .form-card:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.12);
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
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label .required {
        color: #ef4444;
        font-size: 1.1rem;
    }

    .form-label .label-icon {
        color: #667eea;
        font-size: 0.85rem;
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
        transform: translateY(-1px);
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
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .form-hint {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #64748b;
        padding: 0.75rem 1rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 8px;
        border-left: 3px solid #667eea;
    }

    .form-hint i {
        color: #667eea;
        margin-top: 0.15rem;
        font-size: 0.9rem;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-submit:active {
        transform: translateY(0);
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
        transform: translateY(-1px);
    }

    .guide-card {
        border: none;
        border-radius: 16px;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        box-shadow: 0 2px 12px rgba(59, 130, 246, 0.1);
        overflow: hidden;
        height: 100%;
        transition: all 0.3s ease;
    }

    .guide-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.15);
    }

    .guide-card .card-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border: none;
    }

    .guide-card .card-header h6 {
        font-weight: 700;
        margin-bottom: 0;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .guide-card .card-body {
        padding: 1.5rem;
    }

    .guide-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .guide-list li {
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(59, 130, 246, 0.15);
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        color: #1e40af;
        transition: all 0.2s ease;
    }

    .guide-list li:hover {
        padding-left: 0.5rem;
        background: rgba(59, 130, 246, 0.05);
        margin: 0 -0.5rem;
        border-radius: 6px;
    }

    .guide-list li:last-child {
        border-bottom: none;
    }

    .guide-list li i {
        color: #3b82f6;
        margin-top: 0.2rem;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .example-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px dashed rgba(59, 130, 246, 0.2);
    }

    .example-section h6 {
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 1rem;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .example-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .example-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        background: white;
        color: #3b82f6;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 2px solid #3b82f6;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .example-tag:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.2);
        background: #3b82f6;
        color: white;
    }

    .example-tag i {
        font-size: 0.8rem;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .form-card .card-body {
            padding: 1.5rem;
        }

        .btn-submit, .btn-cancel {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .guide-card {
            margin-top: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .example-tag {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
            <li class="breadcrumb-item">
                <a href="<?php echo e(route('admin.dashboard')); ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?php echo e(route('admin.tags.index')); ?>">Tags</a>
            </li>
            <li class="breadcrumb-item active">Thêm mới</li>
        </ol>
    </nav>
    <h2><i class="fas fa-tag me-2"></i>Thêm Tag Mới</h2>
    <p><i class="fas fa-info-circle me-2"></i>Tạo tag mới để phân loại homestay theo tiện ích và đặc điểm</p>
</div>

<div class="row g-4">
    <!-- Form Column -->
    <div class="col-lg-7">
        <div class="card form-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-edit"></i>
                    Thông tin Tag
                </h5>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.tags.store')); ?>" method="POST" id="tagForm">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="label-icon fas fa-tag"></i>
                            Tên Tag 
                            <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="tagName"
                               class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('name')); ?>" 
                               placeholder="Nhập tên tag (VD: Gần biển, Có bể bơi, WiFi miễn phí)" 
                               required
                               autofocus>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle"></i>
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-hint">
                            <i class="fas fa-lightbulb"></i>
                            <span>Tên tag nên ngắn gọn (2-4 từ), dễ hiểu và mô tả rõ ràng một đặc điểm của homestay</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save me-2"></i>Lưu Tag
                        </button>
                        <a href="<?php echo e(route('admin.tags.index')); ?>" class="btn btn-cancel">
                            <i class="fas fa-times me-2"></i>Hủy bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Guide Column -->
    <div class="col-lg-5">
        <div class="card guide-card">
            <div class="card-header">
                <h6>
                    <i class="fas fa-info-circle"></i>
                    Hướng dẫn tạo Tag
                </h6>
            </div>
            <div class="card-body">
                <ul class="guide-list">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span><strong>Tag</strong> giúp phân loại homestay theo tiện ích, vị trí và đặc điểm nổi bật</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Nên đặt tên <strong>ngắn gọn</strong>, dễ hiểu trong khoảng <strong>2-4 từ</strong></span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Mỗi homestay có thể có <strong>nhiều tags</strong> để mô tả đầy đủ</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Tags giúp khách hàng <strong>tìm kiếm và lọc</strong> homestay phù hợp dễ dàng hơn</span>
                    </li>
                </ul>

                <div class="example-section">
                    <h6>
                        <i class="fas fa-lightbulb"></i>
                        Ví dụ Tags phổ biến
                    </h6>
                    <div class="example-tags">
                        <span class="example-tag" onclick="fillExample('Gần biển')">
                            <i class="fas fa-water"></i>
                            Gần biển
                        </span>
                        <span class="example-tag" onclick="fillExample('Có bể bơi')">
                            <i class="fas fa-swimming-pool"></i>
                            Có bể bơi
                        </span>
                        <span class="example-tag" onclick="fillExample('WiFi miễn phí')">
                            <i class="fas fa-wifi"></i>
                            WiFi miễn phí
                        </span>
                        <span class="example-tag" onclick="fillExample('Pet-friendly')">
                            <i class="fas fa-paw"></i>
                            Pet-friendly
                        </span>
                        <span class="example-tag" onclick="fillExample('View núi')">
                            <i class="fas fa-mountain"></i>
                            View núi
                        </span>
                        <span class="example-tag" onclick="fillExample('Có bếp')">
                            <i class="fas fa-utensils"></i>
                            Có bếp
                        </span>
                        <span class="example-tag" onclick="fillExample('Gần trung tâm')">
                            <i class="fas fa-city"></i>
                            Gần trung tâm
                        </span>
                        <span class="example-tag" onclick="fillExample('BBQ')">
                            <i class="fas fa-fire"></i>
                            BBQ
                        </span>
                        <span class="example-tag" onclick="fillExample('Sân vườn')">
                            <i class="fas fa-tree"></i>
                            Sân vườn
                        </span>
                        <span class="example-tag" onclick="fillExample('Bãi đậu xe')">
                            <i class="fas fa-parking"></i>
                            Bãi đậu xe
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function fillExample(tagName) {
    const input = document.getElementById('tagName');
    input.value = tagName;
    input.focus();
    
    // Add animation
    input.classList.add('border-primary');
    setTimeout(() => {
        input.classList.remove('border-primary');
    }, 1000);
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/tags/create.blade.php ENDPATH**/ ?>