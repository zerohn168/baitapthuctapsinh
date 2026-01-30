@extends('layouts.app')

@section('title', 'Học: ' . $course->title)

@section('content')
<div class="learning-container">
    <div class="row g-0">
        <!-- Sidebar - Lesson List -->
        <div class="col-md-3 bg-dark text-white sidebar-lessons">
            <div class="p-3 border-bottom border-secondary">
                <a href="{{ route('courses.detail', $course->slug) }}" class="text-white text-decoration-none">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                </a>
            </div>
            <div class="p-3">
                <h6 class="mb-1">{{ $course->title }}</h6>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-success" style="width: {{ $progressPercent }}%"></div>
                </div>
                <small class="text-muted">{{ $completedLessons }}/{{ $totalLessons }} bài học ({{ $progressPercent }}%)</small>
            </div>
            
            <ul class="list-group list-group-flush">
                @foreach($course->lessons as $lessonItem)
                    <li class="list-group-item bg-dark text-white border-secondary {{ isset($lesson) && $lesson->id === $lessonItem->id ? 'active-lesson' : '' }}">
                        <a href="{{ route('learn.lesson', [$course->slug, $lessonItem->slug]) }}" 
                           class="text-decoration-none d-flex align-items-center {{ isset($lesson) && $lesson->id === $lessonItem->id ? 'text-primary' : 'text-white' }}">
                            @if(isset($progress[$lessonItem->id]) && $progress[$lessonItem->id])
                                <i class="fas fa-check-circle text-success me-2"></i>
                            @else
                                <i class="far fa-circle me-2"></i>
                            @endif
                            <span>{{ $lessonItem->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <div class="lesson-content p-4">
                @if(isset($lesson))
                    <h3 class="mb-4">{{ $lesson->title }}</h3>
                    
                    <!-- Video Player (only for video lessons) -->
                    @if($lesson->video_url && $lesson->video_type !== 'text')
                        <div class="ratio ratio-16x9 mb-4 bg-dark rounded">
                            @if(filter_var($lesson->video_url, FILTER_VALIDATE_URL))
                                @if(str_contains($lesson->video_url, 'youtube.com') || str_contains($lesson->video_url, 'youtu.be'))
                                    @php
                                        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $lesson->video_url, $matches);
                                        $youtubeId = $matches[1] ?? '';
                                    @endphp
                                    <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                                            allowfullscreen 
                                            class="rounded"></iframe>
                                @else
                                    <video controls class="w-100 rounded">
                                        <source src="{{ $lesson->video_url }}" type="video/mp4">
                                        Trình duyệt không hỗ trợ video.
                                    </video>
                                @endif
                            @else
                                <video controls class="w-100 rounded">
                                    <source src="{{ asset('storage/' . $lesson->video_url) }}" type="video/mp4">
                                    Trình duyệt không hỗ trợ video.
                                </video>
                            @endif
                        </div>
                    @endif
                    
                    <!-- Lesson Content -->
                    <div class="card">
                        <div class="card-body">
                            @if($lesson->video_type === 'text')
                                <!-- Text lesson - render as HTML -->
                                <div class="lesson-text-content">
                                    {!! str_replace(["\n## ", "\n# ", "\n- "], ["\n<h4>", "\n<h2>", "\n<li>"], nl2br(e($lesson->content))) !!}
                                </div>
                            @else
                                <!-- Video lesson - simple format -->
                                {!! nl2br(e($lesson->content)) !!}
                            @endif
                        </div>
                    </div>
                    
                    <!-- Navigation & Complete Button -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            @if($prevLesson)
                                <a href="{{ route('learn.lesson', [$course->slug, $prevLesson->slug]) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-chevron-left me-2"></i>Bài trước
                                </a>
                            @endif
                        </div>
                        
                        <div>
                            @if(isset($progress[$lesson->id]) && $progress[$lesson->id])
                                <button class="btn btn-success btn-mark-complete" data-lesson-id="{{ $lesson->id }}" data-completed="1">
                                    <i class="fas fa-check-circle me-2"></i>Đã hoàn thành
                                </button>
                            @else
                                <button class="btn btn-primary btn-mark-complete" data-lesson-id="{{ $lesson->id }}" data-completed="0" data-has-quiz="{{ $lesson->quizQuestions->count() > 0 ? '1' : '0' }}">
                                    <i class="far fa-circle me-2"></i>Đánh dấu hoàn thành
                                </button>
                            @endif
                        </div>
                        
                        <div>
                            @if($nextLesson)
                                <a href="{{ route('learn.lesson', [$course->slug, $nextLesson->slug]) }}" class="btn btn-primary">
                                    Bài tiếp<i class="fas fa-chevron-right ms-2"></i>
                                </a>
                            @else
                                <span class="text-success"><i class="fas fa-trophy me-2"></i>Bài cuối</span>
                            @endif
                        </div>
                    </div>
                @else
                    <!-- Course Overview -->
                    <div class="text-center py-5">
                        <i class="fas fa-play-circle fa-5x text-primary mb-4"></i>
                        <h3>Chào mừng đến với khóa học</h3>
                        <p class="lead text-muted">{{ $course->title }}</p>
                        @if($currentLesson)
                            <a href="{{ route('learn.lesson', [$course->slug, $currentLesson->slug]) }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-play me-2"></i>Bắt đầu học
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quiz Modal -->
<div class="modal fade" id="quizModal" tabindex="-1" aria-labelledby="quizModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="quizModalLabel">
                    <i class="fas fa-clipboard-check me-2"></i>Kiểm tra kiến thức
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="quizContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Đang tải câu hỏi...</p>
                </div>
            </div>
            <div class="modal-footer" id="quizFooter" style="display: none;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="submitQuiz">
                    <i class="fas fa-paper-plane me-2"></i>Nộp bài
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .learning-container {
        min-height: calc(100vh - 76px);
    }
    .sidebar-lessons {
        min-height: calc(100vh - 76px);
        position: sticky;
        top: 76px;
        overflow-y: auto;
        max-height: calc(100vh - 76px);
    }
    .list-group-item.active-lesson {
        background-color: #343a40 !important;
        border-left: 3px solid #5c6bc0;
    }
    .lesson-content {
        min-height: calc(100vh - 76px);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let currentLessonId = null;
    let quizQuestions = [];
    
    // Handle mark complete button
    $('.btn-mark-complete').click(function(e) {
        e.preventDefault();
        var btn = $(this);
        var lessonId = btn.data('lesson-id');
        var isCompleted = btn.data('completed');
        var hasQuiz = btn.data('has-quiz');
        
        console.log('Button clicked:', {lessonId, isCompleted, hasQuiz, hasJQuery: typeof $ !== 'undefined'});
        
        // If already completed, toggle back to incomplete
        if (isCompleted == 1) {
            toggleComplete(lessonId, true);
            return;
        }
        
        // If has quiz, show quiz modal
        if (hasQuiz == '1' || hasQuiz === 1) {
            currentLessonId = lessonId;
            loadQuiz(lessonId);
        } else {
            // No quiz, just mark as complete
            toggleComplete(lessonId, false);
        }
    });
    
    // Load quiz questions
    function loadQuiz(lessonId) {
        console.log('Loading quiz for lesson:', lessonId);
        $('#quizModal').modal('show');
        $('#quizContent').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Đang tải câu hỏi...</p>
            </div>
        `);
        $('#quizFooter').hide();
        
        $.ajax({
            url: '/api/lessons/' + lessonId + '/quiz',
            method: 'GET',
            success: function(response) {
                console.log('Quiz loaded successfully:', response);
                if (response.success && response.questions.length > 0) {
                    quizQuestions = response.questions;
                    displayQuiz(response.questions);
                } else {
                    console.log('No questions or unsuccessful response');
                    // No questions, just mark as complete
                    $('#quizModal').modal('hide');
                    toggleComplete(lessonId, false);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading quiz:', error, xhr);
                $('#quizModal').modal('hide');
                alert('Không thể tải câu hỏi. Vui lòng thử lại!');
            }
        });
    }
    
    // Display quiz questions
    function displayQuiz(questions) {
        let html = '<div class="alert alert-info">';
        html += '<i class="fas fa-info-circle me-2"></i>';
        html += 'Hoàn thành bài kiểm tra để tiếp tục. Cần đạt ít nhất 70% để qua bài.';
        html += '</div>';
        
        questions.forEach((question, index) => {
            html += '<div class="mb-4 p-3 border rounded">';
            html += '<h6 class="fw-bold mb-3">Câu ' + (index + 1) + ': ' + question.question + '</h6>';
            html += '<div class="form-check mb-2">';
            html += '<input class="form-check-input" type="radio" name="question_' + question.id + '" id="q' + question.id + '_a" value="a">';
            html += '<label class="form-check-label" for="q' + question.id + '_a">A. ' + question.option_a + '</label>';
            html += '</div>';
            html += '<div class="form-check mb-2">';
            html += '<input class="form-check-input" type="radio" name="question_' + question.id + '" id="q' + question.id + '_b" value="b">';
            html += '<label class="form-check-label" for="q' + question.id + '_b">B. ' + question.option_b + '</label>';
            html += '</div>';
            html += '<div class="form-check mb-2">';
            html += '<input class="form-check-input" type="radio" name="question_' + question.id + '" id="q' + question.id + '_c" value="c">';
            html += '<label class="form-check-label" for="q' + question.id + '_c">C. ' + question.option_c + '</label>';
            html += '</div>';
            html += '<div class="form-check mb-2">';
            html += '<input class="form-check-input" type="radio" name="question_' + question.id + '" id="q' + question.id + '_d" value="d">';
            html += '<label class="form-check-label" for="q' + question.id + '_d">D. ' + question.option_d + '</label>';
            html += '</div>';
            html += '</div>';
        });
        
        $('#quizContent').html(html);
        $('#quizFooter').show();
    }
    
    // Submit quiz
    $('#submitQuiz').click(function() {
        // Collect answers
        let answers = {};
        let allAnswered = true;
        
        quizQuestions.forEach(question => {
            let answer = $('input[name="question_' + question.id + '"]:checked').val();
            if (!answer) {
                allAnswered = false;
            }
            answers[question.id] = answer;
        });
        
        if (!allAnswered) {
            alert('Vui lòng trả lời tất cả các câu hỏi!');
            return;
        }
        
        // Submit answers
        $.ajax({
            url: '/api/lessons/' + currentLessonId + '/quiz',
            method: 'POST',
            data: {
                answers: answers,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    displayResults(response);
                }
            },
            error: function() {
                alert('Không thể nộp bài. Vui lòng thử lại!');
            }
        });
    });
    
    // Display quiz results
    function displayResults(response) {
        let html = '<div class="text-center mb-4">';
        
        if (response.passed) {
            html += '<div class="alert alert-success">';
            html += '<i class="fas fa-check-circle fa-3x mb-3"></i>';
            html += '<h4>Chúc mừng! Bạn đã vượt qua bài kiểm tra!</h4>';
        } else {
            html += '<div class="alert alert-danger">';
            html += '<i class="fas fa-times-circle fa-3x mb-3"></i>';
            html += '<h4>Chưa đạt! Hãy xem lại bài học và thử lại.</h4>';
        }
        
        html += '<p class="lead mb-0">Điểm: ' + response.score + '/100</p>';
        html += '<p>Số câu đúng: ' + response.correct_count + '/' + response.total_questions + '</p>';
        html += '</div></div>';
        
        // Show detailed results
        html += '<h5 class="mb-3">Chi tiết kết quả:</h5>';
        response.results.forEach((result, index) => {
            html += '<div class="mb-3 p-3 border rounded ' + (result.is_correct ? 'border-success bg-light' : 'border-danger') + '">';
            html += '<h6 class="fw-bold">Câu ' + (index + 1) + ': ' + result.question + '</h6>';
            html += '<p class="mb-1">Câu trả lời của bạn: <strong>' + (result.user_answer ? result.user_answer.toUpperCase() : 'Chưa trả lời') + '</strong></p>';
            html += '<p class="mb-1">Đáp án đúng: <strong class="text-success">' + result.correct_answer.toUpperCase() + '</strong></p>';
            if (result.explanation) {
                html += '<p class="mb-0 text-muted"><em>' + result.explanation + '</em></p>';
            }
            html += '</div>';
        });
        
        $('#quizContent').html(html);
        
        // Update footer buttons
        if (response.passed) {
            $('#quizFooter').html(`
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-success" id="completeAndNext">
                    <i class="fas fa-check me-2"></i>Hoàn thành và tiếp tục
                </button>
            `);
            
            $('#completeAndNext').click(function() {
                toggleComplete(currentLessonId, false, true);
            });
        } else {
            $('#quizFooter').html(`
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="retryQuiz">
                    <i class="fas fa-redo me-2"></i>Làm lại
                </button>
            `);
            
            $('#retryQuiz').click(function() {
                loadQuiz(currentLessonId);
            });
        }
    }
    
    // Toggle lesson complete status
    function toggleComplete(lessonId, isCompleted, redirectNext = false) {
        var url = isCompleted ? '{{ route("learn.incomplete", ":id") }}' : '{{ route("learn.complete", ":id") }}';
        url = url.replace(':id', lessonId);
        
        console.log('Toggling complete:', {lessonId, isCompleted, url});
        
        $.ajax({
            url: url,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log('Success:', response);
                if(response.success) {
                    if (redirectNext) {
                        @if($nextLesson)
                            window.location.href = '{{ route("learn.lesson", [$course->slug, $nextLesson->slug]) }}';
                        @else
                            location.reload();
                        @endif
                    } else {
                        location.reload();
                    }
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr.responseText);
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
            }
        });
    }
});
</script>
@endpush
