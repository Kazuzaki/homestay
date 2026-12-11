@extends('layouts.app')

@section('title', 'Đánh giá - Homestay Ngọc Khánh')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-star"></i> Đánh giá homestay</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>{{ $booking->room->homestay->name }}</strong><br>
                    Mã đặt phòng: <code>{{ $booking->booking_code }}</code>
                </div>

                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                    <div class="mb-4 text-center">
                        <label class="form-label d-block">Đánh giá của bạn <span class="text-danger">*</span></label>
                        <div class="star-rating-input">
                            <input type="radio" name="rating" value="5" id="star5" required>
                            <label for="star5"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="4" id="star4">
                            <label for="star4"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="3" id="star3">
                            <label for="star3"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="2" id="star2">
                            <label for="star2"><i class="fas fa-star"></i></label>
                            <input type="radio" name="rating" value="1" id="star1">
                            <label for="star1"><i class="fas fa-star"></i></label>
                        </div>
                        @error('rating')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Nhận xét của bạn <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('comment') is-invalid @enderror" 
                                  id="comment" 
                                  name="comment" 
                                  rows="5"
                                  placeholder="Chia sẻ trải nghiệm của bạn về homestay này..."
                                  required>{{ old('comment') }}</textarea>
                        @error('comment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Tối thiểu 10 ký tự</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Gửi đánh giá
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .star-rating-input {
        display: inline-block;
        font-size: 2.5rem;
        direction: rtl;
    }
    .star-rating-input input {
        display: none;
    }
    .star-rating-input label {
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s;
        padding: 0 5px;
    }
    .star-rating-input label:hover,
    .star-rating-input label:hover ~ label,
    .star-rating-input input:checked ~ label {
        color: #fbbf24;
    }
</style>
@endpush
@endsection