@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8">
            <!-- Course Header -->
            <div class="card mb-4">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top" style="max-height: 350px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h2 class="card-title">{{ $course->title }}</h2>
                    <p class="text-muted">{{ $course->short_description }}</p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $course->instructor->avatar_url }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                        <div>
                            <small class="text-muted">Giảng viên</small>
                            <div class="fw-bold">{{ $course->instructor->name }}</div>
                        </div>
                    </div>
                    
                    <div class="row text-center border-top pt-3">
                        <div class="col-4">
                            <div class="fw-bold text-primary fs-5">{{ $course->lessons->count() }}</div>
                            <small class="text-muted">Bài học</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary fs-5">{{ $totalDuration }} phút</div>
                            <small class="text-muted">Thời lượng</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary fs-5">{{ $completedCount }}/{{ $course->lessons->count() }}</div>
                            <small class="text-muted">Đã hoàn thành</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Progress -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Tiến độ học tập</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ number_format($progressPercent, 0) }}% hoàn thành</span>
                        <span>{{ $completedCount }}/{{ $course->lessons->count() }} bài học</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progressPercent }}%">
                            {{ number_format($progressPercent, 0) }}%
                        </div>
                    </div>
                    
                    @if($progressPercent >= 100)
                        <div class="alert alert-success mt-3 mb-0">
                            <i class="fas fa-trophy me-2"></i>
                            <strong>Chúc mừng!</strong> Bạn đã hoàn thành khóa học này!
                        </div>
                    @elseif($currentLesson)
                        <div class="mt-3">
                            <a href="{{ route('learn.lesson', [$course->slug, $currentLesson->slug]) }}" class="btn btn-primary">
                                <i class="fas fa-play me-1"></i>Tiếp tục học
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Lesson List -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Nội dung khóa học</h5>
                </div>
                <div class="list-group list-group-flush" style="max-height: 600px; overflow-y: auto;">
                    @foreach($course->lessons as $index => $lesson)
                        @php
                            $isCompleted = isset($progress[$lesson->id]) && $progress[$lesson->id];
                        @endphp
                        <a href="{{ route('learn.lesson', [$course->slug, $lesson->slug]) }}" class="list-group-item list-group-item-action d-flex align-items-center {{ $isCompleted ? 'bg-light' : '' }}">
                            <span class="badge {{ $isCompleted ? 'bg-success' : 'bg-secondary' }} me-3">
                                @if($isCompleted)
                                    <i class="fas fa-check"></i>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold {{ $isCompleted ? 'text-success' : '' }}">
                                    {{ Str::limit($lesson->title, 35) }}
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>{{ $lesson->duration ?? 0 }} phút
                                    @if($lesson->video_url)
                                        <i class="fas fa-video ms-2"></i>
                                    @endif
                                </small>
                            </div>
                            @if($isCompleted)
                                <i class="fas fa-check-circle text-success"></i>
                            @else
                                <i class="fas fa-play-circle text-primary"></i>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
