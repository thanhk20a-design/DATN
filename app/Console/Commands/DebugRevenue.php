<?php

namespace App\Console\Commands;

use App\Models\Classroom;
use App\Models\Tuition;
use App\Services\RevenueCalculationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DebugRevenue extends Command
{
    protected $signature = 'debug:revenue';
    protected $description = 'Debug revenue calculation';

    public function handle()
    {
        $service = app(RevenueCalculationService::class);

        $this->info('=== Kiểm tra Doanh Thu ===');
        $this->info('Tổng doanh thu kỳ vọng: ' . number_format($service->calculateTotalExpectedRevenue(), 0, ',', '.') . ' VNĐ');
        $this->info('Học phí đã thu: ' . number_format($service->calculateCollectedRevenue(), 0, ',', '.') . ' VNĐ');
        $this->info('Học phí chưa thu: ' . number_format($service->calculateUnpaidRevenue(), 0, ',', '.') . ' VNĐ');

        $this->info('\n=== Kiểm tra từng Lớp Học ===');
        
        $classes = Classroom::where('status', '!=', 'inactive')
            ->select('id', 'name', 'tuition_fee', 'number_of_sessions')
            ->get();

        foreach ($classes as $class) {
            $studentCount = DB::table('student_classroom')
                ->where('class_id', $class->id)
                ->distinct('student_id')
                ->count('student_id');
            
            $tuitionCount = Tuition::where('class_id', $class->id)->count();
            $paidCount = Tuition::where('class_id', $class->id)->where('status', 'paid')->count();
            $totalTuitionAmount = Tuition::where('class_id', $class->id)->sum('amount');
            $paidAmount = Tuition::where('class_id', $class->id)->where('status', 'paid')->sum('amount');
            $unpaidAmount = Tuition::where('class_id', $class->id)->whereIn('status', ['unpaid', 'overdue', 'pending'])->sum('amount');
            
            $expectedPerClass = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0) * $studentCount;
            
            $this->info("\nLớp: {$class->name}");
            $this->info("  Học phí/session: " . number_format($class->tuition_fee, 0, ',', '.') . ' VNĐ');
            $this->info("  Số buổi: {$class->number_of_sessions}");
            $this->info("  Học sinh (từ student_classroom): {$studentCount}");
            $this->info("  Doanh thu kỳ vọng: " . number_format($expectedPerClass, 0, ',', '.') . ' VNĐ');
            $this->info("  Tuitions tổng: {$tuitionCount} | Đã thu: {$paidCount}");
            $this->info("  Tổng tiền tuitions: " . number_format($totalTuitionAmount, 0, ',', '.') . ' VNĐ');
            $this->info("  Tiền đã thu: " . number_format($paidAmount, 0, ',', '.') . ' VNĐ');
            $this->info("  Tiền chưa thu: " . number_format($unpaidAmount, 0, ',', '.') . ' VNĐ');
            
            if ($expectedPerClass != $totalTuitionAmount) {
                $this->warn("  >>> CẢNH BÁO: Kỳ vọng=" . number_format($expectedPerClass, 0, ',', '.') . " nhưng tuitions=" . number_format($totalTuitionAmount, 0, ',', '.'));
                $this->warn("  >>> Thiếu: " . number_format($expectedPerClass - $totalTuitionAmount, 0, ',', '.') . " VNĐ");
            }
        }
    }
}
