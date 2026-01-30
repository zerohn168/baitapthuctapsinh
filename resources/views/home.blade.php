@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-4">Học mọi lúc, mọi nơi</h1>
                <p class="lead mb-4">Khám phá hàng nghìn khóa học chất lượng cao từ các giảng viên hàng đầu. Bắt đầu hành trình học tập của bạn ngay hôm nay!</p>
                <a href="#courses" class="btn btn-light btn-lg">
                    <i class="fas fa-play-circle me-2"></i>Khám phá ngay
                </a>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <i class="fas fa-laptop-code fa-10x opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section id="courses" class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Bộ lọc</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('home') }}" method="GET">
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            
                            <!-- Category Filter -->
                            <div class="mb-4">
                                <h6 class="fw-bold">Danh mục</h6>
                                <div class="list-group list-group-flush">
                                    <a href="{{ route('home', request()->except('category')) }}" 
                                       class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                                        Tất cả
                                    </a>
                                    @foreach($categories as $category)
                                        <a href="{{ route('home', array_merge(request()->except('category'), ['category' => $category->id])) }}" 
                                           class="list-group-item list-group-item-action {{ request('category') == $category->id ? 'active' : '' }}">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Sort -->
                            <div class="mb-3">
                                <h6 class="fw-bold">Sắp xếp</h6>
                                <select name="sort" class="form-select" onchange="this.form.submit()">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Phổ biến nhất</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Course List -->
            <div class="col-lg-9">
                @if(request('search'))
                    <div class="alert alert-info">
                        <i class="fas fa-search me-2"></i>
                        Kết quả tìm kiếm cho: <strong>"{{ request('search') }}"</strong>
                        <a href="{{ route('home') }}" class="float-end text-decoration-none">Xóa bộ lọc</a>
                    </div>
                @endif
                
                @if($courses->count() > 0)
                    <div class="row">
                        @foreach($courses as $course)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card course-card h-100">
                                    <a href="{{ route('courses.detail', $course->slug) }}">
                                        @if($course->thumbnail)
                                            <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top" alt="{{ $course->title }}">
                                        @else
                                            <img src="https://via.placeholder.com/400x250?text={{ urlencode($course->title) }}" class="card-img-top" alt="{{ $course->title }}">
                                        @endif
                                    </a>
                                    <div class="card-body d-flex flex-column">
                                        <span class="badge badge-category mb-2" style="width: fit-content;">{{ $course->category->name ?? 'Chưa phân loại' }}</span>
                                        <h5 class="card-title">
                                            <a href="{{ route('courses.detail', $course->slug) }}" class="text-decoration-none text-dark">
                                                {{ Str::limit($course->title, 50) }}
                                            </a>
                                        </h5>
                                        <p class="card-text text-muted small flex-grow-1">
                                            {{ Str::limit($course->short_description, 80) }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <div class="price-tag">
                                                @if($course->sale_price)
                                                    <span class="original-price">{{ number_format($course->price) }}đ</span>
                                                    <span>{{ number_format($course->sale_price) }}đ</span>
                                                @else
                                                    <span>{{ number_format($course->price) }}đ</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-play-circle me-1"></i>{{ $course->lessons->count() }} bài
                                            </small>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white border-top-0">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $course->instructor->avatar_url ?? asset('images/default-avatar.png') }}" 
                                                 class="rounded-circle me-2" 
                                                 style="width: 30px; height: 30px; object-fit: cover;">
                                            <small class="text-muted">{{ $course->instructor->name ?? 'Unknown' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $courses->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-4x text-muted mb-3"></i>
                        <h5>Không tìm thấy khóa học</h5>
                        <p class="text-muted">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">Xem tất cả khóa học</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Tại sao chọn chúng tôi?</h2>
            <p class="text-muted">Nền tảng học trực tuyến hàng đầu với nhiều ưu điểm vượt trội</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-chalkboard-teacher fa-2x"></i>
                    </div>
                    <h5>Giảng viên chất lượng</h5>
                    <p class="text-muted">Đội ngũ giảng viên giàu kinh nghiệm, chuyên môn cao</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h5>Học mọi lúc, mọi nơi</h5>
                    <p class="text-muted">Truy cập khóa học 24/7 trên mọi thiết bị</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-certificate fa-2x"></i>
                    </div>
                    <h5>Chứng chỉ hoàn thành</h5>
                    <p class="text-muted">Nhận chứng chỉ sau khi hoàn thành khóa học</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection