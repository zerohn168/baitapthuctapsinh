@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Course Header -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('home', ['category' => $course->category_id]) }}">{{ $course->category->name ?? 'Danh mục' }}</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($course->title, 30) }}</li>
                </ol>
            </nav>
            
            <h1 class="mb-3">{{ $course->title }}</h1>
            
            <p class="lead text-muted">{{ $course->short_description }}</p>
            
            <!-- Course Meta -->
            <div class="d-flex flex-wrap align-items-center mb-4">
                <div class="me-4">
                    <span class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($averageRating))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </span>
                    <span class="ms-1">{{ number_format($averageRating, 1) }} ({{ $totalReviews }} đánh giá)</span>
                </div>
                <div class="me-4">
                    <i class="fas fa-users me-1"></i>
                    {{ $course->students()->count() }} học viên
                </div>
                <div class="me-4">
                    <i class="fas fa-play-circle me-1"></i>
                    {{ $course->lessons->count() }} bài học
                </div>
            </div>
            
            <!-- Instructor -->
            <div class="d-flex align-items-center mb-4">
                <img src="{{ $course->instructor->avatar_url ?? asset('images/default-avatar.png') }}" 
                     class="rounded-circle me-3" 
                     style="width: 50px; height: 50px; object-fit: cover;">
                <div>
                    <small class="text-muted">Giảng viên</small>
                    <div class="fw-bold">{{ $course->instructor->name ?? 'Unknown' }}</div>
                </div>
            </div>
            
            <!-- Course Image -->
            <div class="mb-4">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" class="img-fluid rounded" alt="{{ $course->title }}">
                @else
                    <img src="https://via.placeholder.com/800x450?text={{ urlencode($course->title) }}" class="img-fluid rounded" alt="{{ $course->title }}">
                @endif
            </div>
            
            <!-- Course Content -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Nội dung khóa học</h5>
                </div>
                <div class="card-body">
                    {!! nl2br(e($course->content)) !!}
                </div>
            </div>
            
            <!-- Lessons List -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Danh sách bài học ({{ $course->lessons->count() }} bài)</h5>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($course->lessons as $index => $lesson)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary me-2">{{ $index + 1 }}</span>
                                {{ $lesson->title }}
                                @if($lesson->is_preview)
                                    <span class="badge bg-success ms-2">Xem trước</span>
                                @endif
                            </div>
                            <span class="text-muted small">
                                @if($lesson->duration)
                                    {{ $lesson->duration }} phút
                                @endif
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Chưa có bài học nào</li>
                    @endforelse
                </ul>
            </div>
            
            <!-- Reviews Section -->
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Đánh giá ({{ $totalReviews }})</h5>
                    @auth
                        @if($hasPurchased && !$course->reviews()->where('user_id', auth()->id())->exists())
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                <i class="fas fa-pen me-1"></i>Viết đánh giá
                            </button>
                        @endif
                    @endauth
                </div>
                <div class="card-body">
                    @forelse($course->reviews as $review)
                        <div class="d-flex mb-4">
                            <img src="{{ $review->user->avatar_url }}" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ $review->user->name }}</strong>
                                        <span class="rating ms-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star small"></i>
                                                @else
                                                    <i class="far fa-star small"></i>
                                                @endif
                                            @endfor
                                        </span>
                                    </div>
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 mt-2">{{ $review->comment }}</p>
                            </div>
                        </div>
                        @if(!$loop->last)
                            <hr>
                        @endif
                    @empty
                        <p class="text-muted text-center mb-0">Chưa có đánh giá nào</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 80px;">
                <div class="card-body">
                    <!-- Price -->
                    <div class="text-center mb-4">
                        @if($course->sale_price)
                            <div class="text-muted text-decoration-line-through">{{ number_format($course->price) }}đ</div>
                            <div class="display-5 fw-bold text-primary">{{ number_format($course->sale_price) }}đ</div>
                            <span class="badge bg-danger">
                                Giảm {{ round((($course->price - $course->sale_price) / $course->price) * 100) }}%
                            </span>
                        @else
                            <div class="display-5 fw-bold text-primary">{{ number_format($course->price) }}đ</div>
                        @endif
                    </div>
                    
                    <!-- Action Buttons -->
                    @auth
                        @if($hasPurchased)
                            <a href="{{ route('learn.course', $course->slug) }}" class="btn btn-success btn-lg w-100 mb-3">
                                <i class="fas fa-play me-2"></i>Học ngay
                            </a>
                        @else
                            @if(auth()->user()->hasInCart($course))
                                <a href="{{ route('cart.index') }}" class="btn btn-secondary btn-lg w-100 mb-3">
                                    <i class="fas fa-shopping-cart me-2"></i>Đã trong giỏ hàng
                                </a>
                            @else
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                        <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ hàng
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để mua
                        </a>
                    @endauth
                    
                    <!-- Course Info -->
                    <hr>
                    <h6 class="mb-3">Khóa học bao gồm:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-play-circle text-primary me-2"></i>{{ $course->lessons->count() }} bài học</li>
                        <li class="mb-2"><i class="fas fa-clock text-primary me-2"></i>Truy cập trọn đời</li>
                        <li class="mb-2"><i class="fas fa-mobile-alt text-primary me-2"></i>Học trên mọi thiết bị</li>
                        <li class="mb-2"><i class="fas fa-certificate text-primary me-2"></i>Chứng chỉ hoàn thành</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Courses -->
    @if($relatedCourses->count() > 0)
    <div class="mt-5">
        <h4 class="mb-4">Khóa học liên quan</h4>
        <div class="row">
            @foreach($relatedCourses as $related)
                <div class="col-md-3 mb-4">
                    <div class="card course-card h-100">
                        <a href="{{ route('courses.detail', $related->slug) }}">
                            @if($related->thumbnail)
                                <img src="{{ asset('storage/' . $related->thumbnail) }}" class="card-img-top" alt="{{ $related->title }}">
                            @else
                                <img src="https://via.placeholder.com/300x180" class="card-img-top" alt="{{ $related->title }}">
                            @endif
                        </a>
                        <div class="card-body">
                            <h6><a href="{{ route('courses.detail', $related->slug) }}" class="text-decoration-none text-dark">{{ Str::limit($related->title, 40) }}</a></h6>
                            <div class="price-tag">
                                @if($related->sale_price)
                                    <span>{{ number_format($related->sale_price) }}đ</span>
                                @else
                                    <span>{{ number_format($related->price) }}đ</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Review Modal -->
@auth
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('reviews.store', $course->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Đánh giá khóa học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Số sao</label>
                        <div class="rating-input">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                <label for="star{{ $i }}"><i class="fas fa-star"></i></label>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nhận xét</label>
                        <textarea name="comment" class="form-control" rows="4" required minlength="10" placeholder="Chia sẻ trải nghiệm của bạn về khóa học..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth
@endsection

@push('styles')
<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .rating-input input {
        display: none;
    }
    .rating-input label {
        cursor: pointer;
        font-size: 1.5rem;
        color: #ddd;
        padding: 0 5px;
    }
    .rating-input label:hover,
    .rating-input label:hover ~ label,
    .rating-input input:checked ~ label {
        color: #ffc107;
    }
</style>
@endpush
