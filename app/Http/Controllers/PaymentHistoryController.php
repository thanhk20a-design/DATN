<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tuition;
use App\Models\Student;

class PaymentHistoryController extends Controller
{
    public function index()
    {
        $activePage = 'payment-history';
        $user = Auth::user();
        
        // Nếu là học sinh - hiển thị lịch sử đóng học phí của học sinh
        if ($user->role === 'hoc_vien') {
            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return view('payment-history.index', compact('activePage'));
            }
            
            // Lấy tất cả lịch sử thanh toán của học sinh (chỉ lấy bản ghi mới nhất của mỗi class)
            $allPayments = Tuition::with(['classroom', 'classroom.subject'])
                ->where('student_id', $student->id)
                ->orderBy('updated_at', 'desc')
                ->get();
            
            // Loại bỏ trùng lặp - chỉ giữ bản ghi mới nhất của mỗi class
            $uniquePayments = $allPayments->unique(function($item) {
                return $item->class_id;
            })->values();
            
            // Phân trang thủ công
            $perPage = 10;
            $page = request()->get('page', 1);
            $paymentHistory = new \Illuminate\Pagination\Paginator(
                $uniquePayments->forPage($page, $perPage),
                $perPage,
                $page,
                [
                    'path' => route('payment-history'),
                    'query' => request()->query(),
                ]
            );
            
            // Tính thống kê từ dữ liệu đã loại bỏ trùng lặp
            $paidPayments = $uniquePayments->filter(function($item) {
                return $item->status === 'paid';
            });
            $pendingPayments = $uniquePayments->filter(function($item) {
                return $item->status === 'pending';
            });
            
            $stats = [
                'total_paid' => $paidPayments->sum('amount'),
                'total_pending' => $pendingPayments->sum('amount'),
                'total_transactions' => $uniquePayments->count(),
                'completed_count' => $paidPayments->count()
            ];
            
            return view('payment-history.student', compact('activePage', 'paymentHistory', 'stats'));
        }
        
        // Nếu là admin - hiển thị tất cả lịch sử
        $paymentHistory = Tuition::with(['student', 'classroom', 'classroom.subject'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);
        
        return view('payment-history.admin', compact('activePage', 'paymentHistory'));
    }
}
