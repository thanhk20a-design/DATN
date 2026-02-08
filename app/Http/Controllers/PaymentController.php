<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tuition;
use App\Models\Student;
use App\Models\Classroom;

class PaymentController extends Controller
{
    public function index()
    {
        $activePage = 'payment'; // Khớp với tên active trong sidebar
        return view('payment.index', compact('activePage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
        ]);

        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        $classroom = Classroom::find($validated['class_id']);

        if (!$student || !$classroom) {
            return back()->with('error', 'Thông tin không hợp lệ.');
        }

        // Kiểm tra xem học sinh có tham gia lớp này không (dùng cả 2 cách: class_id hoặc pivot)
        $isInClass = $student->class_id == $classroom->id || 
                     $student->classrooms()->where('class_id', $classroom->id)->exists();

        if (!$isInClass) {
            return back()->with('error', 'Bạn không tham gia lớp học này.');
        }

        // Kiểm tra xem đã thanh toán chưa
        $existingPayment = Tuition::where('student_id', $student->id)
            ->where('class_id', $classroom->id)
            ->where('status', 'paid')
            ->first();

        if ($existingPayment) {
            return back()->with('info', 'Bạn đã thanh toán học phí cho lớp này rồi.');
        }

        // Tạo bản ghi thanh toán học phí (hình thức)
        Tuition::create([
            'student_id' => $student->id,
            'class_id' => $classroom->id,
            'amount' => $classroom->tuition_fee * ($classroom->number_of_sessions ?? 1),
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Thanh toán học phí thành công! Cảm ơn bạn.');
    }
}
