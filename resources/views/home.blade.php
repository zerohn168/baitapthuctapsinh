@extends('frontend.layouts.app')

@section('title', 'Trang chủ')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Chào mừng đến với cửa hàng của chúng tôi</h1>
                <p class="lead mb-4">Khám phá các sản phẩm chất lượng cao với giá tốt nhất</p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Xem sản phẩm</a>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/600x400?text=Shopping" alt="Hero" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="featured-products mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0">🔥 Sản phẩm khuyến mãi</h2>
            <a href="{{ route('products.sale') }}" class="btn btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm">
                    @if($product->sale_price)
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                        -{{ number_format((($product->regular_price - $product->sale_price) / $product->regular_price) * 100, 0) }}%
                    </span>
                    @endif
                    <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                        <div class="mb-3">
                            @if($product->sale_price)
                            <span class="text-decoration-line-through text-muted">{{ number_format($product->regular_price, 0, ',', '.') }}đ</span>
                            <span class="text-danger fw-bold d-block fs-5">{{ number_format($product->sale_price, 0, ',', '.') }}đ</span>
                            @else
                            <span class="fw-bold fs-5">{{ number_format($product->regular_price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Products -->
@if($latestProducts->count() > 0)
<section class="latest-products mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0">🆕 Sản phẩm mới nhất</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row g-4">
            @foreach($latestProducts as $product)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm">
                    @if($product->sale_price)
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                        -{{ number_format((($product->regular_price - $product->sale_price) / $product->regular_price) * 100, 0) }}%
                    </span>
                    @endif
                    <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                        <div class="mb-3">
                            @if($product->sale_price)
                            <span class="text-decoration-line-through text-muted">{{ number_format($product->regular_price, 0, ',', '.') }}đ</span>
                            <span class="text-danger fw-bold d-block fs-5">{{ number_format($product->sale_price, 0, ',', '.') }}đ</span>
                            @else
                            <span class="fw-bold fs-5">{{ number_format($product->regular_price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Categories -->
@if($categories->count() > 0)
<section class="categories mb-5 bg-light py-5">
    <div class="container">
        <h2 class="h3 mb-4 text-center">📁 Danh mục sản phẩm</h2>
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-md-4 col-lg-2">
                <div class="card text-center h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text small text-muted">
                            {{ $category->products_count }} sản phẩm
                            @if($category->posts_count > 0)
                            <br>{{ $category->posts_count }} bài viết
                            @endif
                        </p>
                        <a href="{{ route('products.category', $category->slug) }}" class="btn btn-sm btn-outline-primary">Xem</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Posts -->
@if($latestPosts->count() > 0)
<section class="latest-posts mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0">📰 Tin tức mới nhất</h2>
            <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row g-4">
            @foreach($latestPosts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    @if($post->featured_image)
                    <img src="{{ $post->featured_image }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($post->excerpt, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $post->published_at->format('d/m/Y') }}</small>
                            <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-sm btn-primary">Đọc thêm</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Features -->
<section class="features py-5 bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                    <h5>Giao hàng nhanh</h5>
                    <p class="text-muted">Miễn phí vận chuyển cho đơn hàng trên 500k</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5>Thanh toán an toàn</h5>
                    <p class="text-muted">Bảo mật thông tin 100%</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="fas fa-undo-alt fa-3x text-primary mb-3"></i>
                    <h5>Đổi trả dễ dàng</h5>
                    <p class="text-muted">Đổi trả trong vòng 7 ngày</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                    <h5>Hỗ trợ 24/7</h5>
                    <p class="text-muted">Luôn sẵn sàng hỗ trợ khách hàng</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
