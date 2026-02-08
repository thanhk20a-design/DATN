<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tuition;
use App\Models\Student;

class TuitionFeeController extends Controller
{
    public function index()
    {
        $activePage = 'tuition-fee';
        $user = Auth::user();

        // Nếu là học viên - hiển thị view tracking học phí
        if ($user && $user->role === 'hoc_vien') {
            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return view('tuition-fee.student-tracking', compact('activePage'));
            }

            // Lấy tất cả các lớp học mà học sinh được ghi danh
            // Kết hợp từ cả class_id chính và pivot table student_classroom
            $classIds = [];
            
            // Từ class_id chính (nếu có)
            if ($student->class_id) {
                $classIds[] = $student->class_id;
            }
            
            // Từ pivot table student_classroom
            $pivotClassIds = $student->classrooms()->pluck('class_id')->toArray();
            $classIds = array_unique(array_merge($classIds, $pivotClassIds));
            
            if (empty($classIds)) {
                return view('tuition-fee.student-tracking', compact('activePage'), [
                    'tuitions' => collect([]),
                    'totalAmount' => 0,
                    'totalPaid' => 0,
                    'totalUnpaid' => 0,
                    'paidCount' => 0,
                    'unpaidCount' => 0,
                    'totalClasses' => 0
                ]);
            }

            // Lấy các bản ghi Tuition hiện tại
            $existingTuitions = Tuition::with(['classroom', 'classroom.subject'])
                ->where('student_id', $student->id)
                ->whereIn('class_id', $classIds)
                ->get()
                ->keyBy('class_id');

            // Lấy thông tin các lớp học
            $classrooms = \App\Models\Classroom::whereIn('id', $classIds)
                ->with('subject')
                ->get()
                ->keyBy('id');

            // Tạo danh sách tuitions hoàn chỉnh từ classrooms
            // Nếu Tuition tồn tại thì dùng nó, nếu không thì tạo từ classroom data
            $tuitions = collect();
            foreach ($classIds as $classId) {
                if (isset($existingTuitions[$classId])) {
                    // Sử dụng Tuition record hiện tại
                    $tuitions->push($existingTuitions[$classId]);
                } else if (isset($classrooms[$classId])) {
                    // Tạo object tuition từ classroom data nếu chưa có record
                    $classroom = $classrooms[$classId];
                    if ($classroom->tuition_fee && $classroom->number_of_sessions) {
                        $tuitionObj = new \stdClass();
                        $tuitionObj->student_id = $student->id;
                        $tuitionObj->class_id = $classroom->id;
                        $tuitionObj->amount = $classroom->tuition_fee * $classroom->number_of_sessions;
                        $tuitionObj->status = 'unpaid'; // Mặc định là chưa thanh toán
                        $tuitionObj->payment_method = null;
                        $tuitionObj->paid_at = null;
                        $tuitionObj->notes = null;
                        $tuitionObj->classroom = $classroom;
                        $tuitions->push($tuitionObj);
                    }
                }
            }

            // Tính thống kê
            $totalAmount = $tuitions->sum(function($t) { return $t->amount ?? 0; });
            $totalPaid = $tuitions->where('status', 'paid')->sum(function($t) { return $t->amount ?? 0; });
            $totalUnpaid = $tuitions->where('status', 'unpaid')->sum(function($t) { return $t->amount ?? 0; });
            $paidCount = $tuitions->where('status', 'paid')->count();
            $unpaidCount = $tuitions->where('status', 'unpaid')->count();
            $totalClasses = $tuitions->count();

            return view('tuition-fee.student-tracking', compact(
                'activePage',
                'tuitions',
                'totalAmount',
                'totalPaid',
                'totalUnpaid',
                'paidCount',
                'unpaidCount',
                'totalClasses'
            ));
        }

        // Nếu là admin - hiển thị tất cả tuitions
        $tuitions = Tuition::with(['student', 'classroom', 'classroom.subject'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('tuition-fee.index', compact('activePage', 'tuitions'));
    }
}

