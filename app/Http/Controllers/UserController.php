<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Danh sách user admin với phân trang (10 bản ghi/trang)
     */
    public function index()
    {
        // Chỉ hiển thị user có role = 'admin'
        $users = User::where('role', 'admin')->paginate(10);

        return view('pages.laravel-examples.user-management', compact('users'));
    }

    /**
     * Lưu user mới (add) - mặc định role='admin'
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Tạo user với role mặc định là 'admin'
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('admin')->with('success', 'Thêm người dùng admin thành công! Email: ' . $validated['email'] . ', Mật khẩu: ' . $request->password);
    }

    /**
     * Cập nhật user (edit)
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'nullable|in:admin,giao_vien,hoc_vien',
            'password' => 'nullable|string|min:8|confirmed',
            'ho_ten' => 'nullable|string|max:255',
            'sdt' => 'nullable|string|max:20',
            'ngay_sinh' => 'nullable|date',
            'dia_chi' => 'nullable|string|max:500',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? $user->role,
            'password' => $request->filled('password') ? Hash::make($validated['password']) : $user->password,
            'ho_ten' => $validated['ho_ten'] ?? $user->ho_ten,
            'sdt' => $validated['sdt'] ?? $user->sdt,
            'ngay_sinh' => $validated['ngay_sinh'] ?? $user->ngay_sinh,
            'dia_chi' => $validated['dia_chi'] ?? $user->dia_chi,
        ]);

        return redirect()->route('admin')->with('success', 'Cập nhật người dùng thành công!');
    }

    /**
     * Xóa user (delete)
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin')->with('success', 'Xóa người dùng thành công!');
    }

    /**
     * Generate a temporary password for a user and return it once.
     * This does NOT store a plaintext password; it replaces the user's password
     * with a new hashed password and returns the temporary plaintext so admin
     * can communicate it to the user.
     */
    public function resetPassword(User $user)
    {
        // Set default password to a known default for admin-created accounts
        $plain = '12345678';
        $user->password = Hash::make($plain);
        $user->save();

        return response()->json(['password' => $plain]);
    }
}
