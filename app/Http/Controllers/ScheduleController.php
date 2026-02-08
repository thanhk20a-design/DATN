<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    public function index()
    {
        $activePage = 'schedule'; // Khớp với tên active trong sidebar

        $schedules = [];
        $user = Auth::user();
        
        if ($user) {
            // Trường hợp 1: Giáo viên
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();
                $schedules = Schedule::with('classroom')
                    ->whereIn('class_id', $classIds)
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->get();
            } 
            // Trường hợp 2: Học sinh - lấy lịch từ tất cả lớp mà họ đăng ký
            elseif ($user->role === 'hoc_vien') {
                $student = Student::where('user_id', $user->id)->first();
                if ($student) {
                    // Lấy ID tất cả lớp: lớp chính + lớp phụ
                    $classIds = [];
                    
                    // Lớp chính (primary class)
                    if ($student->class_id) {
                        $classIds[] = $student->class_id;
                    }
                    
                    // Các lớp phụ (additional classes via pivot)
                    $additionalClassIds = $student->classrooms()->pluck('classes.id')->toArray();
                    $classIds = array_merge($classIds, $additionalClassIds);
                    
                    // Loại bỏ trùng lặp
                    $classIds = array_unique($classIds);
                    
                    if (!empty($classIds)) {
                        $schedules = Schedule::with('classroom')
                            ->whereIn('class_id', $classIds)
                            ->orderBy('schedule_date')
                            ->orderBy('start_time')
                            ->get();
                    }
                }
            } 
            // Trường hợp 3: Admin - hiển thị tất cả lịch
            else {
                $schedules = Schedule::with('classroom')
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->get();
            }
        } else {
            // Chưa đăng nhập - hiển thị tất cả lịch
            $schedules = Schedule::with('classroom')
                ->orderBy('schedule_date')
                ->orderBy('start_time')
                ->get();
        }

        return view('schedule.index', compact('activePage', 'schedules'));
    }

    public function create()
    {
        // Load classrooms with their assigned teachers
        $classrooms = Classroom::with('teachers')->get();

        // Build a mapping: class_id => [ { teacher_id, teacher_name, schedules: [...] }, ... ]
        $classTeacherSchedules = [];

        foreach ($classrooms as $classroom) {
            $teachersArr = [];
            foreach ($classroom->teachers as $teacher) {
                // Get all class ids that this teacher teaches
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();

                // Get schedules for those classes
                $schedules = Schedule::with('classroom')
                    ->whereIn('class_id', $classIds)
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->get()
                    ->map(function ($sch) {
                        return [
                            'id' => $sch->id,
                            'class_id' => $sch->class_id,
                            'class_name' => $sch->classroom ? $sch->classroom->name : null,
                            'schedule_date' => $sch->schedule_date ? $sch->schedule_date->toDateString() : null,
                            'start_time' => $sch->start_time,
                            'end_time' => $sch->end_time,
                            'room' => $sch->room,
                            'notes' => $sch->notes,
                        ];
                    });

                $teachersArr[] = [
                    'teacher_id' => $teacher->id,
                    // Teacher model stores full name in `full_name`
                    'teacher_name' => $teacher->full_name ?? ('GV ' . $teacher->id),
                    'schedules' => $schedules,
                ];
            }

            if (!empty($teachersArr)) {
                $classTeacherSchedules[$classroom->id] = $teachersArr;
            }
        }

        return view('schedule.create', compact('classrooms', 'classTeacherSchedules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'schedule_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'room' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'tuition_fee' => 'nullable|numeric|min:0',
            'num_sessions' => 'nullable|integer|min:1',
        ]);

        // Create schedule: only persist fields that exist on schedules table
        $scheduleData = [
            'class_id' => $validated['class_id'],
            'schedule_date' => $validated['schedule_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'room' => $validated['room'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];

        Schedule::create($scheduleData);

        // Lưu số buổi học và học phí vào bảng classes (nếu cung cấp)
        $update = [];
        if (!empty($validated['num_sessions'])) {
            $update['number_of_sessions'] = $validated['num_sessions'];
        }
        if (isset($validated['tuition_fee'])) {
            $update['tuition_fee'] = $validated['tuition_fee'];
        }

        if (!empty($update)) {
            Classroom::where('id', $validated['class_id'])->update($update);
        }

        return redirect()->route('schedule')->with('success', 'Lịch học đã được tạo thành công!');
    }

    public function edit(Schedule $schedule)
    {
        $classrooms = Classroom::all();
        return view('schedule.edit', compact('schedule', 'classrooms'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'room' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'tuition_fee' => 'nullable|numeric|min:0',
            'num_sessions' => 'nullable|integer|min:1',
        ]);

        // Don't allow editing schedule_date, tuition_fee, and num_sessions
        $schedule->update([
            'class_id' => $validated['class_id'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'room' => $validated['room'],
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('schedule')->with('success', 'Lịch học đã được cập nhật thành công!');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedule')->with('success', 'Lịch học đã được xóa thành công!');
    }

    /**
     * Return schedule events as JSON for calendar
     */
    public function events(Request $request)
    {
        $user = Auth::user();
        $schedules = collect();

        if ($user) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();
                $schedules = Schedule::with('classroom')->whereIn('class_id', $classIds)->get();
            } else {
                $schedules = Schedule::with('classroom')->get();
            }
        } else {
            $schedules = Schedule::with('classroom')->get();
        }

        $events = $schedules->map(function ($sch) {
            // Parse time with correct timezone
            $start = \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i:s',
                $sch->schedule_date->toDateString() . ' ' . $sch->start_time,
                'Asia/Ho_Chi_Minh'
            )->setTimezone('UTC')->toIso8601String();
            
            $end = \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i:s',
                $sch->schedule_date->toDateString() . ' ' . $sch->end_time,
                'Asia/Ho_Chi_Minh'
            )->setTimezone('UTC')->toIso8601String();
            
            return [
                'id' => $sch->id,
                'title' => $sch->classroom ? $sch->classroom->name : 'Lịch',
                'start' => $start,
                'end' => $end,
                'extendedProps' => [
                    'room' => $sch->room,
                    'notes' => $sch->notes,
                ],
            ];
        })->values();

        return response()->json($events);
    }

    /**
     * Teaching Schedule - Show schedules for teachers
     */
    public function teachingSchedule()
    {
        $activePage = 'teaching-schedule';

        $user = Auth::user();
        $teacher = null;
        $schedules = collect();
        $today = \Carbon\Carbon::today();

        if ($user) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                // Giáo viên: hiển thị lịch dạy của bất kỳ ngày nào
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();
                $schedules = Schedule::with('classroom')
                    ->whereIn('class_id', $classIds)
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->get();
            } else {
                // Admin: chỉ hiển thị lịch dạy của HÔM NAY
                $schedules = Schedule::with('classroom')
                    ->whereDate('schedule_date', $today)
                    ->orderBy('start_time')
                    ->get();
            }
        } else {
            // Default: show today's schedules
            $schedules = Schedule::with('classroom')
                ->whereDate('schedule_date', $today)
                ->orderBy('start_time')
                ->get();
        }

        // Log debug info for troubleshooting
        try {
            $classCount = 0;
            if ($teacher) {
                $classCount = $teacher->classes()->count();
            }
            Log::info('teachingSchedule view', [
                'user_id' => optional(Auth::user())->id,
                'teacher_id' => optional($teacher)->id,
                'class_count' => $classCount,
                'schedules_count' => $schedules->count(),
                'is_admin' => optional(Auth::user())->role === 'admin',
            ]);
        } catch (\Exception $e) {
            // ignore logging errors
        }

        return view('teaching-schedule.index', compact('activePage', 'schedules', 'teacher', 'today'));
    }

    /**
     * Return teaching schedule events as JSON for calendar
     */
    public function teachingScheduleEvents(Request $request)
    {
        $user = Auth::user();
        $schedules = collect();

        if ($user) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();
                $schedules = Schedule::with('classroom')->whereIn('class_id', $classIds)->get();
            } else {
                $schedules = Schedule::with('classroom')->get();
            }
        } else {
            $schedules = Schedule::with('classroom')->get();
        }

        $events = $schedules->map(function ($sch) {
            // Parse time with correct timezone
            $start = \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i:s',
                $sch->schedule_date->toDateString() . ' ' . $sch->start_time,
                'Asia/Ho_Chi_Minh'
            )->setTimezone('UTC')->toIso8601String();
            
            $end = \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i:s',
                $sch->schedule_date->toDateString() . ' ' . $sch->end_time,
                'Asia/Ho_Chi_Minh'
            )->setTimezone('UTC')->toIso8601String();
            
            return [
                'id' => $sch->id,
                'title' => $sch->classroom ? $sch->classroom->name : 'Lịch dạy',
                'start' => $start,
                'end' => $end,
                'extendedProps' => [
                    'room' => $sch->room,
                    'notes' => $sch->notes,
                ],
            ];
        })->values();

        try {
            Log::info('teachingScheduleEvents', [
                'user_id' => optional(Auth::user())->id,
                'teacher_id' => optional($teacher)->id,
                'class_ids' => isset($classIds) ? $classIds : null,
                'events_count' => $events->count(),
            ]);
        } catch (\Exception $e) {}

        return response()->json($events);
    }

    /**
     * Show schedule for students - only their class(es)
     */
    public function mySchedule()
    {
        $activePage = 'schedule';
        $user = Auth::user();
        $schedules = collect();

        if ($user && $user->role === 'hoc_vien') {
            $student = Student::with('classroom', 'classrooms')->where('user_id', $user->id)->first();
            if ($student) {
                // Lấy ID tất cả lớp: lớp chính + lớp phụ
                $classIds = [];
                
                // Lớp chính (primary class)
                if ($student->class_id) {
                    $classIds[] = $student->class_id;
                }
                
                // Các lớp phụ (additional classes via pivot)
                $additionalClassIds = $student->classrooms->pluck('id')->toArray();
                $classIds = array_merge($classIds, $additionalClassIds);
                
                // Loại bỏ trùng lặp
                $classIds = array_unique($classIds);
                
                if (!empty($classIds)) {
                    $schedules = Schedule::with('classroom')
                        ->whereIn('class_id', $classIds)
                        ->orderBy('schedule_date')
                        ->orderBy('start_time')
                        ->get();
                }
            }
        }

        return view('schedule.my-schedule', compact('activePage', 'schedules'));
    }

    /**
     * Display calendar view of schedules
     */
    public function calendarView()
    {
        $activePage = 'schedule';
        $schedules = [];
        $user = Auth::user();
        
        if ($user) {
            // Trường hợp 1: Giáo viên
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();
                $schedules = Schedule::with(['classroom', 'classroom.subject', 'classroom.teachers'])
                    ->whereIn('class_id', $classIds)
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->get();
            } 
            // Trường hợp 2: Học sinh - lấy lịch từ tất cả lớp mà họ đăng ký
            elseif ($user->role === 'hoc_vien') {
                $student = Student::with('classroom', 'classrooms')->where('user_id', $user->id)->first();
                if ($student) {
                    // Lấy ID tất cả lớp: lớp chính + lớp phụ
                    $classIds = [];
                    
                    // Lớp chính (primary class)
                    if ($student->class_id) {
                        $classIds[] = $student->class_id;
                    }
                    
                    // Các lớp phụ (additional classes via pivot)
                    $additionalClassIds = $student->classrooms->pluck('id')->toArray();
                    $classIds = array_merge($classIds, $additionalClassIds);
                    
                    // Loại bỏ trùng lặp
                    $classIds = array_unique($classIds);
                    
                    if (!empty($classIds)) {
                        $schedules = Schedule::with(['classroom', 'classroom.subject', 'classroom.teachers'])
                            ->whereIn('class_id', $classIds)
                            ->orderBy('schedule_date')
                            ->orderBy('start_time')
                            ->get();
                    }
                }
            } 
            // Trường hợp 3: Admin - hiển thị tất cả lịch
            else {
                $schedules = Schedule::with(['classroom', 'classroom.subject', 'classroom.teachers'])
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->get();
            }
        } else {
            // Chưa đăng nhập - hiển thị tất cả lịch
            $schedules = Schedule::with(['classroom', 'classroom.subject', 'classroom.teachers'])
                ->orderBy('schedule_date')
                ->orderBy('start_time')
                ->get();
        }

        return view('schedule.calendar-view', compact('activePage', 'schedules'));
    }
}