<?php

namespace App\Services;

use App\Models\Tuition;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RevenueCalculationService
{
    /**
     * Calculate total expected revenue from class structure
     * Expected Revenue = Sum of (tuition_fee × number_of_sessions × number_of_students) for each active class
     * Includes both primary students (class_id in students) and secondary students (pivot student_classroom)
     */
    public function calculateTotalExpectedRevenue(): float
    {
        $classes = Classroom::where('status', '!=', 'inactive')->get();
        
        $total = 0;
        foreach ($classes as $class) {
            // Get primary students (from students.class_id)
            $primaryStudentIds = DB::table('students')
                ->where('class_id', $class->id)
                ->pluck('id');
            
            // Get secondary students (from student_classroom pivot)
            $secondaryStudentIds = DB::table('student_classroom')
                ->where('class_id', $class->id)
                ->pluck('student_id');
            
            // Merge and count unique students
            $allStudentIds = collect($primaryStudentIds)
                ->merge($secondaryStudentIds)
                ->unique()
                ->count();
            
            // Calculate expected revenue for this class
            $classExpected = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0) * $allStudentIds;
            $total += $classExpected;
        }
        
        return (float)$total;
    }

    /**
     * Calculate total collected revenue (paid tuitions)
     */
    public function calculateCollectedRevenue(string $period = null): float
    {
        $query = Tuition::where('status', 'paid')->whereNull('deleted_at');

        if ($period === 'monthly') {
            $query->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
        } elseif ($period === 'yearly') {
            $query->whereYear('created_at', Carbon::now()->year);
        }

        return $query->sum('amount');
    }

    /**
     * Calculate total unpaid revenue
     * Includes: unpaid and overdue (based on actual database status values)
     */
    public function calculateUnpaidRevenue(string $period = null): float
    {
        $query = Tuition::whereIn('status', ['unpaid', 'overdue'])->whereNull('deleted_at');

        if ($period === 'monthly') {
            $query->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
        } elseif ($period === 'yearly') {
            $query->whereYear('created_at', Carbon::now()->year);
        }

        return $query->sum('amount');
    }

    /**
     * Get revenue breakdown by class
     * Includes both primary students (class_id in students) and secondary students (pivot student_classroom)
     */
    public function getRevenueByClass()
    {
        return DB::table('classes')
            ->select(
                'classes.id',
                'classes.name as classroom_name',
                'classes.tuition_fee',
                'classes.number_of_sessions',
                DB::raw('(
                    SELECT COUNT(DISTINCT student_id) FROM (
                        SELECT id as student_id FROM students WHERE class_id = classes.id
                        UNION
                        SELECT student_id FROM student_classroom WHERE class_id = classes.id
                    ) all_students
                ) as student_count'),
                DB::raw('(
                    SELECT COALESCE(SUM(CASE WHEN t.status = "paid" THEN t.amount ELSE 0 END), 0)
                    FROM tuitions t
                    WHERE t.class_id = classes.id
                    AND t.deleted_at IS NULL
                ) as collected_amount'),
                DB::raw('(
                    SELECT COALESCE(SUM(CASE WHEN t.status != "paid" THEN t.amount ELSE 0 END), 0)
                    FROM tuitions t
                    WHERE t.class_id = classes.id
                    AND t.deleted_at IS NULL
                ) as unpaid_amount'),
                DB::raw('(
                    SELECT COALESCE(SUM(t.amount), 0)
                    FROM tuitions t
                    WHERE t.class_id = classes.id
                    AND t.deleted_at IS NULL
                ) as total_amount')
            )
            ->where('classes.status', '!=', 'inactive')
            ->orderBy(DB::raw('(
                SELECT COALESCE(SUM(t.amount), 0)
                FROM tuitions t
                WHERE t.class_id = classes.id
                AND t.deleted_at IS NULL
            )'), 'desc')
            ->get();
    }

    /**
     * Get revenue breakdown by teacher
     * Counts revenue from students whose primary class is taught by this teacher
     */
    public function getRevenueByTeacher()
    {
        return DB::table('teachers')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->select(
                'teachers.id as teacher_id',
                'users.name as teacher_name',
                DB::raw('(
                    SELECT COUNT(DISTINCT id) FROM classes
                    WHERE teacher_id = teachers.id AND status != "inactive"
                ) as class_count'),
                DB::raw('(
                    SELECT COUNT(DISTINCT id) FROM students
                    WHERE class_id IN (
                        SELECT id FROM classes WHERE teacher_id = teachers.id AND status != "inactive"
                    )
                ) as student_count'),
                DB::raw('(
                    SELECT COALESCE(SUM(CASE WHEN t.status = "paid" THEN t.amount ELSE 0 END), 0)
                    FROM tuitions t
                    WHERE t.student_id IN (
                        SELECT id FROM students
                        WHERE class_id IN (
                            SELECT id FROM classes WHERE teacher_id = teachers.id AND status != "inactive"
                        )
                    )
                    AND t.deleted_at IS NULL
                ) as collected_amount'),
                DB::raw('(
                    SELECT COALESCE(SUM(CASE WHEN t.status != "paid" THEN t.amount ELSE 0 END), 0)
                    FROM tuitions t
                    WHERE t.student_id IN (
                        SELECT id FROM students
                        WHERE class_id IN (
                            SELECT id FROM classes WHERE teacher_id = teachers.id AND status != "inactive"
                        )
                    )
                    AND t.deleted_at IS NULL
                ) as unpaid_amount'),
                DB::raw('(
                    SELECT COALESCE(SUM(t.amount), 0)
                    FROM tuitions t
                    WHERE t.student_id IN (
                        SELECT id FROM students
                        WHERE class_id IN (
                            SELECT id FROM classes WHERE teacher_id = teachers.id AND status != "inactive"
                        )
                    )
                    AND t.deleted_at IS NULL
                ) as total_amount')
            )
            ->orderBy(DB::raw('(
                SELECT COALESCE(SUM(t.amount), 0)
                FROM tuitions t
                WHERE t.student_id IN (
                    SELECT id FROM students
                    WHERE class_id IN (
                        SELECT id FROM classes WHERE teacher_id = teachers.id AND status != "inactive"
                    )
                )
                AND t.deleted_at IS NULL
            )'), 'desc')
            ->get();
    }

    /**
     * Get tuition status breakdown
     */
    public function getTuitionStatusBreakdown()
    {
        return DB::table('tuitions')
            ->select(
                'status',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->whereNull('deleted_at')
            ->groupBy('status')
            ->get();
    }

    /**
     * Get monthly revenue data for chart
     */
    public function getMonthlyRevenueData(int $year = null)
    {
        $year = $year ?? Carbon::now()->year;

        $data = DB::table('tuitions')
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(CASE WHEN status = "paid" THEN amount ELSE 0 END) as collected'),
                DB::raw('SUM(CASE WHEN status != "paid" THEN amount ELSE 0 END) as unpaid')
            )
            ->whereYear('created_at', $year)
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Create array with all 12 months
        $collectedByMonth = array_fill(0, 12, 0);
        $unpaidByMonth = array_fill(0, 12, 0);

        foreach ($data as $item) {
            $monthIndex = (int)$item->month - 1;
            $collectedByMonth[$monthIndex] = (int)$item->collected;
            $unpaidByMonth[$monthIndex] = (int)$item->unpaid;
        }

        return [
            'collected' => $collectedByMonth,
            'unpaid' => $unpaidByMonth,
        ];
    }
}
