

<?php $__env->startSection('title', 'Khám Phá Homestay - Ngọc Khánh'); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Crimson+Pro:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {
    font-family: 'Inter', sans-serif;
}

:root {
    --color-primary: #3b82f6;
    --color-secondary: #8b5cf6;
    --color-accent: #f59e0b;
    --color-dark: #1e293b;
    --color-light: #f8fafc;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
    --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
    --shadow-lg: 0 10px 25px rgba(0,0,0,0.15);
    --shadow-xl: 0 20px 40px rgba(0,0,0,0.2);
}

body {
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}

/* Hero Section */
.hero-wrapper {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 5rem 0 8rem;
    margin-bottom: -4rem;
    overflow: hidden;
}

.hero-wrapper::before {
    content: '';
    position: absolute;
    width: 150%;
    height: 150%;
    background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
    animation: float 20s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    33% { transform: translate(30px, -30px) rotate(120deg); }
    66% { transform: translate(-20px, 20px) rotate(240deg); }
}

.hero-title {
    font-family: 'Crimson Pro', serif;
    font-size: 4rem;
    font-weight: 700;
    color: white;
    margin-bottom: 1.5rem;
    text-shadow: 0 4px 20px rgba(0,0,0,0.2);
    letter-spacing: -0.02em;
}

.hero-subtitle {
    font-size: 1.375rem;
    color: rgba(255,255,255,0.95);
    font-weight: 300;
    max-width: 600px;
    margin: 0 auto;
}

/* Filter Card */
.filter-wrapper {
    position: relative;
    z-index: 10;
}

.filter-card {
    background: white;
    border-radius: 32px;
    box-shadow: var(--shadow-xl);
    border: 1px solid rgba(0,0,0,0.05);
    padding: 2.5rem;
    backdrop-filter: blur(10px);
}

.filter-section-title {
    font-weight: 700;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--color-dark);
    margin-bottom: 1rem;
}

.form-control, .form-select {
    border: 2px solid #e5e7eb;
    border-radius: 16px;
    padding: 0.875rem 1.25rem;
    font-size: 1rem;
    transition: all 0.2s ease;
    background: white;
}

.form-control:focus, .form-select:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    outline: none;
}

/* Custom Checkbox Tags */
.amenity-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.amenity-checkbox {
    position: relative;
}

.amenity-checkbox input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.amenity-checkbox label {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: #f1f5f9;
    border: 2px solid transparent;
    border-radius: 100px;
    cursor: pointer;
    font-weight: 500;
    font-size: 0.9375rem;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    user-select: none;
}

.amenity-checkbox label:hover {
    background: #e2e8f0;
    transform: translateY(-2px);
}

.amenity-checkbox input:checked + label {
    background: var(--color-primary);
    color: white;
    border-color: var(--color-primary);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

/* Buttons */
.btn-search {
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    border: none;
    padding: 1rem 3rem;
    border-radius: 100px;
    color: white;
    font-weight: 600;
    font-size: 1.0625rem;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    transition: all 0.3s ease;
}

.btn-search:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(59, 130, 246, 0.4);
    color: white;
}

.btn-reset {
    padding: 1rem 2rem;
    border: 2px solid #e5e7eb;
    border-radius: 100px;
    background: white;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-reset:hover {
    border-color: var(--color-dark);
    background: var(--color-dark);
    color: white;
}

/* Results Section */
.results-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 3rem 0 2rem;
}

.results-count {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1.75rem;
    background: white;
    border-radius: 100px;
    box-shadow: var(--shadow-sm);
    font-weight: 600;
    font-size: 1.0625rem;
}

/* Homestay Card */
.homestay-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 2rem;
    margin-bottom: 4rem;
}

.homestay-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(0,0,0,0.04);
    position: relative;
}

.homestay-card:hover {
    transform: translateY(-12px);
    box-shadow: var(--shadow-xl);
}

.card-image-container {
    position: relative;
    height: 300px;
    overflow: hidden;
}

.card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.homestay-card:hover .card-image {
    transform: scale(1.08);
}

.featured-tag {
    position: absolute;
    top: 1.25rem;
    right: 1.25rem;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: white;
    padding: 0.625rem 1.25rem;
    border-radius: 100px;
    font-weight: 700;
    font-size: 0.875rem;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.5);
    backdrop-filter: blur(8px);
    animation: pulse-soft 3s ease-in-out infinite;
}

@keyframes pulse-soft {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.card-content {
    padding: 1.75rem;
}

.card-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 0.75rem;
    line-height: 1.3;
}

.card-location {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
    font-size: 0.9375rem;
    margin-bottom: 1.25rem;
}

.rating-container {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

.stars {
    color: #fbbf24;
    font-size: 1rem;
}

.rating-value {
    font-weight: 700;
    font-size: 1.125rem;
    color: var(--color-dark);
}

.rating-reviews {
    color: #94a3b8;
    font-size: 0.875rem;
}

.amenities-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.25rem;
}

.amenity-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.875rem;
    background: #eff6ff;
    color: #3b82f6;
    border-radius: 100px;
    font-size: 0.8125rem;
    font-weight: 500;
}

.room-count {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.875rem 1.25rem;
    background: #f8fafc;
    border-radius: 16px;
    margin-bottom: 1.25rem;
}

.room-count-icon {
    color: var(--color-primary);
}

.btn-view {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    border: none;
    border-radius: 16px;
    color: white;
    font-weight: 600;
    font-size: 1.0625rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.625rem;
}

.btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
    color: white;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 6rem 2rem;
    background: white;
    border-radius: 32px;
    box-shadow: var(--shadow-md);
}

.empty-icon {
    font-size: 6rem;
    color: #cbd5e1;
    margin-bottom: 2rem;
}

.empty-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 1rem;
}

.empty-description {
    font-size: 1.125rem;
    color: #64748b;
    margin-bottom: 2rem;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.pagination .page-link {
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 0.75rem 1.25rem;
    color: var(--color-dark);
    font-weight: 600;
    transition: all 0.2s ease;
    background: white;
}

.pagination .page-link:hover {
    background: var(--color-primary);
    border-color: var(--color-primary);
    color: white;
    transform: translateY(-2px);
}

.pagination .page-item.active .page-link {
    background: var(--color-primary);
    border-color: var(--color-primary);
    color: white;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .homestay-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-card {
        padding: 1.5rem;
        border-radius: 24px;
    }
}
.pagination ul,
.pagination li {
    list-style: none !important;
}

</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<div class="hero-wrapper">
    <div class="container">
        <div class="text-center position-relative">
            <h1 class="hero-title">Khám Phá Homestay Của Bạn</h1>
            <p class="hero-subtitle">
                Tìm kiếm nơi lưu trú hoàn hảo cho chuyến đi đáng nhớ của bạn
            </p>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <!-- Filter Section -->
    <div class="filter-wrapper">
        <div class="filter-card">
            <form action="<?php echo e(route('homestays.index')); ?>" method="GET">
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <label class="filter-section-title">
                            <i class="fas fa-map-marker-alt me-2"></i>Thành phố
                        </label>
                        
<select name="city" class="form-select">
    <option value="">Tất cả thành phố</option>
    
    
    <?php if(isset($cities) && $cities->count() > 0): ?>
        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($city); ?>" <?php echo e(request('city') == $city ? 'selected' : ''); ?>>
                <?php echo e($city); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        
        <option disabled>Không có thành phố nào</option>
    <?php endif; ?>
</select>


<?php if(config('app.debug')): ?>
    <small class="text-muted d-block mt-1">
        Debug: Tìm thấy <?php echo e(isset($cities) ? $cities->count() : 0); ?> thành phố
    </small>
<?php endif; ?>

                    </div>

                    <div class="col-md-2">
                        <label class="filter-section-title">
                            <i class="fas fa-users me-2"></i>Số khách
                        </label>
                        <input type="number" 
                               name="guests" 
                               class="form-control" 
                               value="<?php echo e(request('guests', 1)); ?>"
                               min="1"
                               placeholder="2">
                    </div>

                    <div class="col-md-3">
                        <label class="filter-section-title">
                            <i class="fas fa-sort me-2"></i>Sắp xếp
                        </label>
                        <select name="sort" class="form-select">
                            <option value="">Mặc định</option>
                            <option value="rating" <?php echo e(request('sort') == 'rating' ? 'selected' : ''); ?>>
                                Đánh giá cao nhất
                            </option>
                            <option value="reviews" <?php echo e(request('sort') == 'reviews' ? 'selected' : ''); ?>>
                                Nhiều đánh giá
                            </option>
                            <option value="featured" <?php echo e(request('sort') == 'featured' ? 'selected' : ''); ?>>
                                Nổi bật
                            </option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="filter-section-title">
                        <i class="fas fa-tags me-2"></i>Tiện nghi
                    </label>
                    <div class="amenity-filters">
                        <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="amenity-checkbox">
                            <input type="checkbox" 
                                   name="tags[]" 
                                   value="<?php echo e($tag->id); ?>"
                                   id="tag<?php echo e($tag->id); ?>"
                                   <?php echo e(in_array($tag->id, request('tags', [])) ? 'checked' : ''); ?>>
                            <label for="tag<?php echo e($tag->id); ?>">
                                <?php if($tag->icon): ?>
                                    <i class="<?php echo e($tag->icon); ?>"></i>
                                <?php endif; ?>
                                <?php echo e($tag->name); ?>

                            </label>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-search">
                        <i class="fas fa-search me-2"></i>Tìm kiếm
                    </button>
                    <a href="<?php echo e(route('homestays.index')); ?>" class="btn btn-reset">
                        <i class="fas fa-redo me-2"></i>Đặt lại
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Header -->
    <div class="results-header">
        <div class="results-count">
            <i class="fas fa-home" style="color: var(--color-primary);"></i>
            <span><?php echo e($homestays->total()); ?> homestay</span>
        </div>
    </div>

    <!-- Homestays Grid -->
    <?php if($homestays->count() > 0): ?>
    <div class="homestay-grid">
        <?php $__currentLoopData = $homestays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $homestay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="homestay-card">
            <div class="card-image-container">
                <?php if($homestay->images->where('is_primary', true)->first()): ?>
                    <img src="<?php echo e(asset('storage/' . $homestay->images->where('is_primary', true)->first()->image_url)); ?>" 
                         class="card-image" 
                         alt="<?php echo e($homestay->name); ?>">
                <?php elseif($homestay->images->first()): ?>
                    <img src="<?php echo e(asset('storage/' . $homestay->images->first()->image_url)); ?>" 
                         class="card-image" 
                         alt="<?php echo e($homestay->name); ?>">
                <?php else: ?>
                    <div class="card-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-home fa-4x text-white" style="opacity: 0.3;"></i>
                    </div>
                <?php endif; ?>
                
                <?php if($homestay->is_featured): ?>
                    <div class="featured-tag">
                        <i class="fas fa-star me-1"></i>Nổi bật
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-content">
                <h2 class="card-title"><?php echo e($homestay->name); ?></h2>
                
                <div class="card-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo e($homestay->address); ?>, <?php echo e($homestay->city); ?></span>
                </div>
                
                <div class="rating-container">
                    <div class="stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $homestay->rating_average): ?>
                                <i class="fas fa-star"></i>
                            <?php else: ?>
                                <i class="far fa-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-value"><?php echo e(number_format($homestay->rating_average, 1)); ?></span>
                    <span class="rating-reviews">(<?php echo e($homestay->total_reviews); ?>)</span>
                </div>
                
                <div class="amenities-preview">
                    <?php $__currentLoopData = $homestay->tags->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="amenity-badge">
                            <?php if($tag->icon): ?>
                                <i class="<?php echo e($tag->icon); ?>"></i>
                            <?php endif; ?>
                            <?php echo e($tag->name); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($homestay->tags->count() > 3): ?>
                        <span class="amenity-badge">
                            +<?php echo e($homestay->tags->count() - 3); ?>

                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="room-count">
                    <i class="fas fa-door-open room-count-icon"></i>
                    <span><strong><?php echo e($homestay->total_rooms); ?></strong> phòng</span>
                </div>
                
                <a href="<?php echo e(route('homestays.show', $homestay->id)); ?>" class="btn btn-view">
                    Xem chi tiết
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-search"></i>
        </div>
        <h3 class="empty-title">Không tìm thấy kết quả</h3>
        <p class="empty-description">
            Thử thay đổi bộ lọc hoặc tìm kiếm với điều kiện khác
        </p>
        <a href="<?php echo e(route('homestays.index')); ?>" class="btn btn-search">
            <i class="fas fa-redo me-2"></i>Xem tất cả homestay
        </a>
    </div>
    <?php endif; ?>

    <!-- Pagination -->
   
    <div class="pagination">
        <?php echo e($homestays->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/homestays/index.blade.php ENDPATH**/ ?>