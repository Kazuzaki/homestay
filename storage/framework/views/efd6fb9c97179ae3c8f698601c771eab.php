

<?php $__env->startSection('title', 'Chi tiết Homestay'); ?>
<?php $__env->startSection('page-title', 'Chi tiết Homestay'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root {
        --primary: #667eea;
        --secondary: #764ba2;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --dark: #1e293b;
        --gray: #64748b;
        --light-bg: #f8fafc;
    }

    /* Header */
    .page-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        padding: 2.5rem 0;
        margin: -2rem -15px 3rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.4;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .breadcrumb-custom {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        padding: 0.75rem 1.5rem;
        display: inline-flex;
    }

    .breadcrumb-custom .breadcrumb {
        margin: 0;
        background: transparent;
    }

    .breadcrumb-custom .breadcrumb-item a {
        color: white;
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-custom .breadcrumb-item.active {
        color: white;
    }

    .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.7);
    }

    .header-actions {
        display: flex;
        gap: 0.75rem;
    }

    .btn-header {
        padding: 0.875rem 1.75rem;
        border-radius: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid;
    }

    .btn-header.btn-edit {
        background: white;
        color: var(--warning);
        border-color: white;
    }

    .btn-header.btn-edit:hover {
        background: var(--warning);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
    }

    .btn-header.btn-back {
        background: transparent;
        color: white;
        border-color: rgba(255, 255, 255, 0.4);
    }

    .btn-header.btn-back:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-2px);
    }

    /* Cards */
    .card-modern {
        background: white;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: none;
        margin-bottom: 2rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .card-modern:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    .card-header-custom {
        background: linear-gradient(to right, #f8fafc, white);
        padding: 2rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .card-title-custom {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .featured-label {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: white;
        padding: 0.625rem 1.25rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 16px rgba(251, 191, 36, 0.4);
    }

    /* Gallery */
    .gallery-wrapper {
        padding: 2rem;
    }

    .main-image-container {
        height: 450px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        position: relative;
    }

    .main-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .main-image-container:hover img {
        transform: scale(1.05);
    }

    .thumbnails-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        height: 100%;
    }

    .thumbnail-box {
        height: 215px;
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        position: relative;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .thumbnail-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .thumbnail-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .more-images-badge {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
    }

    /* Info Grid */
    .info-grid {
        padding: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .info-card {
        background: linear-gradient(135deg, #f8fafc, white);
        padding: 1.75rem;
        border-radius: 20px;
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        transition: all 0.3s ease;
        border: 2px solid #f1f5f9;
    }

    .info-card:hover {
        background: linear-gradient(135deg, #eff6ff, #f8fafc);
        border-color: #dbeafe;
        transform: translateX(6px);
    }

    .info-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .info-icon.icon-primary {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #3b82f6;
    }

    .info-icon.icon-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #10b981;
    }

    .info-details h6 {
        font-size: 0.875rem;
        color: var(--gray);
        margin-bottom: 0.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-details .info-value {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1.2;
    }

    /* Description */
    .description-wrapper {
        padding: 2rem;
        border-top: 2px solid #f1f5f9;
    }

    .section-heading {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .description-content {
        color: var(--gray);
        line-height: 1.9;
        font-size: 1.0625rem;
    }

    /* Tags */
    .amenities-wrapper {
        padding: 2rem;
        border-top: 2px solid #f1f5f9;
    }

    .amenities-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1rem;
    }

    .amenity-item {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #3b82f6;
        padding: 1rem 1.5rem;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: 2px solid #bfdbfe;
        white-space: nowrap;
    }

    .amenity-item:hover {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    /* Rooms Table */
    .table-container {
        padding: 0;
    }

    .table-rooms {
        margin: 0;
        width: 100%;
    }

    .table-rooms thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .table-rooms thead th {
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        font-size: 0.875rem;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        white-space: nowrap;
    }

    .table-rooms tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .table-rooms tbody tr:hover {
        background: #fafbfc;
    }

    .table-rooms tbody td {
        padding: 1.5rem 1.5rem;
        vertical-align: middle;
        border: none;
    }

    .room-name-cell .room-title {
        font-weight: 700;
        color: var(--dark);
        font-size: 1.0625rem;
        margin-bottom: 0.25rem;
    }

    .room-name-cell .room-subtitle {
        color: var(--gray);
        font-size: 0.875rem;
    }

    .badge-type {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #3b82f6;
        padding: 0.625rem 1.25rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9375rem;
        border: 2px solid #bfdbfe;
        display: inline-block;
        white-space: nowrap;
    }

    .quantity-box {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        padding: 0.75rem 1.25rem;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1.125rem;
        display: inline-block;
        min-width: 60px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .price-cell .main-price {
        font-size: 1.25rem;
        font-weight: 800;
        color: #3b82f6;
        margin-bottom: 0.25rem;
    }

    .price-cell .weekend-price {
        font-size: 0.9375rem;
        color: #f59e0b;
        font-weight: 600;
    }

    .actions-cell {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-table {
        width: 38px;
        height: 38px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-table:hover {
        transform: translateY(-2px);
    }

    /* Sidebar */
    .sidebar-sticky {
        position: sticky;
        top: 20px;
    }

    .status-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 1.5rem;
    }

    .status-content {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        padding: 1.5rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        border: 2px solid #86efac;
    }

    .status-content.inactive-status {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-color: #d1d5db;
    }

    .status-icon {
        font-size: 2.5rem;
        color: #065f46;
    }

    .status-content.inactive-status .status-icon {
        color: #374151;
    }

    .status-text .status-title {
        font-weight: 700;
        font-size: 1.125rem;
        color: #065f46;
        margin-bottom: 0.25rem;
    }

    .status-content.inactive-status .status-title {
        color: #374151;
    }

    .status-text .status-desc {
        font-size: 0.9375rem;
        color: #047857;
    }

    .status-content.inactive-status .status-desc {
        color: #6b7280;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
    }

    .stat-icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-number {
        font-size: 2.75rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 0.75rem;
        font-family: 'Segoe UI', sans-serif;
    }

    .stat-label {
        color: var(--gray);
        font-weight: 600;
        font-size: 1rem;
    }

    /* Empty State */
    .empty-rooms-state {
        text-align: center;
        padding: 5rem 2rem;
    }

    .empty-icon {
        font-size: 5rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.75rem;
    }

    .empty-desc {
        color: var(--gray);
        margin-bottom: 2rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem 0;
        }

        .header-actions {
            flex-direction: column;
            width: 100%;
        }

        .btn-header {
            width: 100%;
            justify-content: center;
        }

        .main-image-container {
            height: 300px;
        }

        .thumbnails-grid {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .amenities-list {
            grid-template-columns: 1fr;
        }

        .table-container {
            overflow-x: auto;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Header -->
<div class="page-header">
    <div class="container header-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-0">
            <nav class="breadcrumb-custom">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('admin.homestays.index')); ?>">
                            <i class="fas fa-home me-2"></i>Homestays
                        </a>
                    </li>
                    <li class="breadcrumb-item active"><?php echo e(Str::limit($homestay->name, 30)); ?></li>
                </ol>
            </nav>
            
            <div class="header-actions">
                <a href="<?php echo e(route('admin.homestays.edit', $homestay->id)); ?>" class="btn btn-header btn-edit">
                    <i class="fas fa-edit"></i>
                    <span>Chỉnh sửa</span>
                </a>
                <a href="<?php echo e(route('admin.homestays.index')); ?>" class="btn btn-header btn-back">
                    <i class="fas fa-arrow-left"></i>
                    <span>Quay lại</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <!-- Main Column -->
        <div class="col-lg-8">
            <!-- Info Card -->
            <div class="card-modern">
                <div class="card-header-custom">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h1 class="card-title-custom mb-0">
                            <i class="fas fa-home text-primary"></i>
                            <?php echo e($homestay->name); ?>

                        </h1>
                        <?php if($homestay->is_featured): ?>
                            <span class="featured-label">
                                <i class="fas fa-star"></i>
                                NỔI BẬT
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Gallery -->
                <?php if($homestay->images->count() > 0): ?>
                <div class="gallery-wrapper">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="main-image-container">
                                <img src="<?php echo e(asset('storage/' . $homestay->images->first()->image_url)); ?>" 
                                     alt="<?php echo e($homestay->name); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="thumbnails-grid">
                                <?php $__currentLoopData = $homestay->images->skip(1)->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="thumbnail-box">
                                    <img src="<?php echo e(asset('storage/' . $image->image_url)); ?>" alt="Thumbnail">
                                    <?php if($index === 3 && $homestay->images->count() > 5): ?>
                                        <div class="more-images-badge">
                                            +<?php echo e($homestay->images->count() - 5); ?>

                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Info -->
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-icon icon-primary">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-details">
                            <h6>Địa chỉ</h6>
                            <div class="info-value"><?php echo e($homestay->address); ?></div>
                            <small class="text-muted d-block mt-1">
                                <?php echo e($homestay->city); ?><?php if($homestay->district): ?>, <?php echo e($homestay->district); ?><?php endif; ?>
                            </small>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon icon-success">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="info-details">
                            <h6>Tổng số phòng</h6>
                            <div class="info-value"><?php echo e($homestay->total_rooms); ?> phòng</div>
                            <small class="text-muted d-block mt-1">Có thể mở rộng</small>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <?php if($homestay->description): ?>
                <div class="description-wrapper">
                    <h3 class="section-heading">
                        <i class="fas fa-align-left text-primary"></i>
                        Mô tả
                    </h3>
                    <p class="description-content mb-0"><?php echo e($homestay->description); ?></p>
                </div>
                <?php endif; ?>
                
                <!-- Amenities -->
                <?php if($homestay->tags->count() > 0): ?>
                <div class="amenities-wrapper">
                    <h3 class="section-heading">
                        <i class="fas fa-concierge-bell text-primary"></i>
                        Tiện nghi & Dịch vụ
                    </h3>
                    <div class="amenities-list">
                        <?php $__currentLoopData = $homestay->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="amenity-item">
                                <?php if($tag->icon): ?>
                                    <i class="<?php echo e($tag->icon); ?>"></i>
                                <?php endif; ?>
                                <span><?php echo e($tag->name); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Rooms Card -->
            <div class="card-modern">
                <div class="card-header-custom">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h3 class="card-title-custom mb-0">
                            <i class="fas fa-bed text-primary"></i>
                            Danh sách phòng (<?php echo e($homestay->rooms->count()); ?>)
                        </h3>
                        <a href="<?php echo e(route('admin.rooms.create', $homestay->id)); ?>" 
                           class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-plus me-2"></i>Thêm phòng
                        </a>
                    </div>
                </div>
                
                <?php if($homestay->rooms->count() > 0): ?>
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-rooms">
                            <thead>
                                <tr>
                                    <th>Tên phòng</th>
                                    <th>Loại</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Giá/đêm</th>
                                    <th>Diện tích</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $homestay->rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="room-name-cell">
                                            <div class="room-title"><?php echo e($room->room_name); ?></div>
                                            <?php if($room->room_number): ?>
                                                <div class="room-subtitle"><?php echo e($room->room_number); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-type"><?php echo e($room->roomType->name ?? 'N/A'); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="quantity-box"><?php echo e($room->quantity); ?></span>
                                    </td>
                                    <td class="text-end">
                                        <div class="price-cell">
                                            <div class="main-price"><?php echo e(number_format($room->price_per_night)); ?>đ</div>
                                            <?php if($room->vip_price): ?>
                                                <div class="weekend-price">CT: <?php echo e(number_format($room->vip_price)); ?>đ</div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-muted"><?php echo e($room->room_size); ?>m²</span>
                                    </td>
                                    <td class="text-center">
                                        <?php if($room->status == 'available'): ?>
                                            <span class="badge bg-success rounded-pill px-3">Sẵn sàng</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary rounded-pill px-3"><?php echo e(ucfirst($room->status)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <a href="<?php echo e(route('admin.rooms.edit', [$homestay->id, $room->id])); ?>" 
                                               class="btn btn-warning btn-table">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="deleteRoom(<?php echo e($room->id); ?>)" 
                                                    class="btn btn-danger btn-table">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="empty-rooms-state">
                    <div class="empty-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h4 class="empty-title">Chưa có phòng nào</h4>
                    <p class="empty-desc">Thêm phòng đầu tiên cho homestay của bạn</p>
                    <a href="<?php echo e(route('admin.rooms.create', $homestay->id)); ?>" 
                       class="btn btn-primary btn-lg rounded-pill px-5">
                        <i class="fas fa-plus me-2"></i>Thêm phòng đầu tiên
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sidebar-sticky">
                <!-- Status -->
                <div class="status-card">
                    <h5 class="fw-bold mb-3">Trạng thái</h5>
                    <?php if($homestay->status == 'active'): ?>
                        <div class="status-content">
                            <i class="fas fa-check-circle status-icon"></i>
                            <div class="status-text">
                                <div class="status-title">Đang hoạt động</div>
                                <div class="status-desc">Đang mở cửa đón khách</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="status-content inactive-status">
                            <i class="fas fa-pause-circle status-icon"></i>
                            <div class="status-text">
                                <div class="status-title">Tạm ngừng</div>
                                <div class="status-desc">Ngừng nhận khách</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Stats -->
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
                        <i class="fas fa-comments" style="color: #3b82f6;"></i>
                    </div>
                    <div class="stat-number"><?php echo e($homestay->reviews->count()); ?></div>
                    <div class="stat-label">Tổng đánh giá</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
                        <i class="fas fa-star" style="color: #f59e0b;"></i>
                    </div>
                    <div class="stat-number"><?php echo e(number_format($homestay->reviews->avg('rating') ?? 0, 1)); ?></div>
                    <div class="stat-label">Điểm trung bình</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
                        <i class="fas fa-bed" style="color: #10b981;"></i>
                    </div>
                    <div class="stat-number"><?php echo e($homestay->rooms->sum('quantity')); ?></div>
                    <div class="stat-label">Tổng số phòng</div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteRoomForm" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function deleteRoom(roomId) {
    if (!confirm('Bạn có chắc muốn xóa phòng này?')) return;
    const form = document.getElementById('deleteRoomForm');
    form.action = `/admin/homestays/<?php echo e($homestay->id); ?>/rooms/${roomId}`;
    form.submit();
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/homestays/show.blade.php ENDPATH**/ ?>