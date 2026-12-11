

<?php $__env->startSection('title', 'Sửa Homestay - Admin'); ?>
<?php $__env->startSection('page-title', 'Sửa Homestay: ' . $homestay->name); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
* {
    font-family: 'DM Sans', sans-serif;
}

:root {
    --primary: #2563eb;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --text-dark: #0f172a;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --bg-light: #f8fafc;
}

body {
    background: #ffffff;
}

.page-header {
    padding: 2rem 0;
    border-bottom: 1px solid var(--border);
    margin-bottom: 2rem;
}

.page-title {
    font-size: 1.875rem;
    font-weight: 700;
    color: var(--text-dark);
    margin: 0;
}

.page-subtitle {
    color: var(--text-muted);
    margin-top: 0.5rem;
}

/* Card */
.card-clean {
    background: white;
    border: 1px solid var(--border);
    border-radius: 8px;
    margin-bottom: 1.5rem;
}

.card-header-clean {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: white;
}

.card-title-clean {
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--text-dark);
    margin: 0;
}

.card-body-clean {
    padding: 1.5rem;
}

/* Form */
.form-label-clean {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    display: block;
}

.form-control-clean,
.form-select-clean {
    width: 100%;
    padding: 0.625rem 0.875rem;
    font-size: 0.9375rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    transition: all 0.2s;
    background: white;
}

.form-control-clean:focus,
.form-select-clean:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-hint {
    font-size: 0.8125rem;
    color: var(--text-muted);
    margin-top: 0.375rem;
}

/* Images Grid */
.images-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
}

.image-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid var(--border);
}

.image-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-badge {
    position: absolute;
    bottom: 0.5rem;
    left: 0.5rem;
    background: var(--primary);
    color: white;
    padding: 0.25rem 0.625rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.delete-checkbox {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
}

.delete-checkbox input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.delete-checkbox label {
    background: var(--danger);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    margin-left: 0.25rem;
}

/* Upload Box */
.upload-box {
    border: 2px dashed var(--border);
    border-radius: 8px;
    padding: 2rem 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--bg-light);
}

.upload-box:hover {
    border-color: var(--primary);
    background: #eff6ff;
}

/* Amenities */
.amenities-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
}

.amenity-item {
    position: relative;
}

.amenity-checkbox {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.amenity-label {
    display: block;
    padding: 0.75rem 1rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    background: white;
}

.amenity-label:hover {
    border-color: var(--primary);
    background: var(--bg-light);
}

.amenity-checkbox:checked + .amenity-label {
    border-color: var(--primary);
    background: #eff6ff;
    color: var(--primary);
}

/* Progress Bar */
.progress-bar-clean {
    height: 32px;
    background: var(--bg-light);
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--border);
}

.progress-fill {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
    color: white;
    transition: width 0.3s;
}

.progress-fill.success { background: var(--success); }
.progress-fill.warning { background: var(--warning); }
.progress-fill.danger { background: var(--danger); }

/* Room Table */
.table-clean {
    width: 100%;
    border-collapse: collapse;
}

.table-clean thead {
    background: var(--bg-light);
    border-bottom: 1px solid var(--border);
}

.table-clean th {
    padding: 0.875rem 1rem;
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    color: var(--text-dark);
    letter-spacing: 0.025em;
}

.table-clean td {
    padding: 1rem;
    border-bottom: 1px solid var(--border);
    font-size: 0.875rem;
}

.table-clean tbody tr:hover {
    background: var(--bg-light);
}

.badge-clean {
    display: inline-block;
    padding: 0.25rem 0.625rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-primary { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
.badge-success { background: #d1fae5; color: var(--success); border: 1px solid #6ee7b7; }
.badge-info { background: #e0f2fe; color: #0284c7; border: 1px solid #7dd3fc; }
.badge-warning { background: #fef3c7; color: var(--warning); border: 1px solid #fde68a; }

/* Action Buttons */
.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: 1px solid var(--border);
    background: white;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.btn-action:hover {
    border-color: var(--text-dark);
}

.btn-action.edit:hover {
    background: var(--warning);
    border-color: var(--warning);
    color: white;
}

.btn-action.delete:hover {
    background: var(--danger);
    border-color: var(--danger);
    color: white;
}

/* Switch */
.switch-box {
    padding: 1rem;
    background: var(--bg-light);
    border-radius: 6px;
    border: 1px solid var(--border);
}

.switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.3s;
    border-radius: 24px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: var(--primary);
}

input:checked + .slider:before {
    transform: translateX(20px);
}

/* Stats */
.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border);
}

.stat-item:last-child {
    border-bottom: none;
}

.stat-label {
    color: var(--text-muted);
    font-size: 0.875rem;
}

.stat-value {
    font-weight: 600;
    font-size: 0.9375rem;
}

/* Buttons */
.btn-primary-clean {
    width: 100%;
    padding: 0.75rem 1.5rem;
    background: var(--primary);
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: 600;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary-clean:hover {
    background: #1d4ed8;
}

.btn-secondary-clean {
    width: 100%;
    padding: 0.75rem 1.5rem;
    background: white;
    border: 1px solid var(--border);
    border-radius: 6px;
    color: var(--text-dark);
    font-weight: 600;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: block;
    text-align: center;
}

.btn-secondary-clean:hover {
    border-color: var(--text-dark);
    background: var(--bg-light);
    color: var(--text-dark);
}

.btn-add-room {
    padding: 0.625rem 1.25rem;
    background: var(--primary);
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-add-room:hover:not(:disabled) {
    background: #1d4ed8;
}

.btn-add-room:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.room-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-left: 0.5rem;
}

.room-badge.available { background: #d1fae5; color: var(--success); }
.room-badge.full { background: #fee2e2; color: var(--danger); }

/* Responsive */
@media (max-width: 991px) {
    .sidebar-sticky {
        position: static;
        margin-top: 1.5rem;
    }
    
    .amenities-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .images-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 575px) {
    .amenities-grid {
        grid-template-columns: 1fr;
    }
    
    .images-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $currentRooms = $homestay->rooms->sum('quantity');
    $availableSlots = $homestay->total_rooms - $currentRooms;
    $percentage = $homestay->total_rooms > 0 ? ($currentRooms / $homestay->total_rooms) * 100 : 0;
?>

<div class="page-header">
    <h1 class="page-title">Sửa Homestay</h1>
    <p class="page-subtitle"><?php echo e($homestay->name); ?></p>
</div>

<form action="<?php echo e(route('admin.homestays.update', $homestay->id)); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Basic Info -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <h6 class="card-title-clean">Thông tin cơ bản</h6>
                </div>
                <div class="card-body-clean">
                    <div class="mb-3">
                        <label class="form-label-clean">
                            Tên Homestay <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control-clean <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('name', $homestay->name)); ?>" 
                               required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-clean">Mô tả</label>
                        <textarea name="description" 
                                  class="form-control-clean" 
                                  rows="4"><?php echo e(old('description', $homestay->description)); ?></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label-clean">
                                Địa chỉ <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="address" 
                                   class="form-control-clean <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('address', $homestay->address)); ?>" 
                                   required>
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-clean">Quận/Huyện</label>
                            <input type="text" 
                                   name="district" 
                                   class="form-control-clean" 
                                   value="<?php echo e(old('district', $homestay->district)); ?>">
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-md-4">
                            <label class="form-label-clean">
                                Thành phố <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="city" 
                                   list="cityList"
                                   class="form-control-clean <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('city', $homestay->city)); ?>"
                                   required>
                            <datalist id="cityList">
                                <option value="Hà Nội">
                                <option value="TP. Hồ Chí Minh">
                                <option value="Đà Nẵng">
                                <option value="Đà Lạt">
                                <option value="Nha Trang">
                                <option value="Vũng Tàu">
                                <option value="Phú Quốc">
                                <option value="Hạ Long">
                                <option value="Cần Thơ">
                                <option value="Huế">
                            </datalist>
                            <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-clean">Vĩ độ</label>
                            <input type="text" 
                                   step="0.0000000000000000000000000001" 
                                   name="latitude" 
                                   class="form-control-clean" 
                                   value="<?php echo e(old('latitude', $homestay->latitude)); ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-clean">Kinh độ</label>
                            <input type="text" 
                                   step="0.0000000000000000000000000001" 
                                   name="longitude" 
                                   class="form-control-clean" 
                                   value="<?php echo e(old('longitude', $homestay->longitude)); ?>">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label-clean">
                            Tổng số phòng <span class="text-danger">*</span>
                            <?php if($currentRooms > 0): ?>
                                <small class="text-muted">(Tối thiểu: <?php echo e($currentRooms); ?>)</small>
                            <?php endif; ?>
                        </label>
                        <input type="number" 
                               name="total_rooms" 
                               class="form-control-clean <?php $__errorArgs = ['total_rooms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('total_rooms', $homestay->total_rooms)); ?>" 
                               min="<?php echo e($currentRooms); ?>" 
                               required>
                        <?php $__errorArgs = ['total_rooms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php if($currentRooms > 0): ?>
                            <div class="form-hint">Đã có <?php echo e($currentRooms); ?> phòng. Không thể giảm.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Current Images -->
            <?php if($homestay->images->count() > 0): ?>
            <div class="card-clean">
                <div class="card-header-clean">
                    <h6 class="card-title-clean">Hình ảnh hiện tại</h6>
                </div>
                <div class="card-body-clean">
                    <div class="images-grid">
                        <?php $__currentLoopData = $homestay->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="image-item">
                            <img src="<?php echo e(asset('storage/' . $image->image_url)); ?>" alt="Image">
                            <?php if($image->is_primary): ?>
                                <span class="image-badge">Chính</span>
                            <?php endif; ?>
                            <div class="delete-checkbox">
                                <input type="checkbox" 
                                       name="delete_images[]" 
                                       value="<?php echo e($image->id); ?>" 
                                       id="del<?php echo e($image->id); ?>">
                                <label for="del<?php echo e($image->id); ?>">Xóa</label>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- New Images -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <h6 class="card-title-clean">Thêm hình ảnh mới</h6>
                </div>
                <div class="card-body-clean">
                    <div class="upload-box" onclick="document.getElementById('newImages').click()">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📤</div>
                        <div style="font-weight: 600; margin-bottom: 0.25rem;">Tải lên hình ảnh</div>
                        <div style="font-size: 0.875rem; color: var(--text-muted);">Click để chọn file</div>
                        <input type="file" 
                               name="images[]" 
                               id="newImages" 
                               multiple 
                               accept="image/*"
                               style="display: none;">
                    </div>
                    <div id="newImagePreview" class="images-grid mt-3"></div>
                </div>
            </div>

            <!-- Amenities -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <h6 class="card-title-clean">Tiện nghi</h6>
                </div>
                <div class="card-body-clean">
                    <div class="amenities-grid">
                        <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="amenity-item">
                            <input type="checkbox" 
                                   name="tags[]" 
                                   value="<?php echo e($tag->id); ?>" 
                                   id="tag<?php echo e($tag->id); ?>"
                                   class="amenity-checkbox"
                                   <?php echo e($homestay->tags->contains($tag->id) ? 'checked' : ''); ?>>
                            <label for="tag<?php echo e($tag->id); ?>" class="amenity-label">
                                <?php if($tag->icon): ?>
                                    <i class="<?php echo e($tag->icon); ?>" style="margin-right: 0.5rem; opacity: 0.7;"></i>
                                <?php endif; ?>
                                <?php echo e($tag->name); ?>

                            </label>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <!-- Rooms -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title-clean">
                            Danh sách phòng (<?php echo e($homestay->rooms->count()); ?>)
                        </h6>
                        <button type="button" 
                                class="btn-add-room" 
                                data-bs-toggle="modal" 
                                data-bs-target="#addRoomModal"
                                <?php echo e($availableSlots <= 0 ? 'disabled' : ''); ?>>
                            <i class="fas fa-plus me-1"></i> Thêm phòng
                            <span class="room-badge <?php echo e($availableSlots > 0 ? 'available' : 'full'); ?>">
                                <?php echo e($availableSlots > 0 ? $availableSlots : 'Đầy'); ?>

                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body-clean">
                    <!-- Progress -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.875rem;">
                            <span>Số phòng đã thêm</span>
                            <strong><?php echo e($currentRooms); ?> / <?php echo e($homestay->total_rooms); ?></strong>
                        </div>
                        <div class="progress-bar-clean">
                            <div class="progress-fill <?php echo e($percentage >= 100 ? 'danger' : ($percentage >= 80 ? 'warning' : 'success')); ?>" 
                                 style="width: <?php echo e(min($percentage, 100)); ?>%">
                                <?php echo e(round($percentage)); ?>%
                            </div>
                        </div>
                        <div class="form-hint mt-2">
                            <?php if($availableSlots > 0): ?>
                                Còn <?php echo e($availableSlots); ?> phòng có thể thêm
                            <?php else: ?>
                                Đã đầy! Không thể thêm phòng mới
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($homestay->rooms->count() > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="table-clean">
                            <thead>
                                <tr>
                                    <th>Tên phòng</th>
                                    <th>Loại</th>
                                    <th style="text-align: center;">SL</th>
                                    <th style="text-align: right;">Giá/đêm</th>
                                    <th style="text-align: center;">Trạng thái</th>
                                    <th style="text-align: center;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $homestay->rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($room->room_name); ?></strong>
                                        <?php if($room->room_number): ?>
                                            <br><small class="text-muted"><?php echo e($room->room_number); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-clean badge-info">
                                            <?php echo e($room->roomType->name ?? 'N/A'); ?>

                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge-clean badge-primary"><?php echo e($room->quantity); ?></span>
                                    </td>
                                    <td style="text-align: right;">
                                        <strong><?php echo e(number_format($room->price_per_night)); ?>đ</strong>
                                        <?php if($room->vip_price): ?>
                                        <br><small style="color: var(--warning);">
                                            CT: <?php echo e(number_format($room->vip_price)); ?>đ
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge-clean badge-success">
                                            <?php echo e($room->status == 'available' ? 'Sẵn sàng' : $room->status); ?>

                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: inline-flex; gap: 0.5rem;">
                                            <a href="<?php echo e(route('admin.rooms.edit', [$homestay->id, $room->id])); ?>" 
                                               class="btn-action edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn-action delete" 
                                                    onclick="deleteRoom(<?php echo e($room->id); ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div style="padding: 2rem; text-align: center; background: var(--bg-light); border-radius: 6px;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">🛏️</div>
                        <div style="color: var(--text-muted);">Chưa có phòng. Click "Thêm phòng" để bắt đầu.</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <div class="sidebar-sticky" style="position: sticky; top: 1rem;">
                <!-- Settings -->
                <div class="card-clean">
                    <div class="card-header-clean">
                        <h6 class="card-title-clean">Cài đặt</h6>
                    </div>
                    <div class="card-body-clean">
                        <div class="mb-3">
                            <label class="form-label-clean">Trạng thái</label>
                            <select name="status" class="form-select-clean">
                                <option value="active" <?php echo e($homestay->status == 'active' ? 'selected' : ''); ?>>Hoạt động</option>
                                <option value="inactive" <?php echo e($homestay->status == 'inactive' ? 'selected' : ''); ?>>Tạm ngừng</option>
                            </select>
                        </div>

                        <div class="switch-box">
                            <div class="d-flex align-items-center justify-content-between">
                                <label class="form-label-clean mb-0">Nổi bật</label>
                                <label class="switch">
                                    <input type="checkbox" name="is_featured" value="1" <?php echo e($homestay->is_featured ? 'checked' : ''); ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>

                        <hr style="border-color: var(--border); margin: 1.25rem 0;">

                        <h6 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 1rem;">Thống kê</h6>
                        
                        <div class="stat-item">
                            <span class="stat-label">Tổng số phòng</span>
                            <span class="stat-value"><?php echo e($homestay->total_rooms); ?></span>
                        </div>
                        
                        <div class="stat-item">
                            <span class="stat-label">Đã thêm</span>
                            <span class="stat-value" style="color: var(--primary);"><?php echo e($currentRooms); ?></span>
                        </div>
                        
                        <div class="stat-item">
                            <span class="stat-label">Còn lại</span>
                            <span class="stat-value" style="color: <?php echo e($availableSlots > 0 ? 'var(--success)' : 'var(--danger)'); ?>;">
                                <?php echo e($availableSlots); ?>

                            </span>
                        </div>
                        
                        <div class="stat-item">
                            <span class="stat-label">Đánh giá TB</span>
                            <span class="stat-value">
                                <?php echo e(number_format($homestay->reviews->avg('rating') ?? 0, 1)); ?> 
                                <i class="fas fa-star" style="color: var(--warning); font-size: 0.75rem;"></i>
                            </span>
                        </div>

                        <hr style="border-color: var(--border); margin: 1.25rem 0;">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn-primary-clean">
                                <i class="fas fa-save me-2"></i>Cập nhật
                            </button>
                            <a href="<?php echo e(route('admin.homestays.index')); ?>" class="btn-secondary-clean">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Room Modal -->
<?php echo $__env->make('admin.homestays.partials.room-modal', ['homestay' => $homestay, 'roomTypes' => $roomTypes ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// New image preview
document.getElementById('newImages')?.addEventListener('change', function(e) {
    const preview = document.getElementById('newImagePreview');
    preview.innerHTML = '';
    
    Array.from(e.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(event) {
            const div = document.createElement('div');
            div.className = 'image-item';
            div.innerHTML = `<img src="${event.target.result}" alt="Preview">`;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});

// Delete room
function deleteRoom(roomId) {
    if (!confirm('Xóa phòng này?')) return;
    
    fetch(`/admin/homestays/<?php echo e($homestay->id); ?>/rooms/${roomId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert(data.message || 'Lỗi!');
    })
    .catch(() => alert('Lỗi khi xóa phòng!'));
}

// Form submit
document.querySelector('form').addEventListener('submit', function() {
    const btn = this.querySelector('.btn-primary-clean');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang lưu...';
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/homestays/edit.blade.php ENDPATH**/ ?>