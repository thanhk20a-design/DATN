<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Teacher;

class ProfileController extends Controller
{
    public function index()
    {
        $activePage = 'profile';
        $user = Auth::user();

        if ($user->role === 'hoc_vien') {
            $student = Student::with(['classroom', 'classrooms'])->where('user_id', $user->id)->first();
            
            if (!$student) {
                return redirect()->route('dashboard')->withErrors('Không tìm thấy thông tin học viên');
            }
            
            // Lấy các lớp học của học sinh (cả class_id chính và pivot table)
            $classes = collect();
            
            // Thêm lớp chính
            if ($student->class_id) {
                $classes->push($student->classroom);
            }
            
            // Thêm các lớp từ pivot table
            $classes = $classes->merge($student->classrooms)->unique('id');
            
            \Log::info('ProfileController@index', [
                'user_id' => $user->id,
                'student_id' => $student->id,
                'classes_count' => $classes->count(),
                'classes' => $classes->pluck('id')->toArray(),
            ]);
            
            return view('profile.student', compact('activePage', 'user', 'student', 'classes'));
        } elseif ($user->role === 'giao_vien') {
            $teacher = Teacher::where('user_id', $user->id)
                ->with(['subjects', 'classes'])
                ->first();
            
            return view('profile.teacher', compact('activePage', 'user', 'teacher'));
        } elseif ($user->role === 'admin') {
            return view('profile.admin', compact('activePage', 'user'));
        }

        return redirect()->route('dashboard');
    }

    public function edit()
    {
        $activePage = 'profile';
        $user = Auth::user();

        if ($user->role === 'hoc_vien') {
            $student = Student::where('user_id', $user->id)->first();
            return view('profile.edit-student', compact('activePage', 'user', 'student'));
        } elseif ($user->role === 'giao_vien') {
            $teacher = Teacher::where('user_id', $user->id)->first();
            return view('profile.edit-teacher', compact('activePage', 'user', 'teacher'));
        } elseif ($user->role === 'admin') {
            return view('profile.edit-admin', compact('activePage', 'user'));
        }

        return redirect()->route('profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'hoc_vien') {
            $student = Student::where('user_id', $user->id)->first();
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'sdt' => 'nullable|string|max:20',
                'ngay_sinh' => 'nullable|date',
                'dia_chi' => 'nullable|string|max:500',
                'parent_name' => 'nullable|string|max:255',
                'parent_phone' => 'nullable|string|max:20',
            ]);

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'sdt' => $validated['sdt'] ?? $user->sdt,
                'ngay_sinh' => $validated['ngay_sinh'] ?? $user->ngay_sinh,
                'dia_chi' => $validated['dia_chi'] ?? $user->dia_chi,
            ]);

            if ($student) {
                $student->update([
                    'full_name' => $validated['name'],
                    'parent_name' => $validated['parent_name'] ?? $student->parent_name,
                    'parent_phone' => $validated['parent_phone'] ?? $student->parent_phone,
                    'date_of_birth' => $validated['ngay_sinh'] ?? $student->date_of_birth,
                    'address' => $validated['dia_chi'] ?? $student->address,
                ]);
            }

            return redirect()->route('profile')->with('success', 'Cập nhật hồ sơ thành công!');
        } elseif ($user->role === 'giao_vien') {
            $teacher = Teacher::where('user_id', $user->id)->first();
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'ngay_sinh' => 'nullable|date',
                'dia_chi' => 'nullable|string|max:500',
                'qualification' => 'nullable|string|max:500',
                'experience' => 'nullable|string|max:500',
            ]);

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'sdt' => $validated['phone'] ?? $user->sdt,
                'ngay_sinh' => $validated['ngay_sinh'] ?? $user->ngay_sinh,
                'dia_chi' => $validated['dia_chi'] ?? $user->dia_chi,
            ]);

            if ($teacher) {
                $teacher->update([
                    'full_name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? $teacher->phone,
                    'date_of_birth' => $validated['ngay_sinh'] ?? $teacher->date_of_birth,
                    'address' => $validated['dia_chi'] ?? $teacher->address,
                    'qualification' => $validated['qualification'] ?? $teacher->qualification,
                    'experience' => $validated['experience'] ?? $teacher->experience,
                ]);
            }

            return redirect()->route('profile')->with('success', 'Cập nhật hồ sơ thành công!');
        } elseif ($user->role === 'admin') {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'sdt' => 'nullable|string|max:20',
                'ngay_sinh' => 'nullable|date',
                'dia_chi' => 'nullable|string|max:500',
            ]);

            $user->update($validated);

            return redirect()->route('profile')->with('success', 'Cập nhật hồ sơ thành công!');
        }

        return redirect()->route('profile');
    }
}

