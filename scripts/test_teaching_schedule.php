<?php
// Test the teaching schedule page
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
    
    // Get a teacher user from database
    $teacher = \App\Models\User::where('role', 'giao_vien')->first();
    
    if (!$teacher) {
        echo json_encode([
            'error' => 'No teacher user found',
            'users_count' => \App\Models\User::count()
        ]);
        exit;
    }
    
    echo json_encode([
        'teacher_found' => true,
        'teacher_id' => $teacher->id,
        'teacher_name' => $teacher->name,
        'teacher_role' => $teacher->role,
        'can_access_teaching_schedule' => $teacher->role === 'giao_vien'
    ]);
} catch (\Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'line' => $e->getLine()
    ]);
}
