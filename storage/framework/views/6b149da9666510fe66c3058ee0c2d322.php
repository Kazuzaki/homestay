

<?php $__env->startSection('title', 'Quản lý Homestays'); ?>
<?php $__env->startSection('page-title', 'Quản lý Homestays'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stats-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        border: none;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        position: relative;
    }
    
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }
    
    .stats-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.15);
    }
    
    .stats-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        transition: all 0.3s ease;
    }
    
    .stats-card:hover .stats-icon {
        transform: scale(1.1) rotate(5deg);
    }
    
    .stats-number {
        font-size: 2.25rem;
        font-weight: 800;
        font-family: 'Playfair Display', serif;
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .main-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-header-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        border: none;
    }
    
    .search-section {
        background: linear-gradient(to bottom, #f8fafc, white);
        padding: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .search-input {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    .filter-select {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .filter-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    .homestay-table {
        margin: 0;
    }
    
    .homestay-table thead {
        background: linear-gradient(to right, #f8fafc, #f1f5f9);
        border-bottom: 2px solid #e5e7eb;
    }
    
    .homestay-table thead th {
        padding: 1.25rem 1rem;
        font-weight: 700;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--dark);
        border: none;
    }
    
    .homestay-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    
    .homestay-table tbody tr:hover {
        background: linear-gradient(to right, #f8fafc, white);
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    
    .homestay-table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .homestay-image {
        width: 80px;
        height: 80px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .homestay-image:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .image-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
    }
    
    .featured-badge {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 100px;
        font-size: 0.7rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
        animation: pulse-star 2s ease-in-out infinite;
    }
    
    @keyframes pulse-star {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .homestay-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
        transition: color 0.3s ease;
    }
    
    .homestay-table tbody tr:hover .homestay-title {
        color: var(--primary);
    }
    
    .tag-badge {
        padding: 0.375rem 0.875rem;
        background: #eff6ff;
        color: #3b82f6;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid #dbeafe;
    }
    
    .location-text {
        color: var(--gray);
        font-size: 0.875rem;
    }
    
    .location-text i {
        color: var(--primary);
    }
    
    .room-count-badge {
        padding: 0.5rem 1.25rem;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.125rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    
    .rating-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }
    
    .stars {
        color: #fbbf24;
        font-size: 1rem;
    }
    
    .rating-number {
        font-weight: 700;
        font-size: 1.125rem;
        color: var(--dark);
    }
    
    .rating-count {
        color: var(--gray);
        font-size: 0.75rem;
    }
    
    .status-badge {
        padding: 0.625rem 1.25rem;
        border-radius: 100px;
        font-weight: 700;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .status-badge.active {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 1px solid #86efac;
    }
    
    .status-badge.inactive {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        color: #374151;
        border: 1px solid #d1d5db;
    }
    
    .action-btn-group {
        display: flex;
        gap: 0.5rem;
    }
    
    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 2px solid;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 0.875rem;
    }
    
    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    
    .action-btn.view {
        color: #3b82f6;
        border-color: #3b82f6;
        background: #eff6ff;
    }
    
    .action-btn.view:hover {
        background: #3b82f6;
        color: white;
    }
    
    .action-btn.edit {
        color: #f59e0b;
        border-color: #f59e0b;
        background: #fef3c7;
    }
    
    .action-btn.edit:hover {
        background: #f59e0b;
        color: white;
    }
    
    .action-btn.delete {
        color: #ef4444;
        border-color: #ef4444;
        background: #fee2e2;
    }
    
    .action-btn.delete:hover {
        background: #ef4444;
        color: white;
    }
    
    .add-new-btn {
        background: var(--gradient-primary);
        border: none;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        color: white;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        transition: all 0.3s ease;
    }
    
    .add-new-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(102, 126, 234, 0.5);
        color: white;
    }
    
    .filter-btn {
        background: var(--gradient-primary);
        border: none;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .reset-btn {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        color: var(--dark);
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .reset-btn:hover {
        border-color: var(--dark);
        background: var(--dark);
        color: white;
    }
    
    .pagination {
        gap: 0.5rem;
    }
    
    .pagination .page-link {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 0.625rem 1.125rem;
        color: var(--dark);
        font-weight: 600;
        transition: all 0.3s ease;
        margin: 0;
    }
    
    .pagination .page-link:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }
    
    .pagination .page-item.active .page-link {
        background: var(--gradient-primary);
        border-color: transparent;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
    }
    
    .empty-icon {
        font-size: 6rem;
        color: #cbd5e1;
        margin-bottom: 2rem;
        animation: float-icon 3s ease-in-out infinite;
    }
    
    @keyframes float-icon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
    
    .custom-checkbox {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        border: 2px solid #cbd5e1;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .custom-checkbox:checked {
        background: var(--gradient-primary);
        border-color: transparent;
    }
    
    .info-tooltip {
        position: relative;
        cursor: help;
    }
    
    .info-tooltip:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        padding: 0.5rem 1rem;
        background: var(--dark);
        color: white;
        border-radius: 8px;
        font-size: 0.75rem;
        white-space: nowrap;
        z-index: 1000;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Statistics Cards -->
<div class="row g-4 mb-5" data-aos="fade-up">
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="flex-grow-1 ms-3" >
                        <p class="text-muted mb-1 small fw-medium">Tổng Homestays</p>
                        <h2 class="stats-number mb-0" ><?php echo e($homestays->total()); ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small fw-medium">Đang hoạt động</p>
                        <h2 class="stats-number mb-0"><?php echo e($homestays->where('status', 'active')->count()); ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small fw-medium">Nổi bật</p>
                        <h2 class="stats-number mb-0"><?php echo e($homestays->where('is_featured', true)->count()); ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small fw-medium">Tổng phòng</p>
                        <h2 class="stats-number mb-0"><?php echo e($homestays->sum('total_rooms')); ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="main-card" data-aos="fade-up" data-aos-delay="100">
    <div class="card-header-modern">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="mb-0 text-white fw-bold">
                    <i class="fas fa-list-ul me-2"></i>Danh sách Homestays
                </h4>
                <p class="mb-0 text-white-50 mt-1">Quản lý toàn bộ homestays trong hệ thống</p>
            </div>
            <div class="col-auto">
                <button onclick="window.location.href='<?php echo e(route('admin.homestays.create')); ?>'" class="add-new-btn">
                    <i class="fas fa-plus me-2"></i>Thêm mới
                </button>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="search-section">
        <form action="<?php echo e(route('admin.homestays.index')); ?>" method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" 
                               name="search" 
                               class="form-control search-input ps-5" 
                               placeholder="Tìm kiếm theo tên homestay..." 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <select name="city" class="form-select filter-select">
                        <option value="">🌍 Tất cả thành phố</option>
                        <?php $__currentLoopData = $homestays->unique('city')->pluck('city'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($city); ?>" <?php echo e(request('city') == $city ? 'selected' : ''); ?>>
                                <?php echo e($city); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <select name="status" class="form-select filter-select">
                        <option value="">📊 Trạng thái</option>
                        <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>✅ Hoạt động</option>
                        <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>⏸️ Tạm ngừng</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn filter-btn flex-grow-1">
                            <i class="fas fa-filter me-2"></i>Lọc
                        </button>
                        <a href="<?php echo e(route('admin.homestays.index')); ?>" class="btn reset-btn">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="homestay-table table mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">
                        <input type="checkbox" class="form-check-input custom-checkbox" id="selectAll">
                    </th>
                    <th style="width: 100px;">Ảnh</th>
                    <th>Thông tin</th>
                    <th>Địa điểm</th>
                    <th class="text-center" style="width: 100px;">Phòng</th>
                    <th class="text-center" style="width: 130px;">Đánh giá</th>
                    <th class="text-center" style="width: 140px;">Trạng thái</th>
                    <th class="text-center" style="width: 160px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $homestays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $homestay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <input type="checkbox" class="form-check-input custom-checkbox" value="<?php echo e($homestay->id); ?>">
                    </td>
                    
                    <td>
                        <div class="position-relative">
                            <?php if($homestay->images->first()): ?>
                                <img src="<?php echo e(asset('storage/' . $homestay->images->first()->image_url)); ?>" 
                                     alt="<?php echo e($homestay->name); ?>" 
                                     class="homestay-image">
                            <?php else: ?>
                                <div class="image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            
                            <?php if($homestay->is_featured): ?>
                                <span class="featured-badge">
                                    <i class="fas fa-star me-1"></i>HOT
                                </span>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <h6 class="homestay-title mb-2"><?php echo e($homestay->name); ?></h6>
                        <div class="d-flex gap-1 flex-wrap">
                            <?php $__currentLoopData = $homestay->tags->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="tag-badge">
                                    <?php if($tag->icon): ?>
                                        <i class="<?php echo e($tag->icon); ?> me-1"></i>
                                    <?php endif; ?>
                                    <?php echo e($tag->name); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($homestay->tags->count() > 3): ?>
                                <span class="tag-badge">+<?php echo e($homestay->tags->count() - 3); ?></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="location-text">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <?php echo e($homestay->address); ?>

                        </div>
                        <div class="fw-semibold mt-1"><?php echo e($homestay->city); ?></div>
                        <?php if($homestay->district): ?>
                            <small class="text-muted"><?php echo e($homestay->district); ?></small>
                        <?php endif; ?>
                    </td>
                    
                    <td class="text-center">
                        <span class="room-count-badge"><?php echo e($homestay->total_rooms); ?></span>
                    </td>
                    
                    <td class="text-center">
                        <div class="rating-container">
                            <div class="stars">
                                <?php for($i = 0; $i < 5; $i++): ?>
                                    <?php if($i < floor($homestay->rating_average)): ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-number"><?php echo e(number_format($homestay->rating_average, 1)); ?></span>
                            <span class="rating-count">(<?php echo e($homestay->total_reviews); ?> đánh giá)</span>
                        </div>
                    </td>
                    
                    <td class="text-center">
                        <?php if($homestay->status == 'active'): ?>
                            <span class="status-badge active">
                                <i class="fas fa-check-circle"></i> Hoạt động
                            </span>
                        <?php else: ?>
                            <span class="status-badge inactive">
                                <i class="fas fa-pause-circle"></i> Tạm ngừng
                            </span>
                        <?php endif; ?>
                    </td>
                    
                    <td class="text-center">
                        <div class="action-btn-group justify-content-center">
                            <a href="<?php echo e(route('admin.homestays.show', $homestay->id)); ?>" 
                               class="action-btn view"
                               data-bs-toggle="tooltip" 
                               title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('admin.homestays.edit', $homestay->id)); ?>" 
                               class="action-btn edit"
                               data-bs-toggle="tooltip" 
                               title="Chỉnh sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" 
                                    class="action-btn delete" 
                                    onclick="deleteHomestay(<?php echo e($homestay->id); ?>)"
                                    data-bs-toggle="tooltip" 
                                    title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="p-0">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-home-lg-alt"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Chưa có homestay nào</h4>
                            <p class="text-muted mb-4">Bắt đầu thêm homestay đầu tiên của bạn!</p>
                            <a href="<?php echo e(route('admin.homestays.create')); ?>" class="btn add-new-btn">
                                <i class="fas fa-plus me-2"></i>Thêm homestay đầu tiên
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if($homestays->hasPages()): ?>
    <div class="border-top p-4 bg-light">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-muted mb-0">
                    Hiển thị <strong><?php echo e($homestays->firstItem()); ?></strong> - <strong><?php echo e($homestays->lastItem()); ?></strong> 
                    trong tổng số <strong><?php echo e($homestays->total()); ?></strong> homestay
                </p>
            </div>
            <div class="col-md-6">
                <nav class="d-flex justify-content-md-end mt-3 mt-md-0">
                    <?php echo e($homestays->links()); ?>

                </nav>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Delete Form (Hidden) -->
<form id="deleteForm" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Select all checkboxes
document.getElementById('selectAll')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('tbody .custom-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Delete homestay with confirmation
function deleteHomestay(id) {
    if (!confirm('⚠️ Bạn có chắc muốn xóa homestay này?\n\n❗ Lưu ý: Tất cả phòng và đặt phòng liên quan sẽ bị xóa!')) {
        return;
    }
    
    const form = document.getElementById('deleteForm');
    form.action = `/admin/homestays/${id}`;
    form.submit();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));
});

// Add loading state to buttons
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        const btn = this.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
            
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }, 3000);
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/homestays/index.blade.php ENDPATH**/ ?>