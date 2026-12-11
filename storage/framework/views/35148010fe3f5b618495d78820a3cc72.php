

<?php
    $currentRooms = $homestay->rooms->sum('quantity');
    $availableSlots = $homestay->total_rooms - $currentRooms;
?>

<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-semibold">
                    <i class="fas fa-bed me-2"></i>Thêm Phòng - <?php echo e($homestay->name); ?>

                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="addRoomForm" action="<?php echo e(route('admin.rooms.store', $homestay->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <?php if($availableSlots <= 0): ?>
                        <div class="alert alert-danger border-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Không thể thêm phòng!</strong><br>
                            Homestay đã đủ <?php echo e($homestay->total_rooms); ?> phòng. 
                            Vui lòng tăng "Tổng số phòng" trong cài đặt.
                        </div>
                    <?php else: ?>
                        <!-- Info Alert -->
                        <div class="alert alert-info bg-info bg-opacity-10 border-0 mb-4">
                            <div class="d-flex">
                                <i class="fas fa-info-circle me-2 mt-1"></i>
                                <div>
                                    <strong>Thông tin homestay:</strong><br>
                                    Tổng: <strong><?php echo e($homestay->total_rooms); ?></strong> | 
                                    Đã thêm: <strong><?php echo e($currentRooms); ?></strong> | 
                                    <span class="text-success">Còn lại: <strong><?php echo e($availableSlots); ?></strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-medium">
                                    Tên phòng <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="room_name" 
                                       class="form-control" 
                                       placeholder="VD: Phòng Deluxe hướng biển" 
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    Số lượng <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="quantity" 
                                       class="form-control" 
                                       value="1" 
                                       min="1" 
                                       max="<?php echo e($availableSlots); ?>" 
                                       required>
                                <small class="text-muted">Tối đa: <?php echo e($availableSlots); ?></small>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Loại phòng <span class="text-danger">*</span>
                                </label>
                                <select name="room_type_id" class="form-select" required>
                                    <option value="">-- Chọn loại phòng --</option>
                                    <?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($type->id); ?>"><?php echo e($type->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Số khách tối đa <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="max_guests" 
                                       class="form-control" 
                                       value="2" 
                                       min="1" 
                                       required>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Giá ngày thường (VNĐ/đêm) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="price_per_night" 
                                           class="form-control" 
                                           min="0" step="1000"
                                           placeholder="200000" 
                                           required>
                                    <span class="input-group-text">₫</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Giá cuối tuần (VNĐ/đêm) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="vip_price" 
                                           class="form-control" 
                                           min="0" step="1000"
                                           placeholder="500000" 
                                           required>
                                    <span class="input-group-text">₫</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-medium">Diện tích (m²)</label>
                            <div class="input-group">
                                <input type="number" name="room_size" 
                                       class="form-control" 
                                       min="0" step="0.1"
                                       placeholder="VD: 25">
                                <span class="input-group-text">m²</span>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-medium">Mô tả phòng</label>
                            <textarea name="description" rows="3" 
                                      class="form-control"
                                      placeholder="Mô tả chi tiết về phòng..."></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-medium">Tiện nghi</label>
                            <textarea name="amenities" rows="2" 
                                      class="form-control" 
                                      placeholder="VD: Điều hòa, TV, Tủ lạnh, Ban công (cách nhau bởi dấu phẩy)"></textarea>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Nhập các tiện nghi, cách nhau bằng dấu phẩy
                            </small>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-medium">
                                Trạng thái <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-select" required>
                                <option value="available" selected>Sẵn sàng</option>
                                <option value="unavailable">Không khả dụng</option>
                                <option value="maintenance">Bảo trì</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Hủy
                    </button>
                    <?php if($availableSlots > 0): ?>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Lưu phòng
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('addRoomForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalHTML = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang lưu...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('addRoomModal'));
            modal.hide();
            
            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            alertDiv.style.zIndex = '9999';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            setTimeout(() => location.reload(), 1000);
        } else {
            alert(data.message || 'Có lỗi xảy ra!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi thêm phòng!');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
    });
});

// Reset form when modal closes
document.getElementById('addRoomModal')?.addEventListener('hidden.bs.modal', function() {
    document.getElementById('addRoomForm')?.reset();
});
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\Users\Administrator\Downloads\homestay-ngoc-khanh\resources\views/admin/homestays/partials/room-modal.blade.php ENDPATH**/ ?>