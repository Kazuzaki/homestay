@extends('layouts.admin')

@section('title', 'Sửa Phòng')
@section('page-title', 'Sửa Phòng - ' . $homestay->name)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="fas fa-bed me-2 text-primary"></i>Chỉnh sửa thông tin phòng
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.rooms.update', [$homestay->id, $room->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-medium">
                                Tên phòng <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="room_name" 
                                   class="form-control @error('room_name') is-invalid @enderror" 
                                   value="{{ old('room_name', $room->room_name) }}"
                                   required>
                            @error('room_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-medium">
                                Số lượng <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="quantity" 
                                   class="form-control @error('quantity') is-invalid @enderror" 
                                   value="{{ old('quantity', $room->quantity) }}" 
                                   min="1"
                                   max="{{ $maxQuantity ?? 100 }}"
                                   required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Tối đa: {{ $maxQuantity ?? 100 }}</small>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Loại phòng <span class="text-danger">*</span>
                            </label>
                            <select name="room_type_id" 
                                    class="form-select @error('room_type_id') is-invalid @enderror" 
                                    required>
                                <option value="">-- Chọn loại phòng --</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" 
                                            {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('room_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Số khách tối đa <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="max_guests" 
                                   class="form-control @error('max_guests') is-invalid @enderror" 
                                   value="{{ old('max_guests', $room->max_guests) }}" 
                                   min="1" 
                                   required>
                            @error('max_guests')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Giá ngày thường (VNĐ/đêm) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="price_per_night" 
                                       class="form-control @error('price_per_night') is-invalid @enderror" 
                                       value="{{ old('price_per_night', $room->price_per_night) }}" 
                                       min="0" step="1000"
                                       required>
                                <span class="input-group-text">₫</span>
                            </div>
                            @error('price_per_night')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Giá cuối tuần (VNĐ/đêm)
                            </label>
                            <div class="input-group">
                                <input type="number" name="vip_price" 
                                       class="form-control @error('vip_price') is-invalid @enderror" 
                                       value="{{ old('vip_price', $room->vip_price) }}" 
                                       min="0" step="1000">
                                <span class="input-group-text">₫</span>
                            </div>
                            @error('vip_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Diện tích (m²)</label>
                        <div class="input-group">
                            <input type="number" name="room_size" 
                                   class="form-control @error('room_size') is-invalid @enderror" 
                                   value="{{ old('room_size', $room->room_size) }}" 
                                   min="0" step="0.1">
                            <span class="input-group-text">m²</span>
                        </div>
                        @error('room_size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Mô tả phòng</label>
                        <textarea name="description" rows="4" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $room->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Tiện nghi</label>
                        <textarea name="amenities" rows="3" 
                                  class="form-control @error('amenities') is-invalid @enderror">{{ old('amenities', $room->amenities) }}</textarea>
                        @error('amenities')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                            <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>
                                Sẵn sàng
                            </option>
                            <option value="unavailable" {{ old('status', $room->status) == 'unavailable' ? 'selected' : '' }}>
                                Không khả dụng
                            </option>
                            <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>
                                Bảo trì
                            </option>
                        </select>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Cập nhật phòng
                        </button>
                        <a href="{{ route('admin.homestays.show', $homestay->id) }}" 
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
                        <i class="fas fa-home me-2"></i>{{ $homestay->name }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block mb-1">Tổng số phòng</small>
                        <h4 class="mb-0">{{ $homestay->total_rooms }}</h4>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block mb-1">Đã thêm</small>
                        <h4 class="mb-0 text-primary">
                            {{ $homestay->rooms->where('id', '!=', $room->id)->sum('quantity') + $room->quantity }}
                        </h4>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Khả dụng</small>
                        <h4 class="mb-0 text-success">{{ $maxQuantity ?? 0 }}</h4>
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
                        <div class="fw-semibold">{{ $room->roomType->name ?? 'N/A' }}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Số lượng hiện tại:</small>
                        <div class="fw-semibold">{{ $room->quantity }}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Giá ngày thường:</small>
                        <div class="fw-semibold text-primary">
                            {{ number_format($room->price_per_night) }}đ
                        </div>
                    </div>
                    @if($room->vip_price)
                    <div class="mb-2">
                        <small class="text-muted">Giá cuối tuần:</small>
                        <div class="fw-semibold text-warning">
                            {{ number_format($room->vip_price) }}đ
                        </div>
                    </div>
                    @endif
                    <div>
                        <small class="text-muted">Trạng thái:</small>
                        <div>
                            @if($room->status == 'available')
                                <span class="badge bg-success">Sẵn sàng</span>
                            @else
                                <span class="badge bg-secondary">{{ $room->status }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .input-group-text {
        background-color: #f8f9fa;
        font-weight: 500;
    }
</style>
@endpush