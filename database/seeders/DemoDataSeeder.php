<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Seed demo data cho testing
     */
    public function run(): void
    {
        // Tạo các môn học trước
        $toan = Subject::create([
            'name' => 'Toán',
            'code' => 'TOAN',
            'description' => 'Môn Toán',
        ]);

        $tiengViet = Subject::create([
            'name' => 'Tiếng Việt',
            'code' => 'TV',
            'description' => 'Môn Tiếng Việt',
        ]);

        $tiengAnh = Subject::create([
            'name' => 'Tiếng Anh',
            'code' => 'TA',
            'description' => 'Môn Tiếng Anh',
        ]);

        // Tạo các lớp học (gán vào môn học)
        $class10A = Classroom::create([
            'name' => '10A',
            'subject_id' => $toan->id,
            'max_students' => 40,
        ]);

        $class10B = Classroom::create([
            'name' => '10B',
            'subject_id' => $tiengViet->id,
            'max_students' => 40,
        ]);

        $class11A = Classroom::create([
            'name' => '11A',
            'subject_id' => $tiengAnh->id,
            'max_students' => 40,
        ]);

        // Tạo giáo viên + user tương ứng
        $user1 = User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'nguyenvana@school.local',
            'password' => Hash::make('password123'),
            'role' => 'giao_vien',
        ]);

        Teacher::create([
            'full_name' => 'Nguyễn Văn A',
            'phone' => '0912345678',
            'email' => 'nguyenvana@school.local',
            'user_id' => $user1->id,
        ])->subjects()->attach([$toan->id, $tiengViet->id]);

        $user2 = User::create([
            'name' => 'Trần Thị B',
            'email' => 'tranthib@school.local',
            'password' => Hash::make('password123'),
            'role' => 'giao_vien',
        ]);

        Teacher::create([
            'full_name' => 'Trần Thị B',
            'phone' => '0987654321',
            'email' => 'tranthib@school.local',
            'user_id' => $user2->id,
        ])->subjects()->attach([$tiengViet->id, $tiengAnh->id]);

        // Tạo học viên + user tương ứng
        $user3 = User::create([
            'name' => 'Phạm Văn C',
            'email' => 'pham.van.c@student.local',
            'password' => Hash::make('password123'),
            'role' => 'hoc_vien',
        ]);

        Student::create([
            'full_name' => 'Phạm Văn C',
            'parent_phone' => '0911111111',
            'class_id' => $class10A->id,
            'user_id' => $user3->id,
        ]);

        $user4 = User::create([
            'name' => 'Lê Thị D',
            'email' => 'le.thi.d@student.local',
            'password' => Hash::make('password123'),
            'role' => 'hoc_vien',
        ]);

        Student::create([
            'full_name' => 'Lê Thị D',
            'parent_phone' => '0922222222',
            'class_id' => $class10A->id,
            'user_id' => $user4->id,
        ]);

        $user5 = User::create([
            'name' => 'Hoàng Văn E',
            'email' => 'hoang.van.e@student.local',
            'password' => Hash::make('password123'),
            'role' => 'hoc_vien',
        ]);

        Student::create([
            'full_name' => 'Hoàng Văn E',
            'parent_phone' => '0933333333',
            'class_id' => $class10B->id,
            'user_id' => $user5->id,
        ]);
    }
}
