<?php
require_once __DIR__ . '/bootstrap/app.php';
require_once __DIR__ . '/artisan';

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;

echo "=== USER COUNT DEBUG ===\n\n";

$totalUsers = User::count();
$adminCount = User::where('role', 'admin')->count();
$teacherCount = User::where('role', 'giao_vien')->count();
$studentCount = User::where('role', 'hoc_vien')->count();

echo "Total Users (tất cả có role): $totalUsers\n";
echo "  - Admins: $adminCount\n";
echo "  - Teachers (role=giao_vien): $teacherCount\n";
echo "  - Students (role=hoc_vien): $studentCount\n";
echo "  - Sum: " . ($adminCount + $teacherCount + $studentCount) . "\n\n";

// Check for users with null or empty role
$nullRoleUsers = User::whereNull('role')->count();
$emptyRoleUsers = User::where('role', '')->count();
echo "Users with null role: $nullRoleUsers\n";
echo "Users with empty role: $emptyRoleUsers\n\n";

// Check for other roles
$otherRoles = User::distinct()->pluck('role')->toArray();
echo "All distinct roles: " . json_encode($otherRoles) . "\n\n";

// Count from models
$studentModelCount = Student::count();
$teacherModelCount = Teacher::count();
echo "Student model count: $studentModelCount\n";
echo "Teacher model count: $teacherModelCount\n\n";

// List all users
echo "=== ALL USERS ===\n";
User::select('id', 'username', 'name', 'role')->orderBy('role')->get()->each(function($user) {
    echo "ID: {$user->id}, Role: {$user->role}, Name: {$user->name}, Username: {$user->username}\n";
});
