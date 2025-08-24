<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\FaceDescriptor;
use App\Models\Course;
use App\Models\ClassModel;
use App\Models\Session;
use App\Models\AttendanceLog;
use Illuminate\Support\Facades\Hash;
use MongoDB\BSON\UTCDateTime;

class FaceIdSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo người dùng (1 admin, 1 giảng viên, 2 sinh viên)
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@tlu.edu.vn',
            'password' => Hash::make('admin123'),
            'code' => 'ADMIN',
            'role' => 'admin',
        ]);

        $lecturer = User::create([
            'name' => 'Thầy A',
            'email' => 'lecturer@tlu.edu.vn',
            'password' => Hash::make('lect123'),
            'code' => 'GV001',
            'role' => 'lecturer',
        ]);

        $student1 = User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'sv001@tlu.edu.vn',
            'password' => Hash::make('sv001'),
            'code' => '2251172281',
            'role' => 'student',
        ]);

        $student2 = User::create([
            'name' => 'Trần Thị B',
            'email' => 'sv002@tlu.edu.vn',
            'password' => Hash::make('sv002'),
            'code' => '2251172282',
            'role' => 'student',
        ]);

        // Tạo descriptor mẫu (ghi base64 tuỳ ý)
        FaceDescriptor::create([
            'userId' => $student1->_id,
            'descriptor' => base64_encode(random_bytes(512)),
            'algorithm' => 'ssdMobilenetv1',
        ]);

        // Tạo môn học và lớp học phần
        $course = Course::create([
            'code' => 'CS101',
            'name' => 'Nhập môn Khoa học Máy tính',
            'description' => 'Môn đại cương',
            'credits' => 3,
        ]);

        $class = ClassModel::create([
            'courseId' => $course->_id,
            'lecturerId' => $lecturer->_id,
            'name' => 'CS101-01',
            'semester' => '1',
            'year' => 2025,
        ]);

        // Tạo một buổi học
        $session = Session::create([
            'classId' => $class->_id,
            'startTime' => new UTCDateTime(strtotime('2025-09-01 07:00:00') * 1000),
            'endTime' => new UTCDateTime(strtotime('2025-09-01 09:00:00') * 1000),
            'status' => 'open',
        ]);

        // Tạo log điểm danh mẫu
        AttendanceLog::create([
            'sessionId' => $session->_id,
            'studentId' => $student1->_id,
            'checkedAt' => new UTCDateTime(strtotime('2025-09-01 07:15:00') * 1000),
            'status' => 'present',
            'matchScore' => 0.98,
        ]);
    }
}
