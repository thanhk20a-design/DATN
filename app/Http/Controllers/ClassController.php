<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Helpers\ScheduleConflictChecker;
use Carbon\Carbon;

class ClassController extends Controller
{
    public function index()
    {
        $activePage = 'class'; // Khớp với tên active trong sidebar
        $lopHocs = Classroom::with('subject', 'teachers', 'teacher')->paginate(10);
        $subjects = Subject::all();
        $students = Student::where('status', 'active')->get(); // Lấy tất cả học viên hoạt động
        $teachers = Teacher::where('status', 'active')->get(); // Lấy giáo viên hoạt động
        return view('pages.laravel-examples.class', compact('activePage', 'lopHocs', 'subjects', 'students', 'teachers'));
    }

    /**
     * API: Lấy danh sách học viên (JSON)
     * Trả về tất cả học sinh hoạt động
     */
    public function getStudents()
    {
        $students = Student::where('status', 'active')
            ->with('classrooms')  // Load the many-to-many relationship
            ->select('id', 'full_name', 'class_id')
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'full_name' => $student->full_name,
                    'class_id' => $student->class_id,  // Primary class
                    'classroom_ids' => $student->classrooms()->pluck('class_id')->toArray()  // Additional classes from pivot
                ];
            });
        return response()->json($students);
    }

    /**
     * API: Lấy danh sách giáo viên (JSON)
     */
    public function getTeachers()
    {
        $teachers = Teacher::where('status', 'active')
            ->select('id', 'full_name')
            ->get();
        return response()->json($teachers);
    }

    /**
     * API: Lấy học viên của 1 lớp học
     */
    public function getClassStudents(Classroom $classroom)
    {
        $primaryStudents = $classroom->students()->select('id', 'full_name')->get();
        $pivotStudents = $classroom->studentsPivot()->select('students.id', 'students.full_name')->get();
        $students = $primaryStudents->merge($pivotStudents)->unique('id');
        return response()->json($students);
    }

    /**
     * API: Lấy thông tin chi tiết lớp học
     */
    public function getClassDetail(Classroom $classroom)
    {
        return response()->json([
            'id' => $classroom->id,
            'name' => $classroom->name,
            'tuition_fee' => $classroom->tuition_fee,
            'number_of_sessions' => $classroom->number_of_sessions,
            'start_date' => $classroom->start_date,
            'end_date' => $classroom->end_date,
            'start_time' => $classroom->start_time,
            'end_time' => $classroom->end_time,
            'notes' => $classroom->notes,
            'status' => $classroom->status,
        ]);
    }

    /**
     * API: Lấy giáo viên của 1 lớp học
     */
    public function getClassTeachers(Classroom $classroom)
    {
        $teachers = $classroom->teachers()->select('teachers.id', 'teachers.full_name')->get();
        return response()->json($teachers);
    }

    /**
     * API: Kiểm tra xung đột giờ học cho học sinh
     * GET /api/class/check-student-conflict?student_id=1&class_id=2
     */
    public function checkStudentConflict(Request $request)
    {
        $studentId = $request->query('student_id');
        $classroomId = $request->query('class_id');

        if (!$studentId || !$classroomId) {
            return response()->json([
                'success' => false,
                'message' => 'student_id và class_id là bắt buộc'
            ], 400);
        }

        $conflicts = ScheduleConflictChecker::checkStudentConflict($studentId, $classroomId);

        if (empty($conflicts)) {
            return response()->json([
                'success' => true,
                'has_conflict' => false,
                'message' => 'Không có xung đột giờ học'
            ]);
        }

        return response()->json([
            'success' => true,
            'has_conflict' => true,
            'conflicts' => $conflicts,
            'message' => 'Học sinh này có xung đột giờ học'
        ]);
    }

    /**
     * API: Kiểm tra xung đột giờ + phòng học cho 2 lớp
     * GET /api/class/check-classroom-conflict?class_id1=1&class_id2=2
     */
    public function checkClassroomConflict(Request $request)
    {
        $classId1 = $request->query('class_id1');
        $classId2 = $request->query('class_id2');

        if (!$classId1 || !$classId2) {
            return response()->json([
                'success' => false,
                'message' => 'class_id1 và class_id2 là bắt buộc'
            ], 400);
        }

        $conflicts = ScheduleConflictChecker::checkClassroomConflict($classId1, $classId2);

        if (empty($conflicts)) {
            return response()->json([
                'success' => true,
                'has_conflict' => false,
                'message' => 'Không có xung đột giờ học'
            ]);
        }

        return response()->json([
            'success' => true,
            'has_conflict' => true,
            'conflicts' => $conflicts,
            'message' => 'Hai lớp này có xung đột giờ học cùng phòng'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_lop' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'ma_lop' => 'required|string|max:50',
            'si_so' => 'nullable|integer|min:0',
            'academic_year' => 'nullable|integer',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'ngay_bat_dau' => 'required|date',  // Bắt buộc khi tạo mới
            'ngay_ket_thuc' => 'nullable|date',
            'mo_ta' => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'exists:teachers,id',
            'hoc_phi' => 'nullable|numeric|min:0',
            'so_buoi_hoc' => 'required|integer|min:1',  // Bắt buộc khi tạo mới
        ], [
            'ten_lop.required' => 'Tên lớp là bắt buộc.',
            'ten_lop.string' => 'Tên lớp phải là ký tự.',
            'ten_lop.max' => 'Tên lớp không được vượt quá 255 ký tự.',
            'subject_id.required' => 'Môn học là bắt buộc.',
            'subject_id.exists' => 'Môn học không tồn tại.',
            'ma_lop.required' => 'Mã lớp là bắt buộc.',
            'ma_lop.string' => 'Mã lớp phải là ký tự.',
            'ma_lop.max' => 'Mã lớp không được vượt quá 50 ký tự.',
            'si_so.integer' => 'Sĩ số phải là số.',
            'si_so.min' => 'Sĩ số không được âm.',
            'start_time.date_format' => 'Giờ bắt đầu phải có định dạng HH:mm.',
            'end_time.date_format' => 'Giờ kết thúc phải có định dạng HH:mm.',
            'ngay_bat_dau.required' => 'Ngày bắt đầu là bắt buộc.',
            'ngay_bat_dau.date' => 'Ngày bắt đầu phải là một ngày hợp lệ.',
            'so_buoi_hoc.required' => 'Số buổi học là bắt buộc.',
            'so_buoi_hoc.integer' => 'Số buổi học phải là số nguyên.',
            'so_buoi_hoc.min' => 'Số buổi học phải >= 1.',
            'student_ids.array' => 'Học viên phải là một danh sách.',
            'student_ids.*.exists' => 'Một số học viên không tồn tại.',
            'teacher_ids.array' => 'Giáo viên phải là một danh sách.',
            'teacher_ids.*.exists' => 'Một số giáo viên không tồn tại.',
            'hoc_phi.numeric' => 'Học phí phải là số.',
            'hoc_phi.min' => 'Học phí không được âm.',
        ]);

        // Tính ngày kết thúc (1 tuần 1 buổi)
        $startDate = \Carbon\Carbon::parse($validated['ngay_bat_dau']);
        $endDate = $startDate->addWeeks($validated['so_buoi_hoc'] - 1);

        $classroom = Classroom::create([
            'name' => $validated['ten_lop'],
            'subject_id' => $validated['subject_id'],
            // primary teacher_id: use first selected teacher if provided
            'teacher_id' => !empty($validated['teacher_ids']) ? $validated['teacher_ids'][0] : null,
            'max_students' => $validated['si_so'] ?? 0,
            'current_students' => count($validated['student_ids'] ?? []),
            // Prefer explicit academic_year; fall back to year parsed from ngay_bat_dau if provided
            'academic_year' => $validated['academic_year'] ?? ($validated['ngay_bat_dau'] ? \Carbon\Carbon::parse($validated['ngay_bat_dau'])->year : null),
            'status' => 'active',
            'tuition_fee' => $validated['hoc_phi'] ?? null,
            'number_of_sessions' => $validated['so_buoi_hoc'] ?? null,
            'start_date' => $validated['ngay_bat_dau'] ?? null,
            'end_date' => $endDate,
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
        ]);

        // Lưu học viên vào lớp
        if (!empty($validated['student_ids'])) {
            $conflictErrors = [];
            
            foreach ($validated['student_ids'] as $student_id) {
                $student = Student::find($student_id);
                if ($student) {
                    // Kiểm tra xung đột giờ học
                    $conflicts = ScheduleConflictChecker::checkStudentConflict($student_id, $classroom->id);
                    if (!empty($conflicts)) {
                        foreach ($conflicts as $conflict) {
                            $conflictErrors[] = "{$student->full_name} có xung đột với lớp {$conflict['class_name']} ({$conflict['conflict_time']}) ngày {$conflict['conflict_date']}";
                        }
                    } else {
                        // Chỉ thêm học sinh nếu không có xung đột
                        // 1. Set class_id nếu chưa có (lớp chính)
                        if (!$student->class_id) {
                            $student->update(['class_id' => $classroom->id]);
                        }
                        // 2. Attach vào pivot table (cho các lớp phụ)
                        if (!$student->classrooms()->where('class_id', $classroom->id)->exists()) {
                            $student->classrooms()->attach($classroom->id);
                        }
                    }
                }
            }
            
            // Nếu có lỗi xung đột, xóa lớp vừa tạo và trả về lỗi chi tiết
            if (!empty($conflictErrors)) {
                $classroom->delete();
                return back()
                    ->withInput()
                    ->with('error', 'Không thể tạo lớp do xung đột giờ học. Các học sinh sau có xung đột: ' . implode(' | ', $conflictErrors));
            }
        }

        // Lưu giáo viên của lớp
        if (!empty($validated['teacher_ids'])) {
            $classroom->teachers()->attach($validated['teacher_ids']);
        }

        // Tự động tạo lịch học cho lớp
        if ($classroom->start_date && $classroom->number_of_sessions) {
            \Log::info('Creating schedules', [
                'class_id' => $classroom->id,
                'start_date' => $classroom->start_date,
                'sessions' => $classroom->number_of_sessions,
            ]);
            $this->createSchedules($classroom, Carbon::parse($classroom->start_date), $classroom->number_of_sessions);
        } else {
            \Log::warning('Skipped schedule creation', [
                'start_date' => $classroom->start_date,
                'sessions' => $classroom->number_of_sessions,
            ]);
        }

        return redirect()->route('class')->with('success', 'Lớp học đã được thêm thành công');
    }

    /**
     * Tạo lịch học cho lớp (được gọi khi tạo hoặc cập nhật lớp)
     * Kiểm tra không cho 2 lớp cùng phòng, cùng khung giờ
     */
    private function createSchedules(Classroom $classroom, Carbon $startDate, int $numSessions)
    {
        // Xóa lịch cũ nếu có
        Schedule::where('class_id', $classroom->id)->delete();

        // Sử dụng start_time và end_time từ lớp, nếu không có thì dùng mặc định
        $startTime = $classroom->start_time ?? '19:00:00';
        $endTime = $classroom->end_time ?? '20:30:00';

        // Tạo lịch: mỗi tuần 1 buổi
        for ($i = 1; $i <= $numSessions; $i++) {
            $sessionDate = (clone $startDate)->addWeeks($i - 1);

            // Kiểm tra xem không phải thứ 7 hoặc CN
            while ($sessionDate->isWeekend()) {
                $sessionDate->addDay();
            }

            // Tìm phòng học không bị xung đột
            $room = $this->findAvailableRoom($sessionDate, $startTime, $endTime);

            Schedule::create([
                'class_id' => $classroom->id,
                'schedule_date' => $sessionDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'room' => $room,
                'notes' => "Buổi {$i}/{$numSessions}",
            ]);
        }
    }

    /**
     * Tìm phòng học khả dụng (không bị xung đột giờ)
     * ⚠️ FIXED: Sử dụng direct comparison thay vì whereBetween cho TIME type
     * 
     * @param Carbon $date Ngày học
     * @param string $startTime Giờ bắt đầu (H:i:s format)
     * @param string $endTime Giờ kết thúc (H:i:s format)
     * @return string Tên phòng
     */
    private function findAvailableRoom(Carbon $date, $startTime, $endTime)
    {
        $availableRooms = ['Phòng 1', 'Phòng 2', 'Phòng 3', 'Phòng 4', 'Phòng 5', 'Phòng 6', 'Phòng 7'];
        $dateStr = $date->toDateString();

        foreach ($availableRooms as $room) {
            // ✅ FIXED: Kiểm tra overlap thực tế
            // Hai khoảng giờ KHÔNG overlap nếu:
            // - schedule kết thúc trước khoảng mới bắt đầu (end <= startTime)
            // - schedule bắt đầu sau khoảng mới kết thúc (start >= endTime)
            // Ngược lại = có overlap
            
            $conflict = Schedule::where('room', $room)
                ->whereDate('schedule_date', $dateStr)
                ->where(function ($query) use ($startTime, $endTime) {
                    // Điều kiện overlap: 
                    // Khoảng mới [startTime, endTime] trùng với schedule [start, end]
                    // Nếu: start < endTime AND end > startTime => Overlap
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                    });
                })
                ->first();

            if (!$conflict) {
                return $room;
            }
        }

        // Nếu hết phòng, trả về phòng ngẫu nhiên (sẽ báo lỗi ngoài)
        \Log::warning('All rooms are booked', [
            'date' => $dateStr,
            'time' => "$startTime - $endTime"
        ]);
        return 'Phòng ' . rand(1, 10);
    }

    public function update(Request $request, Classroom $lopHoc)
    {
        // Validation rules - nhưng các trường không được gửi sẽ không bắt buộc
        $validated = $request->validate([
            'ten_lop' => 'nullable|string|max:255',
            'subject_id' => 'nullable|exists:subjects,id',
            'ma_lop' => 'nullable|string|max:50',
            'si_so' => 'nullable|integer|min:0',
            'academic_year' => 'nullable|integer',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'ngay_bat_dau' => 'nullable|date',
            'ngay_ket_thuc' => 'nullable|date',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'exists:teachers,id',
            'hoc_phi' => 'nullable|numeric|min:0',
            'so_buoi_hoc' => 'nullable|integer|min:1',
        ], [
            'ten_lop.string' => 'Tên lớp phải là ký tự.',
            'ten_lop.max' => 'Tên lớp không được vượt quá 255 ký tự.',
            'subject_id.exists' => 'Môn học không tồn tại.',
            'ma_lop.string' => 'Mã lớp phải là ký tự.',
            'ma_lop.max' => 'Mã lớp không được vượt quá 50 ký tự.',
            'si_so.integer' => 'Sĩ số phải là số.',
            'si_so.min' => 'Sĩ số không được âm.',
            'start_time.date_format' => 'Giờ bắt đầu phải có định dạng HH:mm.',
            'end_time.date_format' => 'Giờ kết thúc phải có định dạng HH:mm.',
            'ngay_bat_dau.date' => 'Ngày bắt đầu phải là một ngày hợp lệ.',
            'ngay_ket_thuc.date' => 'Ngày kết thúc phải là một ngày hợp lệ.',
            'student_ids.array' => 'Học viên phải là một danh sách.',
            'student_ids.*.exists' => 'Một số học viên không tồn tại.',
            'teacher_ids.array' => 'Giáo viên phải là một danh sách.',
            'teacher_ids.*.exists' => 'Một số giáo viên không tồn tại.',
            'hoc_phi.numeric' => 'Học phí phải là số.',
            'hoc_phi.min' => 'Học phí không được âm.',
            'so_buoi_hoc.integer' => 'Số buổi học phải là số nguyên.',
            'so_buoi_hoc.min' => 'Số buổi học phải >= 1.',
        ]);

        // Tính ngày kết thúc nếu có số buổi học (1 tuần 1 buổi)
        $endDate = null;
        $startDate = null;
        
        // Chỉ tính nếu các trường có được gửi lên
        if ($request->has('ngay_bat_dau') && $validated['ngay_bat_dau']) {
            $startDate = \Carbon\Carbon::parse($validated['ngay_bat_dau']);
        } elseif ($request->has('so_buoi_hoc') && $validated['so_buoi_hoc']) {
            // Nếu chỉ thay đổi số buổi mà không thay đổi ngày bắt đầu, dùng ngày cũ
            $startDate = $lopHoc->start_date ? \Carbon\Carbon::parse($lopHoc->start_date) : null;
        }
        
        $sessions = $validated['so_buoi_hoc'] ?? null;
        
        if ($startDate && $sessions) {
            $endDate = $startDate->copy()->addWeeks($sessions - 1);
        }

        // Chỉ cập nhật các trường được gửi lên
        $updateData = [];
        
        if ($request->has('ten_lop') && !is_null($validated['ten_lop'])) {
            $updateData['name'] = $validated['ten_lop'];
        }
        
        if ($request->has('subject_id') && !is_null($validated['subject_id'])) {
            $updateData['subject_id'] = $validated['subject_id'];
        }
        
        if ($request->has('si_so') && !is_null($validated['si_so'])) {
            $updateData['max_students'] = $validated['si_so'];
        }
        
        if ($request->has('academic_year') && !is_null($validated['academic_year'])) {
            $updateData['academic_year'] = $validated['academic_year'];
        }
        
        if ($request->has('start_time') && !is_null($validated['start_time'])) {
            $updateData['start_time'] = $validated['start_time'];
        }
        
        if ($request->has('end_time') && !is_null($validated['end_time'])) {
            $updateData['end_time'] = $validated['end_time'];
        }
        
        if ($request->has('ngay_bat_dau') && $startDate) {
            $updateData['start_date'] = $startDate;
        }
        
        if ($request->has('ngay_ket_thuc') && $endDate) {
            $updateData['end_date'] = $endDate;
        }
        
        if ($request->has('so_buoi_hoc') && !is_null($validated['so_buoi_hoc'])) {
            $updateData['number_of_sessions'] = $validated['so_buoi_hoc'];
            if ($endDate) {
                $updateData['end_date'] = $endDate;
            }
        }
        
        if ($request->has('hoc_phi') && !is_null($validated['hoc_phi'])) {
            $updateData['tuition_fee'] = $validated['hoc_phi'];
        }

        // Xử lý học sinh: Chỉ thêm mới học sinh chưa được xếp vào lớp nào
        // Học sinh đã được xếp vào lớp sẽ nằm ở cột "đã đăng ký" và KHÔNG THỂ xoá
        // Luôn xử lý student_ids (có thể là array rỗng hoặc có giá trị)
        {
            $newStudentIds = $validated['student_ids'] ?? [];
            
            // Lấy danh sách học sinh hiện tại của lớp (những học sinh đã được xếp)
            $currentStudentIds = $lopHoc->students()->pluck('students.id')->toArray();
            
            // Những học sinh được chọn nhưng chưa có trong lớp = thêm mới hoặc di chuyển
            $studentIdsToAdd = array_diff($newStudentIds, $currentStudentIds);

            // Thêm học sinh mới (chưa được xếp hoặc di chuyển từ lớp khác)
            $conflictErrors = [];
            if (!empty($studentIdsToAdd)) {
                foreach ($studentIdsToAdd as $student_id) {
                    $student = Student::find($student_id);
                    if ($student) {
                        // Kiểm tra xung đột giờ học
                        $conflicts = ScheduleConflictChecker::checkStudentConflict($student_id, $lopHoc->id);
                        
                        if (!empty($conflicts)) {
                            // Có xung đột - ghi lại lỗi nhưng không dừng quá trình
                            $conflictList = '';
                            foreach ($conflicts as $conflict) {
                                $conflictList .= "Lớp {$conflict['class_name']} ({$conflict['conflict_time']}) ngày {$conflict['conflict_date']}; ";
                            }
                            $conflictErrors[] = "{$student->full_name} có xung đột với: {$conflictList}";
                        } else {
                            // Không có xung đột - thêm vào lớp
                            // 1. Set class_id nếu chưa có (lớp chính)
                            if (!$student->class_id) {
                                $student->update(['class_id' => $lopHoc->id]);
                            }
                            // 2. Attach vào pivot table (cho các lớp phụ)
                            if (!$student->classrooms()->where('class_id', $lopHoc->id)->exists()) {
                                $student->classrooms()->attach($lopHoc->id);
                            }
                        }
                    }
                }
            }

            // Cập nhật số lượng học sinh hiện tại (tính cả primary + additional classes)
            $primaryStudents = $lopHoc->students()->count(); // Học sinh có class_id = lớp này
            $additionalStudents = $lopHoc->studentsPivot()->count(); // Học sinh từ pivot table
            $updateData['current_students'] = $primaryStudents + $additionalStudents;
            
            // Nếu có lỗi xung đột, trả về thông báo warning (không dừng)
            if (!empty($conflictErrors)) {
                return back()
                    ->withInput()
                    ->with('warning', 'Các học sinh sau không thể thêm do xung đột giờ học: ' . implode(' | ', $conflictErrors));
            }
        }

        // Thực hiện cập nhật chỉ nếu có dữ liệu để cập nhật
        if (!empty($updateData)) {
            $lopHoc->update($updateData);
        }

        // Cập nhật giáo viên nếu có
        if ($request->has('teacher_ids') && !empty($validated['teacher_ids'])) {
            $lopHoc->teachers()->sync($validated['teacher_ids']);
            $lopHoc->update(['teacher_id' => $validated['teacher_ids'][0]]);
        }

        // Reload model to get updated start_date and number_of_sessions
        $lopHoc->refresh();

        // Cập nhật lịch học nếu lớp có ngày bắt đầu và số buổi
        // Luôn tạo lại schedules (bao gồm cho học sinh mới)
        if ($lopHoc->start_date && $lopHoc->number_of_sessions) {
            \Log::info('Updating schedules on class edit', [
                'class_id' => $lopHoc->id,
                'start_date' => $lopHoc->start_date,
                'sessions' => $lopHoc->number_of_sessions,
            ]);
            $this->createSchedules($lopHoc, Carbon::parse($lopHoc->start_date), $lopHoc->number_of_sessions);
        }

        // Hỗ trợ cả AJAX request (JSON response) và form submission (redirect)
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lớp học đã được cập nhật thành công!',
                'data' => $lopHoc,
            ], 200);
        }

        return redirect()->route('class')->with('success', 'Lớp học đã được cập nhật thành công!');
    }

    public function destroy(Classroom $lopHoc)
    {
        // Xóa quan hệ giáo viên
        $lopHoc->teachers()->detach();
        
        // Xóa học viên khỏi lớp
        Student::where('class_id', $lopHoc->id)->update(['class_id' => null]);
        
        $lopHoc->delete();
        return redirect()->route('class')->with('success', 'Lớp học đã được xóa thành công');
    }
}
