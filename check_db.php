<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

// Check if we can access database
try {
    $users = \App\Models\User::count();
    $lessons = \App\Models\Lesson::count();
    $quizzes = \App\Models\QuizQuestion::count();
    
    echo "Database Status:\n";
    echo "Users: " . $users . "\n";
    echo "Lessons: " . $lessons . "\n";
    echo "Quiz Questions: " . $quizzes . "\n";
    
    if ($quizzes === 0 && $lessons > 0) {
        echo "\nDatabase not seeded! Run: php artisan migrate:fresh --seed\n";
    }
    
    if ($lessons > 0) {
        $lesson1 = \App\Models\Lesson::find(1);
        echo "\nLesson 1: " . ($lesson1 ? $lesson1->title : "NOT FOUND") . "\n";
        if ($lesson1) {
            echo "Quiz questions count: " . $lesson1->quizQuestions()->count() . "\n";
        }
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
