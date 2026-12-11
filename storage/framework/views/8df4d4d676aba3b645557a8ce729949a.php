

<?php $__env->startSection('title', 'Thêm Homestay - Admin'); ?>
<?php $__env->startSection('page-title', 'Thêm Homestay mới'); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
* {
    font-family: 'DM Sans', sans-serif;
}

:root {
    --primary: #2563eb;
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
    letter-spacing: -0.01em;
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

.form-control-clean::placeholder {
    color: #94a3b8;
}

.form-hint {
    font-size: 0.8125rem;
    color: var(--text-muted);
    margin-top: 0.375rem;
}

/* City Datalist */
.city-wrapper {
    position: relative;
}

/* Upload Area */
.upload-box {
    border: 2px dashed var(--border);
    border-radius: 8px;
    padding: 2.5rem 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--bg-light);
}

.upload-box:hover {
    border-color: var(--primary);
    background: #eff6ff;
}

.upload-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 1rem;
    background: var(--primary);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.upload-title {
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
}

.upload-desc {
    font-size: 0.8125rem;
    color: var(--text-muted);
}

/* Image Preview */
.preview-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
    margin-top: 1rem;
}

.preview-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid var(--border);
}

.preview-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.preview-badge {
    position: absolute;
    top: 0.375rem;
    left: 0.375rem;
    background: var(--primary);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.6875rem;
    font-weight: 600;
}

.preview-remove {
    position: absolute;
    top: 0.375rem;
    right: 0.375rem;
    width: 24px;
    height: 24px;
    border-radius: 4px;
    background: rgba(0,0,0,0.75);
    border: none;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.75rem;
}

.preview-remove:hover {
    background: #ef4444;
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

.amenity-icon {
    margin-right: 0.5rem;
    opacity: 0.7;
}

.amenity-checkbox:checked + .amenity-label .amenity-icon {
    opacity: 1;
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

/* Info Box */
.info-box {
    padding: 1rem 1.25rem;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
}

.info-icon {
    color: var(--primary);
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

/* Help Box */
.help-box {
    padding: 1.25rem;
    background: #f0fdf4;
    border: 1px solid #86efac;
    border-radius: 6px;
}

.help-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #166534;
    margin-bottom: 0.75rem;
}

.help-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.help-list li {
    font-size: 0.8125rem;
    color: #15803d;
    padding: 0.375rem 0;
}

.help-list i {
    color: #22c55e;
    margin-right: 0.5rem;
}

/* Sticky Sidebar */
.sidebar-sticky {
    position: sticky;
    top: 1rem;
}

/* Responsive */
@media (max-width: 991px) {
    .sidebar-sticky {
        position: static;
        margin-top: 1.5rem;
    }
    
    .amenities-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .preview-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 575px) {
    .amenities-grid {
        grid-template-columns: 1fr;
    }
    
    .preview-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1 class="page-title">Thêm Homestay mới</h1>
    <p class="page-subtitle">Điền thông tin để tạo homestay mới trong hệ thống</p>
</div>

<form action="<?php echo e(route('admin.homestays.store')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    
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
                               value="<?php echo e(old('name')); ?>" 
                               placeholder="VD: Homestay Ngọc Khánh Đà Lạt"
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
                                  rows="4"
                                  placeholder="Mô tả về homestay của bạn..."><?php echo e(old('description')); ?></textarea>
                        <div class="form-hint">Mô tả chi tiết giúp thu hút khách hàng</div>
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
                                   value="<?php echo e(old('address')); ?>"
                                   placeholder="Số nhà, tên đường"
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
                                   value="<?php echo e(old('district')); ?>"
                                   placeholder="VD: Quận 1">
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
                                   value="<?php echo e(old('city')); ?>"
                                   placeholder="Nhập hoặc chọn"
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
                            <input type="number" 
                                   step="0.00000001" 
                                   name="latitude" 
                                   class="form-control-clean" 
                                   value="<?php echo e(old('latitude')); ?>"
                                   placeholder="10.762622">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-clean">Kinh độ</label>
                            <input type="number" 
                                   step="0.00000001" 
                                   name="longitude" 
                                   class="form-control-clean" 
                                   value="<?php echo e(old('longitude')); ?>"
                                   placeholder="106.660172">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label-clean">
                            Tổng số phòng <span class="text-danger">*</span>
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
                               value="<?php echo e(old('total_rooms', 1)); ?>" 
                               min="1"
                               placeholder="10"
                               required>
                        <?php $__errorArgs = ['total_rooms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-hint">Số lượng phòng tối đa có thể thêm</div>
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <h6 class="card-title-clean">Hình ảnh</h6>
                </div>
                <div class="card-body-clean">
                    <div class="upload-box" onclick="document.getElementById('imageInput').click()">
                        <div class="upload-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="upload-title">Tải lên hình ảnh</div>
                        <div class="upload-desc">Click để chọn hoặc kéo thả file</div>
                        <input type="file" 
                               name="images[]" 
                               id="imageInput" 
                               multiple 
                               accept="image/*"
                               style="display: none;">
                    </div>
                    <div class="form-hint mt-2">Ảnh đầu tiên là ảnh đại diện. JPG, PNG (max 5MB)</div>
                    <div id="imagePreview" class="preview-grid"></div>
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
                                   class="amenity-checkbox">
                            <label for="tag<?php echo e($tag->id); ?>" class="amenity-label">
                                <?php if($tag->icon): ?>
                                    <i class="<?php echo e($tag->icon); ?> amenity-icon"></i>
                                <?php endif; ?>
                                <?php echo e($tag->name); ?>

                            </label>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div class="info-box">
                <div class="d-flex align-items-start">
                    <i class="fas fa-info-circle info-icon me-2 mt-1"></i>
                    <div>
                        <strong>Quản lý phòng:</strong> 
                        Cần lưu Homestay trước để thêm phòng.
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <div class="sidebar-sticky">
                <!-- Settings -->
                <div class="card-clean">
                    <div class="card-header-clean">
                        <h6 class="card-title-clean">Cài đặt</h6>
                    </div>
                    <div class="card-body-clean">
                        <div class="mb-3">
                            <label class="form-label-clean">Trạng thái</label>
                            <select name="status" class="form-select-clean">
                                <option value="active" <?php echo e(old('status') == 'active' ? 'selected' : ''); ?>>Hoạt động</option>
                                <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Tạm ngừng</option>
                            </select>
                        </div>

                        <div class="switch-box">
                            <div class="d-flex align-items-center justify-content-between">
                                <label class="form-label-clean mb-0">Nổi bật</label>
                                <label class="switch">
                                    <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured') ? 'checked' : ''); ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="form-hint">Hiển thị ưu tiên</div>
                        </div>

                        <hr style="border-color: var(--border); margin: 1.25rem 0;">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn-primary-clean">
                                <i class="fas fa-save me-2"></i>Lưu Homestay
                            </button>
                            <a href="<?php echo e(route('admin.homestays.index')); ?>" class="btn-secondary-clean">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Help -->
                <div class="help-box mt-3">
                    <div class="help-title">
                        <i class="fas fa-lightbulb me-1"></i>Mẹo hữu ích
                    </div>
                    <ul class="help-list">
                        <li><i class="fas fa-check"></i>Điền đầy đủ thông tin</li>
                        <li><i class="fas fa-check"></i>Ảnh chất lượng cao</li>
                        <li><i class="fas fa-check"></i>Mô tả chi tiết, hấp dẫn</li>
                        <li><i class="fas fa-check"></i>Chọn đúng tiện nghi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Image Preview
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');
let files = [];

imageInput.addEventListener('change', function(e) {
    files = Array.from(e.target.files);
    updatePreview();
});

function updatePreview() {
    imagePreview.innerHTML = '';
    
    files.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'preview-item';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                ${index === 0 ? '<span class="preview-badge">Chính</span>' : ''}
                <button type="button" class="preview-remove" onclick="removeImage(${index})">
                    <i class="fas fa-times"></i>
                </button>
            `;
            imagePreview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function removeImage(index) {
    files.splice(index, 1);
    const dt = new DataTransfer();
    files.forEach(f => dt.items.add(f));
    imageInput.files = dt.files;
    updatePreview();
}

// Form submit
document.querySelector('form').addEventListener('submit', function() {
    const btn = this.querySelector('.btn-primary-clean');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang lưu...';
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/homestays/create.blade.php ENDPATH**/ ?>