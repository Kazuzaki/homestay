{{-- resources/views/admin/rooms/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Thêm Phòng')
@section('page-title', 'Thêm Phòng - ' . $homestay->name)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="fas fa-bed me-2 text-primary"></i>Thông tin phòng
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.rooms.store', $homestay->id) }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-medium">
                                Tên phòng <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="room_name" 
                                   class="form-control @error('room_name') is-invalid @enderror" 
                                   value="{{ old('room_name') }}"
                                   placeholder="VD: Phòng Deluxe hướng biển" 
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
                                   value="{{ old('quantity', 1) }}" 
                                   min="1" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                    <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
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
                                   value="{{ old('max_guests', 2) }}" 
                                   min="1" required>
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
                                       value="{{ old('price_per_night') }}" 
                                       min="0" step="1000"
                                       placeholder="200000" 
                                       required>
                                <span class="input-group-text">₫</span>
                            </div>
                            @error('price_per_night')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Giá cuối tuần (VNĐ/đêm) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="vip_price" 
                                       class="form-control @error('vip_price') is-invalid @enderror" 
                                       value="{{ old('vip_price') }}" 
                                       min="0" step="1000"
                                       placeholder="500000" 
                                       required>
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
                                   value="{{ old('room_size') }}" 
                                   min="0" step="0.1"
                                   placeholder="VD: 25">
                            <span class="input-group-text">m²</span>
                        </div>
                        @error('room_size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Mô tả phòng</label>
                        <textarea name="description" rows="4" 
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Mô tả chi tiết về phòng...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">Tiện nghi</label>
                        <textarea name="amenities" rows="3" 
                                  class="form-control @error('amenities') is-invalid @enderror" 
                                  placeholder="VD: Điều hòa, TV, Tủ lạnh, Ban công (cách nhau bởi dấu phẩy)">{{ old('amenities') }}</textarea>
                        @error('amenities')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Nhập các tiện nghi, cách nhau bởi dấu phẩy
                        </small>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-medium">
                            Trạng thái <span class="text-danger">*</span>
                        </label>
                        <select name="status" class="form-select" required>
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>
                                <i class="fas fa-check-circle"></i> Sẵn sàng
                            </option>
                            <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>
                                Không khả dụng
                            </option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>
                                Bảo trì
                            </option>
                        </select>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Lưu phòng
                        </button>
                        <a href="{{ route('admin.homestays.show', $homestay->id) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sticky-top" style="top: 20px;">
            <!-- Info Card -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-home me-2"></i>{{ $homestay->name }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Tổng số phòng</small>
                        <h4 class="mb-0">{{ $homestay->total_rooms }}</h4>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Đã thêm</small>
                        <h4 class="mb-0 text-primary">{{ $homestay->rooms->sum('quantity') }}</h4>
                    </div>
                    <hr class="my-3">
                    <div class="alert alert-info mb-0 small">
                        <i class="fas fa-info-circle me-1"></i>
                        Còn <strong>{{ $homestay->total_rooms - $homestay->rooms->sum('quantity') }}</strong> phòng có thể thêm
                    </div>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card border-0 bg-light">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Gợi ý
                    </h6>
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Giá cuối tuần thường cao hơn 20-30%
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Mô tả chi tiết giúp khách dễ quyết định
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check text-success me-2"></i>
                            Liệt kê đầy đủ tiện nghi trong phòng
                        </li>
                    </ul>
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
    }
</style>
@endpush