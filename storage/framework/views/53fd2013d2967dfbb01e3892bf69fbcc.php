

<?php $__env->startSection('title', 'Sửa Phòng'); ?>
<?php $__env->startSection('page-title', 'Sửa Phòng - ' . $homestay->name); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="fas fa-bed me-2 text-primary"></i>Chỉnh sửa thông tin phòng
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?php echo e(route('admin.rooms.update', [$homestay->id, $room->id])); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-medium">
                                Tên phòng <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="room_name" 
                                   class="form-control <?php $__errorArgs = ['room_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('room_name', $room->room_name)); ?>"
                                   required>
                            <?php $__errorArgs = ['room_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-medium">
                                Số lượng <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="quantity" 
                                   class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('quantity', $room->quantity)); ?>" 
                                   min="1"
                                   max="<?php echo e($maxQuantity ?? 100); ?>"
                                   required>
                            <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Tối đa: <?php echo e($maxQuantity ?? 100); ?></small>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Loại phòng <span class="text-danger">*</span>
                            </label>
                            <select name="room_type_id" 
                                    class="form-select <?php $__errorArgs = ['room_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    required>
                                <option value="">-- Chọn loại phòng --</option>
                                <?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->id); ?>" 
                                            <?php echo e(old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : ''); ?>>
                                        <?php echo e($type->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['room_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Số khách tối đa <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="max_guests" 
                                   class="form-control <?php $__errorArgs = ['max_guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('max_guests', $room->max_guests)); ?>" 
                                   min="1" 
                                   required>
                            <?php $__errorArgs = ['max_guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Giá ngày thường (VNĐ/đêm) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="price_per_night" 
                                       class="form-control <?php $__errorArgs = ['price_per_night'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       value="<?php echo e(old('price_per_night', $room->price_per_night)); ?>" 
                                       min="0" step="1000"
                                       required>
                                <span class="input-group-text">₫</span>
                            </div>
                            <?php $__errorArgs = ['price_per_night'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Giá cuối tuần (VNĐ/đêm)
                            </label>
                            <div class="input-group">
                                <input type="number" name="vip_price" 
                                       class="form-control <?php $__errorArgs = ['vip_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       value="<?php echo e(old('vip_price', $room->vip_price)); ?>" 
                                       min="0" step="1000">
                                <span class="input-group-text">₫</span>
                            </div>
                            <?php $__errorArgs = ['vip_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Diện tích (m²)</label>
                        <div class="input-group">
                            <input type="number" name="room_size" 
                                   class="form-control <?php $__errorArgs = ['room_size'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('room_size', $room->room_size)); ?>" 
                                   min="0" step="0.1">
                            <span class="input-group-text">m²</span>
                        </div>
                        <?php $__errorArgs = ['room_size'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Mô tả phòng</label>
                        <textarea name="description" rows="4" 
                                  class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('description', $room->description)); ?></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Tiện nghi</label>
                        <textarea name="amenities" rows="3" 
                                  class="form-control <?php $__errorArgs = ['amenities'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('amenities', $room->amenities)); ?></textarea>
                        <?php $__errorArgs = ['amenities'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Nhập các tiện nghi, cách nhau bằng dấu phẩy
                        </small>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">
                            Trạng thái <span class="text-danger">*</span>
                        </label>
                        <select name="status" class="form-select" required>
                            <option value="available" <?php echo e(old('status', $room->status) == 'available' ? 'selected' : ''); ?>>
                                Sẵn sàng
                            </option>
                            <option value="unavailable" <?php echo e(old('status', $room->status) == 'unavailable' ? 'selected' : ''); ?>>
                                Không khả dụng
                            </option>
                            <option value="maintenance" <?php echo e(old('status', $room->status) == 'maintenance' ? 'selected' : ''); ?>>
                                Bảo trì
                            </option>
                        </select>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Cập nhật phòng
                        </button>
                        <a href="<?php echo e(route('admin.homestays.show', $homestay->id)); ?>" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sticky-top" style="top: 90px;">
            <!-- Homestay Info -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-home me-2"></i><?php echo e($homestay->name); ?>

                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block mb-1">Tổng số phòng</small>
                        <h4 class="mb-0"><?php echo e($homestay->total_rooms); ?></h4>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block mb-1">Đã thêm</small>
                        <h4 class="mb-0 text-primary">
                            <?php echo e($homestay->rooms->where('id', '!=', $room->id)->sum('quantity') + $room->quantity); ?>

                        </h4>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Khả dụng</small>
                        <h4 class="mb-0 text-success"><?php echo e($maxQuantity ?? 0); ?></h4>
                    </div>
                </div>
            </div>

            <!-- Current Room Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Thông tin hiện tại
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-2">
                        <small class="text-muted">Loại phòng:</small>
                        <div class="fw-semibold"><?php echo e($room->roomType->name ?? 'N/A'); ?></div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Số lượng hiện tại:</small>
                        <div class="fw-semibold"><?php echo e($room->quantity); ?></div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Giá ngày thường:</small>
                        <div class="fw-semibold text-primary">
                            <?php echo e(number_format($room->price_per_night)); ?>đ
                        </div>
                    </div>
                    <?php if($room->vip_price): ?>
                    <div class="mb-2">
                        <small class="text-muted">Giá cuối tuần:</small>
                        <div class="fw-semibold text-warning">
                            <?php echo e(number_format($room->vip_price)); ?>đ
                        </div>
                    </div>
                    <?php endif; ?>
                    <div>
                        <small class="text-muted">Trạng thái:</small>
                        <div>
                            <?php if($room->status == 'available'): ?>
                                <span class="badge bg-success">Sẵn sàng</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e($room->status); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .input-group-text {
        background-color: #f8f9fa;
        font-weight: 500;
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/homestays/rooms/edit.blade.php ENDPATH**/ ?>