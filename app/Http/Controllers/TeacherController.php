<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    /**
     * Hiển thị danh sách giáo viên
     */
    public function index()
    {
        // Lấy danh sách giáo viên kèm môn dạy (many-to-many)
        $teachers = Teacher::with(['subjects', 'user'])->paginate(10);

        // Lấy danh sách môn học để fill select multiple trong modal
        $subjects = Subject::orderBy('name')->get();

        return view('pages.laravel-examples.teacher-management', compact('teachers', 'subjects'));
    }

    /**
     * Lưu giáo viên mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'email'     => 'nullable|email|unique:teachers,email',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'qualification' => 'nullable|in:bachelor,master,doctorate',
            'experience' => 'nullable|integer|min:0',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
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
        $email = $validated['email'] ?? null;
        if (empty($email)) {
            $baseEmail = strtolower(str_replace(' ', '.', $validated['full_name'])) . '@hocthem.com';
            $email = $baseEmail;
            $counter = 1;
            while (User::where('email', $email)->exists()) {
                $email = str_replace('@hocthem.com', '+' . $counter . '@hocthem.com', $baseEmail);
                $counter++;
            }
        }

        // Create user
        $user = User::create([
            'username' => $username,
            'name' => $validated['full_name'],
            'email' => $email,
            'password' => Hash::make('12345678'),
            'role' => 'giao_vien',
        ]);
        $user_id = $user->id;

        // Tạo giáo viên
        $validated['user_id'] = $user_id;
        $validated['status'] = 'active';
        $teacher = Teacher::create($validated);

        // Gán môn dạy (sync để thay thế toàn bộ)
        if ($request->has('subject_ids')) {
            $teacher->subjects()->sync($request->subject_ids);
        }

        return redirect()->route('teacher')
                         ->with('success', 'Thêm giáo viên thành công!');
    }

    /**
     * Cập nhật thông tin giáo viên
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'email'     => 'nullable|email|unique:teachers,email,' . $teacher->id,
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'qualification' => 'nullable|in:bachelor,master,doctorate',
            'experience' => 'nullable|integer|min:0',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
        ]);

        // Chỉ update những field có dữ liệu, để trống thì giữ nguyên
        $updateData = [];
        foreach ($validated as $key => $value) {
            if ($key !== 'subject_ids' && !is_null($value) && $value !== '') {
                $updateData[$key] = $value;
            }
        }
        
        // Cập nhật thông tin cơ bản (chỉ những field có dữ liệu)
        if (!empty($updateData)) {
            $teacher->update($updateData);
        }

        // Đồng bộ môn dạy (nếu có gửi)
        if ($request->has('subject_ids') && is_array($request->subject_ids)) {
            $teacher->subjects()->sync($request->subject_ids);
        } else {
            // Nếu không gửi subject_ids, giữ nguyên các môn dạy cũ
            // (không làm gì)
        }

        return redirect()->route('teacher')
                         ->with('success', 'Cập nhật giáo viên thành công!');
    }

    /**
     * Xóa giáo viên
     */
    public function destroy(Teacher $teacher)
    {
        // Xóa quan hệ pivot trước (nếu cần)
        $teacher->subjects()->detach();

        // Xóa giáo viên
        $teacher->delete();

        return redirect()->route('teacher')
                         ->with('success', 'Xóa giáo viên thành công!');
    }

    // Nếu cần show chi tiết (tùy chọn)
    public function show(Teacher $teacher)
    {
        $teacher->load('subjects');

        return view('pages.laravel-examples.teacher-management', compact('teacher'));
    }
}