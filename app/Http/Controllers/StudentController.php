<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        // Chỉ hiển thị student có user với role = 'hoc_vien'
        $students = Student::whereHas('user', function($query) {
            $query->where('role', 'hoc_vien');
        })->with(['classroom', 'user'])->paginate(10);
        $classes = Classroom::orderBy('name')->get();

        return view('pages.laravel-examples.student-management', compact('students', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'parent_name' => 'nullable|string|max:100',
            'class_id' => 'nullable|exists:classes,id',
            'role' => 'nullable|in:admin,giao_vien,hoc_vien',
        ]);

        // Generate unique username from full name
        $baseUsername = strtolower(str_replace(' ', '', $validated['full_name']));
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // Generate email
        $baseEmail = strtolower(str_replace(' ', '.', $validated['full_name'])) . '@hocthem.com';
        $email = $baseEmail;
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = str_replace('@hocthem.com', '+' . $counter . '@hocthem.com', $baseEmail);
            $counter++;
        }

        // Create user with unique username and default password
        $user = User::create([
            'username' => $username,
            'name' => $validated['full_name'],
            'email' => $email,
            'password' => Hash::make('12345678'),
            'role' => $validated['role'] ?? 'hoc_vien',
        ]);

        // Create student
        $validated['user_id'] = $user->id;
        $validated['role'] = $validated['role'] ?? 'hoc_vien';
        Student::create($validated);

        return redirect()->route('student')->with('success', 'Thêm học viên thành công!');
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'parent_name' => 'nullable|string|max:100',
            'class_id' => 'nullable|exists:classes,id',
            'role' => 'nullable|in:admin,giao_vien,hoc_vien',
        ]);

        $student->update($validated);

        return redirect()->route('student')->with('success', 'Cập nhật thành công!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('student')->with('success', 'Xóa học viên thành công!');
    }
}