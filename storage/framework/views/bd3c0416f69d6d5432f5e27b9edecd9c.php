

<?php $__env->startSection('title', 'Đặt phòng của tôi - Homestay Ngọc Khánh'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .bookings-header {
        background: var(--gradient-primary);
        padding: 3rem 0 8rem;
        margin: -2rem -15px 0;
        position: relative;
        overflow: hidden;
    }
    
    .bookings-header::before {
        content: '';
        position: absolute;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: float 20s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        50% { transform: translate(50px, 50px) rotate(180deg); }
    }
    
    .bookings-title {
        color: white;
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        text-shadow: 0 2px 20px rgba(0,0,0,0.2);
    }
    
    .bookings-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 1.25rem;
        position: relative;
    }
    
    .filter-tabs-wrapper {
        position: relative;
        margin-top: -5rem;
        margin-bottom: 2rem;
    }
    
    .filter-tabs {
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow-xl);
        padding: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
    }
    
    .filter-tab {
        flex: 1;
        min-width: 150px;
        padding: 1rem 1.5rem;
        border: 2px solid #e5e7eb;
        border-radius: 16px;
        background: white;
        color: var(--dark);
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .filter-tab:hover {
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.2);
    }
    
    .filter-tab.active {
        background: var(--gradient-primary);
        color: white;
        border-color: transparent;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
    }
    
    .filter-tab .badge {
        margin-left: 0.5rem;
        padding: 0.25rem 0.75rem;
    }
    
    .filter-tab.active .badge {
        background: rgba(255,255,255,0.3) !important;
    }
    
    .booking-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }
    
    .booking-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-xl);
    }
    
    .booking-image {
        position: relative;
        height: 200px;
        overflow: hidden;
    }
    
    .booking-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .booking-card:hover .booking-image img {
        transform: scale(1.1);
    }
    
    .booking-status-overlay {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 2;
    }
    
    .booking-content {
        padding: 1.75rem;
    }
    
    .booking-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.75rem;
        transition: color 0.3s ease;
    }
    
    .booking-title:hover {
        color: var(--primary);
    }
    
    .booking-location {
        color: var(--gray);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
        font-size: 0.95rem;
    }
    
    .booking-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem;
        background: #f8fafc;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .detail-item:hover {
        background: #eff6ff;
        transform: translateX(5px);
    }
    
    .detail-item i {
        color: var(--primary);
        font-size: 1.25rem;
        width: 24px;
        text-align: center;
    }
    
    .detail-label {
        font-size: 0.875rem;
        color: var(--gray);
        display: block;
    }
    
    .detail-value {
        font-weight: 600;
        color: var(--dark);
    }
    
    .booking-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 100px;
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: var(--dark);
        border: 2px dashed #cbd5e1;
    }
    
    .booking-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 1.75rem;
        background: #f8fafc;
        border-top: 1px solid #e5e7eb;
    }
    
    .booking-price {
        display: flex;
        flex-direction: column;
    }
    
    .price-label {
        font-size: 0.875rem;
        color: var(--gray);
        margin-bottom: 0.25rem;
    }
    
    .price-value {
        font-size: 2rem;
        font-weight: 800;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .booking-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .booking-actions .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .booking-actions .btn:hover {
        transform: translateY(-2px);
    }
    
    .status-badge {
        padding: 0.5rem 1.25rem;
        border-radius: 100px;
        font-weight: 700;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .status-badge i {
        font-size: 0.75rem;
    }
    
    .status-badge.pending {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }
    
    .status-badge.confirmed {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }
    
    .status-badge.checked-in {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }
    
    .status-badge.checked-out {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        color: #3730a3;
    }
    
    .status-badge.cancelled {
        background: linear-gradient(135deg, #fecaca, #fca5a5);
        color: #991b1b;
    }
    
    .payment-badge {
        padding: 0.5rem 1.25rem;
        border-radius: 100px;
        font-weight: 600;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }
    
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
        animation: bounce 2s ease-in-out infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
    
    .empty-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1rem;
    }
    
    .empty-description {
        font-size: 1.125rem;
        color: var(--gray);
        margin-bottom: 2rem;
    }
    
    /* Review Modal */
    .star-rating-input {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 0.5rem;
        font-size: 3rem;
        margin: 1rem 0;
    }
    
    .star-rating-input input {
        display: none;
    }
    
    .star-rating-input label {
        color: #e5e7eb;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .star-rating-input label:hover,
    .star-rating-input label:hover ~ label,
    .star-rating-input input:checked ~ label {
        color: #fbbf24;
        transform: scale(1.1);
    }
    
    .star-rating-input label:hover {
        transform: scale(1.2);
    }
    
    @media (max-width: 768px) {
        .bookings-title {
            font-size: 2rem;
        }
        
        .filter-tabs {
            flex-direction: column;
        }
        
        .filter-tab {
            min-width: 100%;
        }
        
        .booking-details {
            grid-template-columns: 1fr;
        }
        
        .booking-footer {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }
        
        .booking-actions {
            width: 100%;
        }
        
        .booking-actions .btn {
            flex: 1;
        }
    }
    .char-counter {
    font-size: 0.875rem;
    color: #64748b;
    margin-top: 0.5rem;
    text-align: right;
}

.char-counter.valid {
    color: #10b981;
}

.char-counter.invalid {
    color: #ef4444;
}

.review-textarea.is-invalid {
    border-color: #ef4444 !important;
    background-image: none;
}

.review-textarea.is-valid {
    border-color: #10b981 !important;
    background-image: none;
}

.invalid-feedback {
    display: block;
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

.valid-feedback {
    display: block;
    color: #10b981;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}
</style>
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Header Section -->
<div class="bookings-header">
    <div class="container text-center">
        <h1 class="bookings-title" data-aos="fade-down">
            <i class="fas fa-calendar-check me-3"></i>
            Đặt phòng của tôi
        </h1>
        <p class="bookings-subtitle" data-aos="fade-up" data-aos-delay="100">
            Quản lý và theo dõi tất cả các đặt phòng của bạn
        </p>
    </div>
</div>

<div class="container">
    <!-- Filter Tabs -->
    <div class="filter-tabs-wrapper" data-aos="fade-up">
        <div class="filter-tabs">
            <button class="filter-tab <?php echo e(!request('status') ? 'active' : ''); ?>" 
                    onclick="window.location.href='<?php echo e(route('bookings.index')); ?>'">
                <div>Tất cả</div>
                <span class="badge bg-secondary"><?php echo e($counts['all'] ?? 0); ?></span>
            </button>
            
            <button class="filter-tab <?php echo e(request('status') == 'pending' ? 'active' : ''); ?>" 
                    onclick="window.location.href='<?php echo e(route('bookings.index', ['status' => 'pending'])); ?>'">
                <div>Chờ xác nhận</div>
                <span class="badge bg-warning"><?php echo e($counts['pending'] ?? 0); ?></span>
            </button>
            
            <button class="filter-tab <?php echo e(request('status') == 'confirmed' ? 'active' : ''); ?>" 
                    onclick="window.location.href='<?php echo e(route('bookings.index', ['status' => 'confirmed'])); ?>'">
                <div>Đã xác nhận</div>
                <span class="badge bg-info"><?php echo e($counts['confirmed'] ?? 0); ?></span>
            </button>
            
            <button class="filter-tab <?php echo e(request('status') == 'checked_in' ? 'active' : ''); ?>" 
                    onclick="window.location.href='<?php echo e(route('bookings.index', ['status' => 'checked_in'])); ?>'">
                <div>Đang ở</div>
                <span class="badge bg-success"><?php echo e($counts['checked_in'] ?? 0); ?></span>
            </button>
            
            <button class="filter-tab <?php echo e(request('status') == 'checked_out' ? 'active' : ''); ?>" 
                    onclick="window.location.href='<?php echo e(route('bookings.index', ['status' => 'checked_out'])); ?>'">
                <div>Hoàn thành</div>
                <span class="badge bg-primary"><?php echo e($counts['checked_out'] ?? 0); ?></span>
            </button>
            
            <button class="filter-tab <?php echo e(request('status') == 'cancelled' ? 'active' : ''); ?>" 
                    onclick="window.location.href='<?php echo e(route('bookings.index', ['status' => 'cancelled'])); ?>'">
                <div>Đã hủy</div>
                <span class="badge bg-danger"><?php echo e($counts['cancelled'] ?? 0); ?></span>
            </button>
        </div>
    </div>

    <!-- Bookings List -->
    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="booking-card" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
        <div class="row g-0">
            <div class="col-lg-4">
                <div class="booking-image">
                    <?php if($booking->room->homestay->images->where('is_primary', true)->first()): ?>
                        <img src="<?php echo e(asset('storage/' . $booking->room->homestay->images->where('is_primary', true)->first()->image_url)); ?>" 
                             alt="<?php echo e($booking->room->homestay->name); ?>">
                    <?php else: ?>
                        <div style="width:100%;height:100%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-home fa-4x text-white opacity-25"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="booking-status-overlay">
                        <?php switch($booking->booking_status):
                            case ('pending'): ?>
                                <span class="status-badge pending">
                                    <i class="fas fa-clock"></i> Chờ xác nhận
                                </span>
                                <?php break; ?>
                            <?php case ('confirmed'): ?>
                                <span class="status-badge confirmed">
                                    <i class="fas fa-check"></i> Đã xác nhận
                                </span>
                                <?php break; ?>
                            <?php case ('checked_in'): ?>
                                <span class="status-badge checked-in">
                                    <i class="fas fa-door-open"></i> Đang ở
                                </span>
                                <?php break; ?>
                            <?php case ('checked_out'): ?>
                                <span class="status-badge checked-out">
                                    <i class="fas fa-check-double"></i> Hoàn thành
                                </span>
                                <?php break; ?>
                            <?php case ('cancelled'): ?>
                                <span class="status-badge cancelled">
                                    <i class="fas fa-times"></i> Đã hủy
                                </span>
                                <?php break; ?>
                        <?php endswitch; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="booking-content">
                    <a href="<?php echo e(route('homestays.show', $booking->room->homestay->id)); ?>" 
                       class="booking-title text-decoration-none d-block">
                        <?php echo e($booking->room->homestay->name); ?>

                    </a>
                    
                    <div class="booking-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo e($booking->room->homestay->address); ?>, <?php echo e($booking->room->homestay->city); ?></span>
                    </div>
                    
                    <div class="booking-details">
                        <div class="detail-item">
                            <i class="fas fa-bed"></i>
                            <div>
                                <span class="detail-label">Phòng</span>
                                <div class="detail-value"><?php echo e($booking->room->roomType->name); ?> #<?php echo e($booking->room->room_number); ?></div>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <span class="detail-label">Nhận phòng</span>
                                <div class="detail-value"><?php echo e($booking->check_in->format('d/m/Y')); ?></div>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-calendar-check"></i>
                            <div>
                                <span class="detail-label">Trả phòng</span>
                                <div class="detail-value"><?php echo e($booking->check_out->format('d/m/Y')); ?></div>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-moon"></i>
                            <div>
                                <span class="detail-label">Số đêm</span>
                                <div class="detail-value"><?php echo e($booking->getTotalNights()); ?> đêm</div>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <div>
                                <span class="detail-label">Số khách</span>
                                <div class="detail-value"><?php echo e($booking->guests); ?> người</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="booking-code-badge">
                            <i class="fas fa-barcode"></i>
                            <?php echo e($booking->booking_code); ?>

                        </span>
                        
                        <?php switch($booking->payment_status):
                            case ('pending'): ?>
                                <span class="payment-badge badge bg-secondary">
                                    <i class="fas fa-clock me-1"></i> Chưa thanh toán
                                </span>
                                <?php break; ?>
                            <?php case ('deposit_paid'): ?>
                                <span class="payment-badge badge bg-warning">
                                    <i class="fas fa-percentage me-1"></i> Đã đặt cọc
                                </span>
                                <?php break; ?>
                            <?php case ('fully_paid'): ?>
                                <span class="payment-badge badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Đã thanh toán
                                </span>
                                <?php break; ?>
                            <?php case ('refunded'): ?>
                                <span class="payment-badge badge bg-info">
                                    <i class="fas fa-undo me-1"></i> Đã hoàn tiền
                                </span>
                                <?php break; ?>
                        <?php endswitch; ?>
                    </div>
                </div>
                
                <div class="booking-footer">
                    <div class="booking-price">
                        <span class="price-label">Tổng tiền</span>
                        <div class="price-value"><?php echo e(number_format($booking->total_price)); ?>đ</div>
                    </div>
                    
                    <div class="booking-actions">
    <a href="<?php echo e(route('bookings.show', $booking->id)); ?>" 
       class="btn btn-outline-primary">
        <i class="fas fa-eye me-2"></i>Chi tiết
    </a>
    
    <?php if($booking->booking_status == 'pending' && $booking->payment_status == 'pending'): ?>
    <a href="<?php echo e(route('payments.create', $booking->id)); ?>" 
       class="btn btn-success">
        <i class="fas fa-credit-card me-2"></i>Thanh toán
    </a>
    <?php endif; ?>
    
    <?php if($booking->booking_status == 'checked_out' && !$booking->review): ?>
    <button type="button" 
            class="btn btn-warning" 
            data-bs-toggle="modal" 
            data-bs-target="#reviewModal<?php echo e($booking->id); ?>">
        <i class="fas fa-star me-2"></i>Đánh giá
    </button>
    <?php endif; ?>
    
    <?php if(in_array($booking->booking_status, ['pending', 'confirmed'])): ?>
    <button class="btn btn-danger" 
            onclick="cancelBooking(<?php echo e($booking->id); ?>)">
        <i class="fas fa-times me-2"></i>Hủy
    </button>
    <?php endif; ?>
</div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="empty-state" data-aos="zoom-in">
        <div class="empty-icon">
            <i class="fas fa-calendar-times"></i>
        </div>
        <h3 class="empty-title">Chưa có đặt phòng nào</h3>
        <p class="empty-description">
            Bạn chưa có lịch sử đặt phòng. Hãy khám phá và đặt homestay yêu thích của bạn ngay!
        </p>
        <a href="<?php echo e(route('homestays.index')); ?>" class="btn btn-primary btn-lg">
            <i class="fas fa-search me-2"></i>Khám phá Homestay
        </a>
    </div>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if($bookings->hasPages()): ?>
    <div class="d-flex justify-content-center mt-4 mb-5" data-aos="fade-up">
        <?php echo e($bookings->appends(request()->query())->links()); ?>

    </div>
    <?php endif; ?>
</div>

<!-- Review Modals -->
<?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if($booking->booking_status == 'checked_out' && !$booking->review): ?>
<div class="modal fade" id="reviewModal<?php echo e($booking->id); ?>" tabindex="-1" aria-labelledby="reviewModalLabel<?php echo e($booking->id); ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #e5e7eb; padding: 2rem;">
                <h5 class="modal-title" id="reviewModalLabel<?php echo e($booking->id); ?>" style="font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 700;">
                    <i class="fas fa-star text-warning me-2"></i>
                    Đánh giá trải nghiệm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('reviews.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="booking_id" value="<?php echo e($booking->id); ?>">
                <div class="modal-body" style="padding: 2rem;">
                    <div class="text-center mb-4">
                        <h6 class="mb-3"><?php echo e($booking->room->homestay->name); ?></h6>
                        <p class="text-muted small">Chia sẻ trải nghiệm của bạn để giúp người khác</p>
                    </div>
                    
                    <div class="mb-4 text-center">
                        <label class="form-label fw-bold d-block mb-3">Đánh giá của bạn</label>
                        <div class="star-rating-input" id="stars<?php echo e($booking->id); ?>">
                            <input type="radio" name="rating" value="5" id="star5_<?php echo e($booking->id); ?>" required>
                            <label for="star5_<?php echo e($booking->id); ?>"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="4" id="star4_<?php echo e($booking->id); ?>">
                            <label for="star4_<?php echo e($booking->id); ?>"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="3" id="star3_<?php echo e($booking->id); ?>">
                            <label for="star3_<?php echo e($booking->id); ?>"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="2" id="star2_<?php echo e($booking->id); ?>">
                            <label for="star2_<?php echo e($booking->id); ?>"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="1" id="star1_<?php echo e($booking->id); ?>">
                            <label for="star1_<?php echo e($booking->id); ?>"><i class="fas fa-star"></i></label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
    <label class="form-label fw-bold">
        Nhận xét của bạn 
        <span class="text-danger">*</span>
    </label>
    <textarea name="comment" 
              id="reviewComment<?php echo e($booking->id); ?>"
              class="form-control review-textarea" 
              rows="5" 
              placeholder="Chia sẻ trải nghiệm của bạn về homestay này... (Tối thiểu 10 ký tự)"
              style="border-radius: 16px; border: 2px solid #e5e7eb;"
              minlength="10"
              required></textarea>
    
    <div class="char-counter" id="charCounter<?php echo e($booking->id); ?>">
        <span id="currentCount<?php echo e($booking->id); ?>">0</span> / 10 ký tự tối thiểu
    </div>
    
    <div class="invalid-feedback" id="errorMsg<?php echo e($booking->id); ?>" style="display: none;">
        <i class="fas fa-exclamation-circle me-1"></i>
        Vui lòng nhập ít nhất 10 ký tự
    </div>
    <div class="valid-feedback" id="successMsg<?php echo e($booking->id); ?>" style="display: none;">
        <i class="fas fa-check-circle me-1"></i>
        Có thể đánh giá ngay    
    </div>
</div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #e5e7eb; padding: 1.5rem 2rem;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Gửi đánh giá
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function cancelBooking(bookingId) {
    if (!confirm('Bạn có chắc chắn muốn hủy đặt phòng này?\n\nLưu ý: Việc hủy phòng có thể ảnh hưởng đến chính sách hoàn tiền.')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/bookings/${bookingId}/cancel`;
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '<?php echo e(csrf_token()); ?>';
    
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';
    
    form.appendChild(csrfToken);
    form.appendChild(methodField);
    document.body.appendChild(form);
    form.submit();
}

document.addEventListener('DOMContentLoaded', function() {
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap is not loaded!');
        return;
    }
    
    const modalElements = document.querySelectorAll('.modal');
    modalElements.forEach(function(modalEl) {
        modalEl.addEventListener('show.bs.modal', function() {
            console.log('Modal opening:', modalEl.id);
        });
    });
    
    const reviewModals = document.querySelectorAll('[id^="reviewModal"]');
    reviewModals.forEach(function(modal) {
        modal.addEventListener('shown.bs.modal', function() {
            console.log('Review modal opened');
        });
        
        modal.addEventListener('hidden.bs.modal', function() {
            console.log('Review modal closed');
        });
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const reviewTextareas = document.querySelectorAll('[id^="reviewComment"]');
    
    reviewTextareas.forEach(function(textarea) {
        const bookingId = textarea.id.replace('reviewComment', '');
        const counter = document.getElementById('currentCount' + bookingId);
        const charCounterDiv = document.getElementById('charCounter' + bookingId);
        const errorMsg = document.getElementById('errorMsg' + bookingId);
        const successMsg = document.getElementById('successMsg' + bookingId);
        
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            counter.textContent = length;
            
            if (length < 10) {
                // Invalid
                textarea.classList.remove('is-valid');
                textarea.classList.add('is-invalid');
                charCounterDiv.classList.remove('valid');
                charCounterDiv.classList.add('invalid');
                errorMsg.style.display = 'block';
                successMsg.style.display = 'none';
            } else {
                // Valid
                textarea.classList.remove('is-invalid');
                textarea.classList.add('is-valid');
                charCounterDiv.classList.remove('invalid');
                charCounterDiv.classList.add('valid');
                errorMsg.style.display = 'none';
                successMsg.style.display = 'block';
            }
        });
        
        const form = textarea.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const length = textarea.value.length;
                
                if (length < 10) {
                    e.preventDefault();
                    
                    textarea.classList.add('is-invalid');
                    errorMsg.style.display = 'block';
                    textarea.focus();
                    
                    // ⭐ Show alert
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Lỗi!</strong> Nhận xét phải có ít nhất 10 ký tự.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    
                    const modalBody = textarea.closest('.modal-body');
                    modalBody.insertBefore(alertDiv, modalBody.firstChild);
                    
                    setTimeout(() => {
                        alertDiv.remove();
                    }, 3000);
                    
                    return false;
                }
            });
        }
    });
    
    const reviewModals = document.querySelectorAll('[id^="reviewModal"]');
    reviewModals.forEach(function(modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            const textarea = this.querySelector('[id^="reviewComment"]');
            if (textarea) {
                textarea.value = '';
                textarea.classList.remove('is-valid', 'is-invalid');
                
                const bookingId = textarea.id.replace('reviewComment', '');
                const counter = document.getElementById('currentCount' + bookingId);
                const charCounterDiv = document.getElementById('charCounter' + bookingId);
                const errorMsg = document.getElementById('errorMsg' + bookingId);
                const successMsg = document.getElementById('successMsg' + bookingId);
                
                if (counter) counter.textContent = '0';
                if (charCounterDiv) charCounterDiv.className = 'char-counter';
                if (errorMsg) errorMsg.style.display = 'none';
                if (successMsg) successMsg.style.display = 'none';
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/bookings/index.blade.php ENDPATH**/ ?>