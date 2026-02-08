<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Tuition;
use App\Models\Student;
use App\Services\RevenueCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RevenueReportController extends Controller
{
    protected $revenueService;

    public function __construct(RevenueCalculationService $revenueService)
    {
        $this->revenueService = $revenueService;
    }

    public function index(Request $request)
    {
        // Apply filters
        $query = Tuition::with('student.user', 'classroom.teacher.user');
        
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $classId = $request->input('class_id');
        $teacherId = $request->input('teacher_id');

        // Date filter
        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate, $toDate]);
        }

        // Class filter
        if ($classId) {
            $query->where('class_id', $classId);
        }

        // Teacher filter
        if ($teacherId) {
            $query->whereHas('classroom', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            });
        }

        // Get tuitions with pagination
        $schedules = $query->orderBy('created_at', 'desc')->paginate(15);

        // Calculate total expected revenue using service
        $totalExpectedRevenue = $this->revenueService->calculateTotalExpectedRevenue();

        // Collected revenue (paid tuitions)
        $collectedRevenue = $this->revenueService->calculateCollectedRevenue();

        // Unpaid revenue (unpaid tuitions)
        $unpaidRevenue = $this->revenueService->calculateUnpaidRevenue();

        // Monthly statistics
        $monthlyExpectedRevenue = $this->revenueService->calculateTotalExpectedRevenue(); // Same as total for expected
        $monthlyCollectedRevenue = $this->revenueService->calculateCollectedRevenue('monthly');

        // Yearly statistics
        $yearlyExpectedRevenue = $this->revenueService->calculateTotalExpectedRevenue(); // Same as total for expected
        $yearlyCollectedRevenue = $this->revenueService->calculateCollectedRevenue('yearly');

        // Total sessions across all active classes
        $totalSessions = DB::table('classes')
            ->where('status', '!=', 'inactive')
            ->sum('number_of_sessions');

        // Total students
        $totalStudents = DB::table('student_classroom')->distinct('student_id')->count('student_id');

        // Get revenue by class
        $revenueByClass = $this->revenueService->getRevenueByClass();

        // Get revenue by teacher
        $revenueByTeacher = $this->revenueService->getRevenueByTeacher();

        // Tuition status breakdown
        $tuitionStatusBreakdown = $this->revenueService->getTuitionStatusBreakdown();

        // Get list of all classes and teachers for filter
        $classes = Classroom::where('status', '!=', 'inactive')->get();
        $teachers = Teacher::with('user')->get();

        return view('revenue-report.index', compact(
            'schedules',
            'totalExpectedRevenue',
            'collectedRevenue',
            'unpaidRevenue',
            'monthlyExpectedRevenue',
            'monthlyCollectedRevenue',
            'yearlyExpectedRevenue',
            'yearlyCollectedRevenue',
            'totalSessions',
            'totalStudents',
            'revenueByClass',
            'revenueByTeacher',
            'tuitionStatusBreakdown',
            'classes',
            'teachers',
            'fromDate',
            'toDate',
            'classId',
            'teacherId'
        ));
    }

    /**
     * API endpoint để lấy dữ liệu biểu đồ doanh thu theo tháng
     */
    public function getChartData(Request $request)
    {
        try {
            \Log::info('getChartData called');
            $data = $this->revenueService->getMonthlyRevenueData();
            \Log::info('Chart data:', $data);
            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Error in getChartData: ' . $e->getMessage());
            return response()->json([
                'error' => $e->getMessage(),
                'collected' => array_fill(0, 12, 0),
                'unpaid' => array_fill(0, 12, 0)
            ], 500);
        }
    }

    /**
     * API endpoint để lấy dữ liệu biểu đồ doanh thu theo tháng (legacy support)
     */
    public function getMonthlyChartData(Request $request)
    {
        $data = $this->revenueService->getMonthlyRevenueData();

        return response()->json($data);
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        return response()->json(['message' => 'Export Excel coming soon']);
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        return response()->json(['message' => 'Export PDF coming soon']);
    }
}


