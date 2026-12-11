

<?php $__env->startSection('title', $homestay->name . ' - Homestay Ngọc Khánh'); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Crimson+Pro:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {
    font-family: 'Inter', sans-serif;
}

:root {
    --primary: #3b82f6;
    --secondary: #8b5cf6;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
}

/* Breadcrumb */
.breadcrumb {
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.breadcrumb-item a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s;
}

.breadcrumb-item a:hover {
    color: var(--primary);
}

/* Image Gallery */
.gallery-card {
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    border: none;
}

.carousel-item img {
    height: 550px;
    object-fit: cover;
}

.carousel-control-prev,
.carousel-control-next {
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.carousel:hover .carousel-control-prev,
.carousel:hover .carousel-control-next {
    opacity: 1;
}

.carousel-control-prev {
    left: 20px;
}

.carousel-control-next {
    right: 20px;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    filter: invert(1);
    width: 24px;
    height: 24px;
}

.carousel-indicators {
    bottom: 20px;
}

.carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 6px;
    background: white;
    opacity: 0.5;
}

.carousel-indicators button.active {
    opacity: 1;
    transform: scale(1.2);
}

/* Info Card */
.info-card {
    border-radius: 24px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.info-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.homestay-title {
    font-family: 'Crimson Pro', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.location-text {
    color: #64748b;
    font-size: 1.125rem;
}

.featured-badge {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: white;
    padding: 0.625rem 1.5rem;
    border-radius: 100px;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}

.rating-display {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1.5rem;
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border-radius: 100px;
    border: 2px solid #fbbf24;
}

.stars {
    color: #fbbf24;
    font-size: 1.125rem;
}

.rating-number {
    font-size: 1.5rem;
    font-weight: 800;
    color: #1e293b;
}

.reviews-count {
    color: #64748b;
}

/* Stats Boxes */
.stats-box {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 1.5rem;
    border-radius: 20px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}

.stats-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    border-color: var(--primary);
}

.stats-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    font-size: 1.75rem;
}

.stats-icon.primary {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: var(--primary);
}

.stats-icon.success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: var(--success);
}

.stats-icon.warning {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: var(--warning);
}

/* Amenities */
.amenities-section {
    padding: 2rem;
    background: #f8fafc;
    border-radius: 20px;
}

.amenity-item {
    display: inline-flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.75rem 1.25rem;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 100px;
    margin: 0.375rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.amenity-item:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
}

.amenity-item i {
    color: var(--primary);
}

/* Room Cards */
.rooms-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 24px;
}

.rooms-section .card-header {
    background: transparent;
    border: none;
    padding: 2rem 2rem 1rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin: 0;
}

.room-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    border: 3px solid transparent;
    cursor: pointer;
}

.room-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

.room-card.selected {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
}

.room-image-wrapper {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.room-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.room-card:hover .room-image {
    transform: scale(1.1);
}

.price-tag {
    position: absolute;
    top: 16px;
    right: 16px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    padding: 0.75rem 1.25rem;
    border-radius: 100px;
    font-weight: 700;
    font-size: 1.125rem;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.room-content {
    padding: 1.5rem;
}

.room-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.room-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.875rem;
    background: #f1f5f9;
    border-radius: 100px;
    font-size: 0.875rem;
    font-weight: 500;
    margin: 0.25rem;
}

.room-badge.success {
    background: #d1fae5;
    color: var(--success);
}

.btn-room-details {
    width: 100%;
    padding: 0.875rem;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    color: #1e293b;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-room-details:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
    transform: translateY(-2px);
}

/* Room Modal */
.room-modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 16px 16px 0 0;
}

.room-modal-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin: 0;
}

.room-modal-type {
    display: inline-block;
    padding: 0.375rem 1rem;
    background: rgba(255,255,255,0.2);
    border-radius: 100px;
    font-size: 0.875rem;
    margin-top: 0.5rem;
    backdrop-filter: blur(10px);
}

.room-modal-body {
    padding: 2rem;
}

.room-description {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.room-info-card {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 16px;
    padding: 1.5rem;
    border: 1px solid #e2e8f0;
}

.info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e2e8f0;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
    font-size: 0.9375rem;
}

.info-label i {
    color: #3b82f6;
    font-size: 1.125rem;
}

.info-value {
    font-weight: 600;
    color: #1e293b;
}

.price-section {
    background: white;
    border-radius: 12px;
    padding: 1.25rem;
    border: 2px solid #e2e8f0;
    margin-top: 1rem;
}

.price-label {
    font-size: 0.8125rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.375rem;
}

.price-amount {
    font-size: 2rem;
    font-weight: 700;
    color: #3b82f6;
    margin: 0;
}

.price-weekend {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border: 2px solid #fbbf24;
}

.price-weekend .price-amount {
    color: #f59e0b;
}

.amenities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn-select-room {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border: none;
    padding: 1rem 2rem;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    font-size: 1.0625rem;
    width: 100%;
    margin-top: 1.5rem;
    transition: all 0.3s;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
}

.btn-select-room:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(59, 130, 246, 0.4);
}

.loading-spinner {
    text-align: center;
    padding: 3rem 0;
}

.spinner-border {
    width: 3rem;
    height: 3rem;
    border-width: 0.3rem;
}

/* Toast Notification */
.toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    animation: slideIn 0.3s ease-out;
}

.toast-content {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    font-weight: 600;
}

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Reviews */
.review-item {
    background: white;
    padding: 1.5rem;
    border-radius: 16px;
    border-left: 4px solid var(--primary);
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.review-item:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    transform: translateX(4px);
}

.review-avatar {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
}

/* Booking Sidebar */
.booking-sidebar {
    position: sticky;
    top: 20px;
}

.booking-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    border: none;
    overflow: hidden;
}

.booking-header {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    padding: 1.5rem;
}

.booking-title {
    color: white;
    font-size: 1.375rem;
    font-weight: 700;
    margin: 0;
}

.booking-body {
    padding: 2rem;
}

.form-label {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.75rem;
    font-size: 0.9375rem;
}

.form-control {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.875rem 1rem;
    font-size: 1rem;
    transition: all 0.2s ease;
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.selected-room-box {
    padding: 1rem;
    background: #f0f9ff;
    border: 2px solid #bfdbfe;
    border-radius: 12px;
}

.selected-room-box.success {
    background: #d1fae5;
    border-color: #6ee7b7;
}

.booking-summary-box {
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 1.5rem;
    border-radius: 16px;
    color: white;
}

.summary-item {
    background: rgba(255,255,255,0.1);
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 0.75rem;
}

.summary-total {
    background: rgba(255,255,255,0.15);
    padding: 1.25rem;
    border-radius: 12px;
    font-size: 1.125rem;
}

.btn-book {
    width: 100%;
    padding: 1.125rem;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    border: none;
    border-radius: 16px;
    color: white;
    font-weight: 700;
    font-size: 1.0625rem;
    transition: all 0.3s ease;
}

.btn-book:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(59, 130, 246, 0.4);
}

.btn-book:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.support-box {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 16px;
    text-align: center;
}

.support-link {
    color: #1e293b;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}

.support-link:hover {
    color: var(--primary);
}

/* Modal */
.modal-content {
    border-radius: 24px;
    border: none;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.modal-header {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    padding: 1.5rem 2rem;
    border-radius: 24px 24px 0 0;
}

.modal-title {
    color: white;
    font-weight: 700;
}

.modal-body {
    padding: 2rem;
}

/* Map */
#map {
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

@media (max-width: 991px) {
    .homestay-title {
        font-size: 2rem;
    }
    
    .booking-sidebar {
        position: static;
        margin-top: 2rem;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('home')); ?>">
                <i class="fas fa-home"></i> Trang chủ
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('homestays.index')); ?>">Homestay</a>
        </li>
        <li class="breadcrumb-item active"><?php echo e($homestay->name); ?></li>
    </ol>
</nav>

<div class="row">
    <!-- Left Column -->
    <div class="col-lg-8">
        <!-- Image Gallery -->
        <div class="card gallery-card mb-4">
            <div class="card-body p-0">
                <?php if($homestay->images->count() > 0): ?>
                <div id="homestayCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <?php $__currentLoopData = $homestay->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" 
                                data-bs-target="#homestayCarousel" 
                                data-bs-slide-to="<?php echo e($index); ?>" 
                                class="<?php echo e($index == 0 ? 'active' : ''); ?>">
                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="carousel-inner">
                        <?php $__currentLoopData = $homestay->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="carousel-item <?php echo e($index == 0 ? 'active' : ''); ?>">
                            <img src="<?php echo e(asset('storage/' . $image->image_url)); ?>" 
                                 class="d-block w-100" 
                                 alt="<?php echo e($homestay->name); ?>">
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#homestayCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#homestayCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
                <?php else: ?>
                <div style="height: 550px; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-home fa-5x text-white" style="opacity: 0.3;"></i>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Info -->
        <div class="card info-card mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="flex-grow-1">
                        <h1 class="homestay-title"><?php echo e($homestay->name); ?></h1>
                        <p class="location-text mb-0">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            <?php echo e($homestay->address); ?>, <?php echo e($homestay->district); ?>, <?php echo e($homestay->city); ?>

                        </p>
                    </div>
                    <?php if($homestay->is_featured): ?>
                        <span class="featured-badge">
                            <i class="fas fa-star me-1"></i>Nổi bật
                        </span>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <div class="rating-display">
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo e($i <= $homestay->rating_average ? '' : '-o'); ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-number"><?php echo e(number_format($homestay->rating_average, 1)); ?></span>
                        <span class="reviews-count">(<?php echo e($homestay->total_reviews); ?> đánh giá)</span>
                    </div>
                </div>

                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stats-box">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stats-icon primary">
                                    <i class="fas fa-door-open"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Tổng số phòng</small>
                                    <h4 class="mb-0 fw-bold"><?php echo e($homestay->total_rooms); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-box">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stats-icon success">
                                    <i class="fas fa-bed"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Phòng trống</small>
                                    <h4 class="mb-0 fw-bold"><?php echo e($rooms->sum('quantity')); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-box">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stats-icon warning">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Giá từ</small>
                                    <h4 class="mb-0 fw-bold"><?php echo e($rooms->min('price_per_night') ? number_format($rooms->min('price_per_night')) : '---'); ?>đ</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Amenities -->
                <?php if($homestay->tags->count() > 0): ?>
                <div class="amenities-section">
                    <h5 class="mb-3 fw-bold">
                        <i class="fas fa-star text-warning me-2"></i>Tiện nghi nổi bật
                    </h5>
                    <div class="d-flex flex-wrap">
                        <?php $__currentLoopData = $homestay->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="amenity-item">
                            <?php if($tag->icon): ?>
                                <i class="<?php echo e($tag->icon); ?>"></i>
                            <?php endif; ?>
                            <?php echo e($tag->name); ?>

                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Description -->
                <?php if($homestay->description): ?>
                <div class="mt-4">
                    <h5 class="mb-3 fw-bold">
                        <i class="fas fa-info-circle text-primary me-2"></i>Giới thiệu
                    </h5>
                    <p class="text-muted" style="line-height: 1.8; font-size: 1.0625rem;">
                        <?php echo e($homestay->description); ?>

                    </p>
                </div>
                <?php endif; ?>

                <!-- Map -->
                <?php if($homestay->latitude && $homestay->longitude): ?>
                <div class="mt-4">
                    <h5 class="mb-3 fw-bold">
                        <i class="fas fa-map-marked-alt text-danger me-2"></i>Vị trí
                    </h5>
                    <div id="map" style="height: 400px;"></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Rooms -->
        <div class="card rooms-section mb-4">
            <div class="card-header">
                <h2 class="section-title">
                    <i class="fas fa-bed me-2"></i>Chọn phòng của bạn
                </h2>
            </div>
            <div class="card-body p-4">
                <?php if($rooms->count() > 0): ?>
                    <div class="row g-4">
                        <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6">
                            <div class="room-card" 
                                 data-room-id="<?php echo e($room->id); ?>"
                                 data-room-name="<?php echo e($room->room_name ?? $room->roomType->name); ?>"
                                 data-room-price="<?php echo e($room->price_per_night ?? $room->base_price); ?>"
                                 data-room-vip-price="<?php echo e($room->vip_price ?? ($room->price_per_night ?? $room->base_price)); ?>"
                                 data-room-max-guests="<?php echo e($room->max_guests); ?>"

                                 onclick="selectRoom(<?php echo e($room->id); ?>)">
                                <div class="room-image-wrapper">
                                    <?php if($room->images && $room->images->first()): ?>
                                        <img src="<?php echo e(asset('storage/' . $room->images->first()->image_url)); ?>" 
                                             class="room-image" 
                                             alt="<?php echo e($room->room_name); ?>">
                                    <?php else: ?>
                                        <div class="room-image" style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe); display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-bed fa-3x text-primary" style="opacity: 0.3;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="price-tag">
                                        <?php echo e(number_format($room->price_per_night ?? $room->base_price)); ?>đ
                                    </div>
                                </div>
                                
                                <div class="room-content">
                                    <h3 class="room-title">
                                        <?php echo e($room->room_name ?? ($room->roomType->name . ' - ' . $room->room_number)); ?>

                                    </h3>
                                    
                                    <div class="mb-3">
                                        <span class="room-badge">
                                            <i class="fas fa-users"></i>
                                            <?php echo e($room->max_guests); ?> khách
                                        </span>
                                        <?php if($room->room_size): ?>
                                        <span class="room-badge">
                                            <i class="fas fa-expand"></i>
                                            <?php echo e($room->room_size); ?>m²
                                        </span>
                                        <?php endif; ?>
                                        <?php if($room->quantity > 0): ?>
                                        <span class="room-badge success">
                                            <i class="fas fa-check-circle"></i>
                                            Còn <?php echo e($room->quantity); ?> phòng
                                        </span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if($room->description): ?>
                                    <p class="text-muted small mb-3"><?php echo e(Str::limit($room->description, 100)); ?></p>
                                    <?php endif; ?>

                                    <button type="button" 
                                            class="btn-room-details"
                                            onclick="event.stopPropagation(); showRoomDetails(<?php echo e($room->id); ?>)">
                                        <i class="fas fa-info-circle me-2"></i>Xem chi tiết
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5" style="color: white;">
                        <i class="fas fa-bed fa-4x mb-3" style="opacity: 0.5;"></i>
                        <h4>Hiện tại không có phòng trống</h4>
                        <p>Vui lòng liên hệ để được tư vấn</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reviews -->
        <div class="card info-card">
            <div class="card-body p-4">
                <h3 class="mb-4 fw-bold">
                    <i class="fas fa-comments text-primary me-2"></i>
                    Đánh giá từ khách 
                    <span class="badge bg-primary rounded-pill"><?php echo e($reviews->total()); ?></span>
                </h3>
                
                <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="review-item">
                    <div class="d-flex gap-3">
                        <?php if($review->user->avatar): ?>
                        <img src="<?php echo e(asset('storage/' . $review->user->avatar)); ?>" 
                             class="review-avatar" 
                             alt="<?php echo e($review->user->name); ?>">
                        <?php else: ?>
                        <div class="review-avatar">
                            <?php echo e(substr($review->user->name, 0, 1)); ?>

                        </div>
                        <?php endif; ?>
                        
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-2">
                                <strong class="fs-6"><?php echo e($review->user->name); ?></strong>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i><?php echo e($review->created_at->diffForHumans()); ?>

                                </small>
                            </div>
                            <div class="stars mb-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star<?php echo e($i <= $review->rating ? '' : '-o'); ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-0 text-muted"><?php echo e($review->comment); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-5">
                    <i class="fas fa-comment-slash fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
                    <p class="text-muted">Chưa có đánh giá. Hãy là người đầu tiên!</p>
                </div>
                <?php endif; ?>

                <?php if($reviews->hasPages()): ?>
                <div class="mt-4">
                    <?php echo e($reviews->links()); ?>

                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Sidebar - Booking -->
    <div class="col-lg-4">
        <div class="booking-sidebar">
            <div class="card booking-card">
                <div class="booking-header">
                    <h3 class="booking-title">
                        <i class="fas fa-calendar-check me-2"></i>Đặt phòng ngay
                    </h3>
                </div>
                <div class="booking-body">
                    <form id="bookingForm" action="<?php echo e(route('bookings.create')); ?>" method="GET">
                        <input type="hidden" name="homestay_id" value="<?php echo e($homestay->id); ?>">
                        <input type="hidden" name="room_id" id="selected_room_id">
                        <input type="hidden" name="total_price" id="total_price_input">
                        <input type="hidden" name="price_breakdown" id="price_breakdown_input">
                        
                        <!-- Room Selection -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-bed me-2"></i>Phòng đã chọn
                            </label>
                            <div id="selectedRoomDisplay" class="selected-room-box">
                                <small class="text-muted">
                                    <i class="fas fa-hand-pointer me-1"></i>Chọn phòng bên trái để tiếp tục
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt text-success me-2"></i>Ngày nhận phòng
                            </label>
                            <input type="date" 
                                   name="check_in" 
                                   id="check_in"
                                   class="form-control" 
                                   required
                                   min="<?php echo e(date('Y-m-d')); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt text-danger me-2"></i>Ngày trả phòng
                            </label>
                            <input type="date" 
                                   name="check_out" 
                                   id="check_out"
                                   class="form-control" 
                                   required
                                   min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-users text-info me-2"></i>Số khách
                            </label>
                            <input type="number" 
                                   name="guests" 
                                   id="guests"
                                   class="form-control" 
                                   value="1"
                                   min="1"
                                   required>
                        </div>

                        <div id="bookingSummary" class="booking-summary-box mb-4" style="display: none;">
                            <!-- Content injected by JS -->
                        </div>

                        <?php if(auth()->guard()->check()): ?>
                        <button type="submit" 
                                id="bookButton"
                                class="btn btn-book" 
                                disabled>
                            <i class="fas fa-lock me-2"></i>Chọn phòng để tiếp tục
                        </button>
                        <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-book">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để đặt
                        </a>
                        <?php endif; ?>
                    </form>

                    <hr class="my-4">

                    <div class="support-box">
                        <h6 class="mb-3 fw-bold">
                            <i class="fas fa-headset me-2"></i>Cần hỗ trợ?
                        </h6>
                        <p class="mb-2">
                            <i class="fas fa-phone-alt text-success me-2"></i>
                            <a href="tel:0123456789" class="support-link">0123 456 789</a>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <a href="mailto:contact@ngockhanh.vn" class="support-link">contact@ngockhanh.vn</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Room Details Modal -->
<div class="modal fade" id="roomDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" 
                    data-bs-dismiss="modal" 
                    style="z-index: 1050; background: white; border-radius: 50%; padding: 0.75rem; opacity: 1; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
            </button>
            <div id="roomDetailsContent"></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if($homestay->latitude && $homestay->longitude): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
#map { 
    height: 450px; 
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.leaflet-popup-content-wrapper {
    border-radius: 8px;
}
.leaflet-control-layers {
    border: 2px solid rgba(0,0,0,0.2);
    border-radius: 8px;
}
/* Nút chỉ đường */
.directions-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
}
.directions-btn:hover {
    background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.6);
    color: white;
}
.popup-content {
    text-align: center;
    min-width: 220px;
    padding: 8px;
}
</style>

<script>
const map = L.map('map', {
    center: [<?php echo e($homestay->latitude); ?>, <?php echo e($homestay->longitude); ?>],
    zoom: 17,
    zoomControl: true
});

const googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
    maxZoom: 20,
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
    attribution: '© Google'
});

const googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
    maxZoom: 20,
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
    attribution: '© Google'
});

const esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 18,
    attribution: '© Esri'
});

const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
});

googleHybrid.addTo(map);

const baseMaps = {
    "Vệ tinh + Đường": googleHybrid,
    "Vệ tinh": googleSat,
    "Esri Vệ tinh": esriSat,
    "Bản đồ đường": osmLayer
};

L.control.layers(baseMaps).addTo(map);

const customIcon = L.icon({
    iconUrl: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzYiIGhlaWdodD0iNDgiIHZpZXdCb3g9IjAgMCAzNiA0OCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48ZmlsdGVyIGlkPSJzaGFkb3ciIHg9Ii01MCUiIHk9Ii01MCUiIHdpZHRoPSIyMDAlIiBoZWlnaHQ9IjIwMCUiPjxmZUdhdXNzaWFuQmx1ciBpbj0iU291cmNlQWxwaGEiIHN0ZERldmlhdGlvbj0iMiIvPjxmZU9mZnNldCBkeD0iMCIgZHk9IjIiIHJlc3VsdD0ib2Zmc2V0Ymx1ciIvPjxmZUZsb29kIGZsb29kLWNvbG9yPSIjMDAwMDAwIiBmbG9vZC1vcGFjaXR5PSIwLjMiLz48ZmVDb21wb3NpdGUgaW4yPSJvZmZzZXRibHVyIiBvcGVyYXRvcj0iaW4iLz48ZmVNZXJnZT48ZmVNZXJnZU5vZGUvPjxmZU1lcmdlTm9kZSBpbj0iU291cmNlR3JhcGhpYyIvPjwvZmVNZXJnZT48L2ZpbHRlcj48L2RlZnM+PHBhdGggZD0iTTE4IDJDMTAuMjcgMiA0IDguMjcgNCAxNmMwIDkuNjMgMTQgMjggMTQgMjhzMTQtMTguMzcgMTQtMjhjMC03LjczLTYuMjctMTQtMTQtMTR6bTAgMTljLTIuNzYgMC01LTIuMjQtNS01czIuMjQtNSA1LTUgNSAyLjI0IDUgNS0yLjI0IDUtNSA1eiIgZmlsbD0iI0VGNDQ0NCIgZmlsdGVyPSJ1cmwoI3NoYWRvdykiLz48Y2lyY2xlIGN4PSIxOCIgY3k9IjE2IiByPSI0IiBmaWxsPSIjRkZGRkZGIi8+PC9zdmc+',
    iconSize: [36, 48],
    iconAnchor: [18, 48],
    popupAnchor: [0, -48]
});

// Tọa độ homestay
const lat = <?php echo e($homestay->latitude); ?>;
const lng = <?php echo e($homestay->longitude); ?>;

// Hàm mở Google Maps chỉ đường
function openGoogleMaps() {
    // Tự động phát hiện thiết bị
    const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
    
    if (isMobile) {
        // Mở Google Maps app trên mobile
        window.open(`https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`, '_blank');
    } else {
        // Mở Google Maps web trên desktop
        window.open(`https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`, '_blank');
    }
}

const marker = L.marker([lat, lng], {
    icon: customIcon,
    riseOnHover: true
}).addTo(map);

// Click vào marker để mở Google Maps
marker.on('click', function() {
    openGoogleMaps();
});

// Popup với nút chỉ đường
marker.bindPopup(`
    <div class="popup-content">
        <strong style="font-size: 15px; color: #2c3e50; display: block; margin-bottom: 8px;">
            🏠 <?php echo e($homestay->name); ?>

        </strong>
        <p style="font-size: 13px; color: #7f8c8d; margin: 0 0 4px 0; line-height: 1.5;">
            📍 <?php echo e($homestay->address); ?>

        </p>
        <a href="#" class="directions-btn" onclick="event.preventDefault(); openGoogleMaps();">
            🧭 Chỉ đường
        </a>
    </div>
`).openPopup();

L.circle([lat, lng], {
    color: '#EF4444',
    fillColor: '#EF4444',
    fillOpacity: 0.15,
    radius: 100 
}).addTo(map);

L.control.scale({
    imperial: false,
    metric: true,
    position: 'bottomleft'
}).addTo(map);

// Làm hàm openGoogleMaps global để popup có thể gọi
window.openGoogleMaps = openGoogleMaps;
</script>
<?php endif; ?>
<script>
let selectedRoomId = null;
let selectedRoomMaxGuests = 0;

function selectRoom(roomId) {
    document.querySelectorAll('.room-card').forEach(card => card.classList.remove('selected'));
    const card = document.querySelector(`[data-room-id="${roomId}"]`);
    card.classList.add('selected');
    
    selectedRoomId = roomId;
    document.getElementById('selected_room_id').value = roomId;
    
    const name = card.dataset.roomName;
    const price = parseFloat(card.dataset.roomPrice);
    const vipPrice = parseFloat(card.dataset.roomVipPrice);
    
    // ⭐ FIX: Get max guests correctly
    selectedRoomMaxGuests = parseInt(card.dataset.roomMaxGuests);
    
    // ⭐ DEBUG: Log to check
    console.log('Selected room:', {
        id: roomId,
        name: name,
        maxGuests: selectedRoomMaxGuests,
        dataset: card.dataset
    });
    
    // ⭐ Update guests input max attribute
    const guestsInput = document.getElementById('guests');
    if (guestsInput) {
        guestsInput.max = selectedRoomMaxGuests;
        
        // Reset if current value exceeds max
        const currentGuests = parseInt(guestsInput.value) || 1;
        if (currentGuests > selectedRoomMaxGuests) {
            guestsInput.value = selectedRoomMaxGuests;
            showToast(`⚠️ Phòng này chỉ chứa tối đa ${selectedRoomMaxGuests} khách`, 'warning');
        }
    }
    
    document.getElementById('selectedRoomDisplay').innerHTML = `
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-check-circle text-success fs-4"></i>
            <div class="flex-grow-1">
                <strong class="d-block">${name}</strong>
                <small class="text-muted d-block">
                    ${price.toLocaleString()}đ/đêm
                    ${vipPrice !== price ? `<span class="text-warning"> • ${vipPrice.toLocaleString()}đ (cuối tuần)</span>` : ''}
                </small>
                <small class="text-muted">
                    <i class="fas fa-users me-1"></i>Tối đa ${selectedRoomMaxGuests} khách
                </small>
            </div>
        </div>
    `;
    document.getElementById('selectedRoomDisplay').classList.add('success');
    
    document.getElementById('bookButton').disabled = false;
    document.getElementById('bookButton').innerHTML = '<i class="fas fa-calendar-check me-2"></i>Tiếp tục đặt phòng';
    
    calculateTotal();
    
    // Scroll to booking form
    document.querySelector('.booking-sidebar').scrollIntoView({ 
        behavior: 'smooth', 
        block: 'start' 
    });
}

// ⭐ Validate guests input on change
document.getElementById('guests')?.addEventListener('input', function() {
    const value = parseInt(this.value) || 0;
    
    if (!selectedRoomId) {
        this.setCustomValidity('Vui lòng chọn phòng trước');
        return;
    }
    
    // Remove previous error
    this.classList.remove('is-invalid');
    const errorDiv = this.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
        errorDiv.remove();
    }
    
    if (value > selectedRoomMaxGuests) {
        this.setCustomValidity(`Phòng này chỉ chứa tối đa ${selectedRoomMaxGuests} khách`);
        this.classList.add('is-invalid');
        
        // Create error message
        const newErrorDiv = document.createElement('div');
        newErrorDiv.className = 'invalid-feedback d-block';
        newErrorDiv.innerHTML = `<i class="fas fa-exclamation-circle me-1"></i>Phòng này chỉ chứa tối đa <strong>${selectedRoomMaxGuests} khách</strong>`;
        this.parentNode.appendChild(newErrorDiv);
        
    } else if (value < 1) {
        this.setCustomValidity('Số khách phải ít nhất là 1');
        this.classList.add('is-invalid');
        
        const newErrorDiv = document.createElement('div');
        newErrorDiv.className = 'invalid-feedback d-block';
        newErrorDiv.innerHTML = `<i class="fas fa-exclamation-circle me-1"></i>Số khách phải ít nhất là 1`;
        this.parentNode.appendChild(newErrorDiv);
        
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
    }
});

function showRoomDetails(roomId) {
    const modal = new bootstrap.Modal(document.getElementById('roomDetailsModal'));
    document.getElementById('roomDetailsContent').innerHTML = `
        <div class="loading-spinner">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-3">Đang tải thông tin phòng...</p>
        </div>
    `;
    modal.show();
    
    fetch(`/rooms/${roomId}/details`)
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                const r = data.room;
                
                // ⭐ DEBUG: Log room data
                console.log('Room details:', r);
                
                const amenityIcons = {
                    'wifi': 'fas fa-wifi',
                    'tv': 'fas fa-tv',
                    'điều hòa': 'fas fa-snowflake',
                    'ac': 'fas fa-snowflake',
                    'tủ lạnh': 'fas fa-thermometer-half',
                    'bếp': 'fas fa-utensils',
                    'máy giặt': 'fas fa-wind',
                    'ban công': 'fas fa-door-open',
                    'bồn tắm': 'fas fa-bath',
                    'default': 'fas fa-check-circle'
                };
                
                const getAmenityIcon = (amenity) => {
                    const lower = amenity.toLowerCase();
                    for (let key in amenityIcons) {
                        if (lower.includes(key)) return amenityIcons[key];
                    }
                    return amenityIcons['default'];
                };
                
                const amenitiesHTML = r.amenities.length > 0 
                    ? `<div class="amenities-grid">
                        ${r.amenities.map(a => `
                            <div class="amenity-item">
                                <i class="${getAmenityIcon(a)}"></i>
                                <span>${a}</span>
                            </div>
                        `).join('')}
                    </div>`
                    : '<p class="text-muted">Không có thông tin tiện nghi</p>';
                
                document.getElementById('roomDetailsContent').innerHTML = `
                    <div class="room-modal-header">
                        <h3 class="room-modal-title">${r.name}</h3>
                        <span class="room-modal-type">
                            <i class="fas fa-bed me-1"></i>${r.room_type || 'Phòng tiêu chuẩn'}
                        </span>
                    </div>
                    
                    <div class="room-modal-body">
                        <div class="row">
                            <div class="col-lg-7">
                                ${r.description ? `
                                    <p class="room-description">${r.description}</p>
                                ` : ''}
                                
                                <div class="room-info-card">
                                    <div class="info-row">
                                        <span class="info-label">
                                            <i class="fas fa-users"></i>
                                            Số khách
                                        </span>
                                        <span class="info-value">${r.max_guests} người</span>
                                    </div>
                                    
                                    ${r.room_size ? `
                                        <div class="info-row">
                                            <span class="info-label">
                                                <i class="fas fa-ruler-combined"></i>
                                                Diện tích
                                            </span>
                                            <span class="info-value">${r.room_size}m²</span>
                                        </div>
                                    ` : ''}
                                    
                                    <div class="info-row">
                                        <span class="info-label">
                                            <i class="fas fa-door-open"></i>
                                            Còn lại
                                        </span>
                                        <span class="info-value text-success">${r.quantity} phòng</span>
                                    </div>
                                    
                                    ${r.bed_type ? `
                                        <div class="info-row">
                                            <span class="info-label">
                                                <i class="fas fa-bed"></i>
                                                Loại giường
                                            </span>
                                            <span class="info-value">${r.bed_type}</span>
                                        </div>
                                    ` : ''}
                                </div>
                                
                                <h5 class="mt-4 mb-3">
                                    <i class="fas fa-concierge-bell me-2 text-primary"></i>
                                    Tiện nghi phòng
                                </h5>
                                ${amenitiesHTML}
                            </div>
                            
                            <div class="col-lg-5">
                                <h5 class="mb-3">
                                    <i class="fas fa-tag me-2 text-primary"></i>
                                    Giá phòng
                                </h5>
                                
                                <div class="price-section">
                                    <div class="price-label">Giá ngày thường</div>
                                    <div class="price-amount">${Math.round(r.price_per_night).toLocaleString()}đ</div>
                                    <small class="text-muted">/ đêm</small>
                                </div>
                                
                                ${r.vip_price ? `
                                    <div class="price-section price-weekend">
                                        <div class="price-label">Giá cuối tuần</div>
                                        <div class="price-amount">${Math.round(r.vip_price).toLocaleString()}đ</div>
                                        <small class="text-muted">/ đêm</small>
                                    </div>
                                ` : ''}
                                
                                <button class="btn-select-room" onclick="selectRoomFromModal(${r.id})">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Chọn phòng này
                                </button>
                                
                                <div class="alert alert-info mt-3" style="border-radius: 12px; border: 1px solid #bfdbfe;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <small>Giá đã bao gồm thuế và phí dịch vụ</small>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading room details:', error);
            document.getElementById('roomDetailsContent').innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h5>Đã có lỗi xảy ra</h5>
                </div>
            `;
        });
}

function selectRoomFromModal(roomId) {
    selectRoom(roomId);
    
    const modalElement = document.getElementById('roomDetailsModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) {
        modal.hide();
    }
    
    showToast('✓ Đã chọn phòng thành công!');
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    
    const bgColor = type === 'success' 
        ? 'linear-gradient(135deg, #10b981, #059669)' 
        : 'linear-gradient(135deg, #f59e0b, #d97706)';
    
    toast.innerHTML = `
        <div class="toast-content" style="background: ${bgColor}">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
        </div>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideIn 0.3s ease-out reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function calculateTotal() {
    const checkIn = document.getElementById('check_in').value;
    const checkOut = document.getElementById('check_out').value;
    
    if(!checkIn || !checkOut || !selectedRoomId) {
        document.getElementById('bookingSummary').style.display = 'none';
        return;
    }
    
    const card = document.querySelector(`[data-room-id="${selectedRoomId}"]`);
    const weekdayPrice = parseFloat(card.dataset.roomPrice);
    const weekendPrice = parseFloat(card.dataset.roomVipPrice);
    
    const nights = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000*60*60*24));
    if(nights <= 0) return;
    
    let weekdayNights = 0, weekendNights = 0;
    let d = new Date(checkIn);
    for(let i = 0; i < nights; i++) {
        (d.getDay() === 0 || d.getDay() === 6) ? weekendNights++ : weekdayNights++;
        d.setDate(d.getDate() + 1);
    }
    
    const total = (weekdayNights * weekdayPrice) + (weekendNights * weekendPrice);
    
    document.getElementById('total_price_input').value = total;
    document.getElementById('price_breakdown_input').value = JSON.stringify({
        weekdayNights, weekendNights, weekdayPrice, weekendPrice, grandTotal: total
    });
    
    document.getElementById('bookingSummary').innerHTML = `
        <h6 class="mb-3"><i class="fas fa-receipt me-2"></i>Chi tiết thanh toán</h6>
        ${weekdayNights > 0 ? `
        <div class="summary-item">
            <div class="d-flex justify-content-between">
                <span><i class="fas fa-calendar-day me-2"></i>${weekdayNights} đêm thường</span>
                <strong>${(weekdayNights * weekdayPrice).toLocaleString()}đ</strong>
            </div>
        </div>` : ''}
        ${weekendNights > 0 ? `
        <div class="summary-item">
            <div class="d-flex justify-content-between">
                <span><i class="fas fa-calendar-week me-2"></i>${weekendNights} đêm cuối tuần</span>
                <strong>${(weekendNights * weekendPrice).toLocaleString()}đ</strong>
            </div>
        </div>` : ''}
        <div class="summary-total">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Tổng cộng</small>
                    <div class="fw-bold"><i class="fas fa-moon me-1"></i>${nights} đêm</div>
                </div>
                <h3 class="mb-0">${total.toLocaleString()}đ</h3>
            </div>
        </div>
    `;
    document.getElementById('bookingSummary').style.display = 'block';
}

document.getElementById('check_in')?.addEventListener('change', function() {
    const d = new Date(this.value);
    d.setDate(d.getDate() + 1);
    document.getElementById('check_out').min = d.toISOString().split('T')[0];
    calculateTotal();
});

document.getElementById('check_out')?.addEventListener('change', calculateTotal);

// ⭐ Validate form before submit
document.getElementById('bookingForm')?.addEventListener('submit', function(e) {
    if(!selectedRoomId) {
        e.preventDefault();
        showToast('⚠️ Vui lòng chọn phòng!', 'warning');
        return;
    }
    
    const guests = parseInt(document.getElementById('guests').value) || 0;
    
    if (guests > selectedRoomMaxGuests) {
        e.preventDefault();
        showToast(`⚠️ Phòng này chỉ chứa tối đa ${selectedRoomMaxGuests} khách!`, 'warning');
        document.getElementById('guests').focus();
        document.getElementById('guests').classList.add('is-invalid');
        return;
    }
    
    if (guests < 1) {
        e.preventDefault();
        showToast('⚠️ Số khách phải ít nhất là 1!', 'warning');
        document.getElementById('guests').focus();
        document.getElementById('guests').classList.add('is-invalid');
        return;
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/homestays/show.blade.php ENDPATH**/ ?>