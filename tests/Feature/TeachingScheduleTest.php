<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Subject;
use Carbon\Carbon;

class TeachingScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->createTestData();
    }

    protected function createTestData()
    {
        // Create a subject
        $subject = Subject::factory()->create(['name' => 'Toán học']);

        // Create a classroom
        $classroom = Classroom::factory()->create([
            'subject_id' => $subject->id,
            'name' => 'Lớp 10A'
        ]);

        // Create a teacher
        $teacherUser = User::factory()->create(['role' => 'giao_vien']);
        $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);
        $teacher->classes()->attach($classroom->id);

        // Create students
        $students = Student::factory(3)->create();
        $classroom->students()->attach($students->pluck('id'));

        // Create a schedule
        $schedule = Schedule::create([
            'class_id' => $classroom->id,
            'schedule_date' => Carbon::now(),
            'start_time' => '08:00:00',
            'end_time' => '09:30:00',
        ]);

        $this->teacher = $teacher;
        $this->teacherUser = $teacherUser;
        $this->classroom = $classroom;
        $this->students = $students;
        $this->schedule = $schedule;
    }

    /**
     * Test saving attendance
     */
    public function test_can_save_attendance()
    {
        $data = [
            'attendances' => [
                [
                    'student_id' => $this->students[0]->id,
                    'status' => 'present',
                    'notes' => 'Có mặt đầy đủ'
                ],
                [
                    'student_id' => $this->students[1]->id,
                    'status' => 'absent',
                    'notes' => 'Vắng không phép'
                ],
            ]
        ];

        $response = $this->actingAs($this->teacherUser)
            ->postJson(
                route('teaching-schedule.attendance', $this->schedule->id),
                $data
            );

        $response->assertStatus(200);
        $response->assertJson(['success' => 'Điểm danh được lưu thành công!']);

        // Check database
        $this->assertDatabaseHas('attendances', [
            'schedule_id' => $this->schedule->id,
            'student_id' => $this->students[0]->id,
            'status' => 'present',
            'class_id' => $this->classroom->id,
        ]);

        $this->assertDatabaseHas('attendances', [
            'schedule_id' => $this->schedule->id,
            'student_id' => $this->students[1]->id,
            'status' => 'absent',
        ]);
    }

    /**
     * Test saving grades
     */
    public function test_can_save_grades()
    {
        $data = [
            'grades' => [
                [
                    'student_id' => $this->students[0]->id,
                    'score' => 8.5,
                    'notes' => 'Tốt'
                ],
                [
                    'student_id' => $this->students[1]->id,
                    'score' => 7.0,
                    'notes' => 'Trung bình'
                ],
            ]
        ];

        $response = $this->actingAs($this->teacherUser)
            ->postJson(
                route('teaching-schedule.grades', $this->schedule->id),
                $data
            );

        $response->assertStatus(200);
        $response->assertJson(['success' => 'Điểm được lưu thành công!']);

        // Check database
        $this->assertDatabaseHas('grades', [
            'schedule_id' => $this->schedule->id,
            'student_id' => $this->students[0]->id,
            'score' => 8.5,
            'class_id' => $this->classroom->id,
            'teacher_id' => $this->teacher->id,
        ]);

        $this->assertDatabaseHas('grades', [
            'schedule_id' => $this->schedule->id,
            'student_id' => $this->students[1]->id,
            'score' => 7.0,
        ]);
    }

    /**
     * Test unauthorized access
     */
    public function test_unauthorized_teacher_cannot_save_attendance()
    {
        $anotherTeacherUser = User::factory()->create(['role' => 'giao_vien']);
        $anotherTeacher = Teacher::factory()->create(['user_id' => $anotherTeacherUser->id]);

        $data = [
            'attendances' => [
                [
                    'student_id' => $this->students[0]->id,
                    'status' => 'present',
                    'notes' => ''
                ]
            ]
        ];

        $response = $this->actingAs($anotherTeacherUser)
            ->postJson(
                route('teaching-schedule.attendance', $this->schedule->id),
                $data
            );

        $response->assertStatus(403);
    }

    /**
     * Test attendance form validation
     */
    public function test_attendance_validation()
    {
        $data = [
            'attendances' => [
                [
                    'student_id' => $this->students[0]->id,
                    'status' => 'invalid_status',
                ]
            ]
        ];

        $response = $this->actingAs($this->teacherUser)
            ->postJson(
                route('teaching-schedule.attendance', $this->schedule->id),
                $data
            );

        $response->assertStatus(422);
    }

    /**
     * Test grades validation
     */
    public function test_grades_validation()
    {
        $data = [
            'grades' => [
                [
                    'student_id' => $this->students[0]->id,
                    'score' => 15, // Invalid score > 10
                ]
            ]
        ];

        $response = $this->actingAs($this->teacherUser)
            ->postJson(
                route('teaching-schedule.grades', $this->schedule->id),
                $data
            );

        $response->assertStatus(422);
    }
}
