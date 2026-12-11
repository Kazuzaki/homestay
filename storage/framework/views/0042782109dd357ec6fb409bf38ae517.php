

<?php $__env->startSection('title', 'Trang chủ - Homestay Ngọc Khánh'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Hero Section - Premium Design */
    .hero-section {
        position: relative;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 8rem 0 12rem;
        margin: -2rem -15px 0;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,165.3C384,171,480,149,576,144C672,139,768,149,864,138.7C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        animation: wave 15s ease-in-out infinite;
    }
    
    @keyframes wave {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(-50px); }
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: 4rem;
        font-weight: 800;
        color: white;
        margin-bottom: 1.5rem;
        line-height: 1.2;
        text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    .hero-subtitle {
        font-size: 1.5rem;
        color: rgba(255,255,255,0.95);
        margin-bottom: 3rem;
        font-weight: 300;
    }
    
    /* Search Card - Floating Design */
    .search-card {
        position: relative;
        background: white;
        border-radius: 32px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        padding: 2.5rem;
        margin-top: -8rem;
        z-index: 10;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }
    
    .search-card .form-control,
    .search-card .form-select {
        border: 2px solid #e5e7eb;
        border-radius: 16px;
        padding: 1rem 1.5rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .search-card .form-control:focus,
    .search-card .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    .search-btn {
        background: var(--gradient-primary);
        border: none;
        border-radius: 16px;
        padding: 1rem 3rem;
        font-size: 1.125rem;
        font-weight: 700;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
    }
    
    .search-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.5);
    }
    
    /* Section Title */
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 80px;
        height: 4px;
        background: var(--gradient-gold);
        border-radius: 2px;
    }
    
    .section-subtitle {
        font-size: 1.25rem;
        color: var(--gray);
        margin-bottom: 3rem;
    }
    
    /* Featured Card - Premium Style */
    .featured-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        position: relative;
    }
    
    .featured-card:hover {
        transform: translateY(-16px);
        box-shadow: var(--shadow-xl);
    }
    
    .featured-image {
        position: relative;
        height: 280px;
        overflow: hidden;
    }
    
    .featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .featured-card:hover .featured-image img {
        transform: scale(1.15);
    }
    
    .featured-badge {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: var(--gradient-gold);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 100px;
        font-weight: 700;
        font-size: 0.875rem;
        box-shadow: 0 4px 16px rgba(245, 158, 11, 0.5);
        z-index: 2;
        animation: pulse-glow 3s ease-in-out infinite;
    }
    
    @keyframes pulse-glow {
        0%, 100% { transform: scale(1); box-shadow: 0 4px 16px rgba(245, 158, 11, 0.5); }
        50% { transform: scale(1.05); box-shadow: 0 8px 24px rgba(245, 158, 11, 0.7); }
    }
    
    .featured-content {
        padding: 2rem;
    }
    
    .featured-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.75rem;
        line-height: 1.4;
        transition: color 0.3s ease;
    }
    
    .featured-card:hover .featured-title {
        color: var(--primary);
    }
    
    .featured-location {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray);
        margin-bottom: 1.25rem;
        font-size: 0.95rem;
    }
    
    .rating-display {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    
    .stars {
        color: #fbbf24;
        font-size: 1.125rem;
    }
    
    .rating-score {
        font-weight: 700;
        font-size: 1.125rem;
        color: var(--dark);
    }
    
    .rating-count {
        color: var(--gray);
        font-size: 0.875rem;
    }
    
    .tags-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }
    
    .tag-badge {
        padding: 0.5rem 1rem;
        background: #eff6ff;
        color: #3b82f6;
        border-radius: 100px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .view-btn {
        width: 100%;
        padding: 1rem;
        background: var(--gradient-primary);
        border: none;
        border-radius: 16px;
        color: white;
        font-weight: 700;
        font-size: 1.0625rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }
    
    .view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    /* Features Section */
    .features-section {
        background: linear-gradient(180deg, #f8fafc 0%, white 100%);
        padding: 6rem 0;
        margin: 4rem -15px 0;
    }
    
    .feature-card {
        text-align: center;
        padding: 3rem 2rem;
        background: white;
        border-radius: 24px;
        box-shadow: var(--shadow-sm);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
    }
    
    .feature-card:hover {
        transform: translateY(-12px);
        box-shadow: var(--shadow-xl);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 2rem;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: white;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        transition: all 0.4s ease;
    }
    
    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.5);
    }
    
    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1rem;
    }
    
    .feature-description {
        color: var(--gray);
        line-height: 1.6;
        font-size: 1rem;
    }
    
    /* Stats Section */
    .stats-section {
        background: var(--gradient-primary);
        padding: 4rem 0;
        margin: 4rem -15px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .stats-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,165.3C384,171,480,149,576,144C672,139,768,149,864,138.7C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>') no-repeat top;
        background-size: cover;
    }
    
    .stat-item {
        text-align: center;
        position: relative;
        z-index: 2;
    }
    
    .stat-number {
        font-size: 4rem;
        font-weight: 800;
        font-family: 'Playfair Display', serif;
        margin-bottom: 0.5rem;
        text-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .stat-label {
        font-size: 1.25rem;
        font-weight: 500;
        opacity: 0.95;
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #f8fafc 0%, white 100%);
        padding: 6rem 0;
        margin: 4rem -15px 0;
        text-align: center;
    }
    
    .cta-title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1.5rem;
    }
    
    .cta-subtitle {
        font-size: 1.25rem;
        color: var(--gray);
        margin-bottom: 3rem;
    }
    
    .cta-btn {
        padding: 1.25rem 3.5rem;
        font-size: 1.25rem;
        background: var(--gradient-primary);
        border: none;
        border-radius: 100px;
        color: white;
        font-weight: 700;
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.4);
        transition: all 0.4s ease;
    }
    
    .cta-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 48px rgba(102, 126, 234, 0.5);
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.125rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .search-card {
            padding: 1.5rem;
            margin-top: -4rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
        }
        
        .cta-title {
            font-size: 2rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="hero-title" data-aos="fade-down">
                Trải Nghiệm <br>Homestay Tuyệt Vời
            </h1>
            <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">
                Khám phá những homestay tuyệt vời với giá tốt nhất tại Việt Nam
            </p>
        </div>
    </div>
</div>

<!-- Search Card -->
<div class="container">
    <div class="search-card" data-aos="fade-up" data-aos-delay="200">
        <form action="<?php echo e(route('homestays.index')); ?>" method="GET">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold mb-2">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>Thành phố
                    </label>
                    <select name="city" class="form-select">
                        <option value="">Tất cả thành phố</option>
                        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($city); ?>"><?php echo e($city); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
              
                
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold mb-2">
                        <i class="fas fa-users text-primary me-2"></i>Số khách
                    </label>
                    <input type="number" 
                           name="guests" 
                           class="form-control" 
                           placeholder="2 khách"
                           min="1"
                           value="1">
                </div>
                
                <div class="col-12">
                    <button type="submit" class="search-btn w-100">
                        <i class="fas fa-search me-2"></i>
                        Tìm kiếm ngay
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Featured Homestays Section -->
<div class="container mt-5 pt-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-title">
            <i class="fas fa-star text-warning me-3"></i>
            Homestay Nổi Bật
        </h2>
        <p class="section-subtitle">
            Những lựa chọn được yêu thích nhất từ khách hàng
        </p>
    </div>

    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $homestay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
            <article class="featured-card">
                <div class="featured-image">
                    <?php if($homestay->images->count() > 0): ?>
                        <img src="<?php echo e(asset('storage/' . $homestay->images->first()->image_url)); ?>" 
                             alt="<?php echo e($homestay->name); ?>">
                    <?php else: ?>
                        <div style="width:100%;height:100%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-home fa-4x text-white opacity-25"></i>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($homestay->is_featured): ?>
                        <div class="featured-badge">
                            <i class="fas fa-star me-1"></i>Nổi bật
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="featured-content">
                    <h3 class="featured-title"><?php echo e($homestay->name); ?></h3>
                    
                    <div class="featured-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo e($homestay->address); ?>, <?php echo e($homestay->city); ?></span>
                    </div>
                    
                    <div class="rating-display">
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= $homestay->rating_average): ?>
                                    <i class="fas fa-star"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-score"><?php echo e(number_format($homestay->rating_average, 1)); ?></span>
                        <span class="rating-count">(<?php echo e($homestay->total_reviews); ?> đánh giá)</span>
                    </div>
                    
                    <div class="tags-container">
                        <?php $__currentLoopData = $homestay->tags->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="tag-badge">
                                <?php if($tag->icon): ?>
                                    <i class="<?php echo e($tag->icon); ?> me-1"></i>
                                <?php endif; ?>
                                <?php echo e($tag->name); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($homestay->tags->count() > 3): ?>
                            <span class="tag-badge">
                                +<?php echo e($homestay->tags->count() - 3); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <a href="<?php echo e(route('homestays.show', $homestay->id)); ?>" class="view-btn">
                        Xem chi tiết
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-home fa-4x text-muted mb-3"></i>
                <p class="text-muted">Chưa có homestay nổi bật nào.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <?php if($featured->count() > 0): ?>
    <div class="text-center mt-5" data-aos="fade-up">
        <a href="<?php echo e(route('homestays.index')); ?>" class="btn btn-outline-primary btn-lg px-5 py-3">
            <i class="fas fa-th me-2"></i>
            Xem tất cả homestay
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Stats Section -->
<div class="stats-section" data-aos="fade-up">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Homestay</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Khách hàng</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Thành phố</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">4.8★</div>
                    <div class="stat-label">Đánh giá TB</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Tại Sao Chọn Chúng Tôi?</h2>
            <p class="section-subtitle">
                Những lý do khiến hàng nghìn khách hàng tin tưởng
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="feature-title">Nhiều Lựa Chọn</h3>
                    <p class="feature-description">
                        Hàng trăm homestay chất lượng cao trên khắp cả nước
                    </p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h3 class="feature-title">Giá Tốt Nhất</h3>
                    <p class="feature-description">
                        Cam kết giá cạnh tranh nhất thị trường, không phí ẩn
                    </p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">An Toàn Bảo Mật</h3>
                    <p class="feature-description">
                        Thanh toán qua VNPay - bảo mật tuyệt đối 100%
                    </p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Hỗ Trợ 24/7</h3>
                    <p class="feature-description">
                        Đội ngũ CSKH luôn sẵn sàng hỗ trợ mọi lúc mọi nơi
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-section">
    <div class="container" data-aos="zoom-in">
        <h2 class="cta-title">Bắt Đầu Hành Trình Của Bạn</h2>
        <p class="cta-subtitle">
            Hàng nghìn homestay đang chờ đón bạn khám phá
        </p>
        <a href="<?php echo e(route('homestays.index')); ?>" class="cta-btn">
            <i class="fas fa-compass me-2"></i>
            Khám Phá Ngay
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/home.blade.php ENDPATH**/ ?>