<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Lấy MongoDB\Client và tên DB mặc định
        $conn   = DB::connection('mongodb');
        $client = method_exists($conn, 'getClient') ? $conn->getClient() : $conn->getMongoClient(); // fallback nếu <5.2
        $dbName = config('database.connections.mongodb.database')
               ?: env('MONGODB_DATABASE', 'faceid');

        $db = $client->selectDatabase($dbName);

        // === USERS ===
        $users = $db->selectCollection('users');
        $users->createIndex(['email' => 1], ['unique' => true]);
        $users->createIndex(['code'  => 1], ['unique' => true]);

        // === FACE_DESCRIPTORS ===
        $fds = $db->selectCollection('face_descriptors');
        $fds->createIndex(['userId' => 1]);

        // === COURSES ===
        $courses = $db->selectCollection('courses');
        $courses->createIndex(['code' => 1], ['unique' => true]);

        // === CLASSES ===
        $classes = $db->selectCollection('classes');
        $classes->createIndex(['courseId' => 1, 'lecturerId' => 1]);

        // === SESSIONS ===
        $sessions = $db->selectCollection('sessions');
        $sessions->createIndex(['classId' => 1, 'status' => 1]);

        // === ATTENDANCE_LOGS ===
        $logs = $db->selectCollection('attendance_logs');
        $logs->createIndex(['sessionId' => 1, 'studentId' => 1]); // compound
        $logs->createIndex(['checkedAt' => -1]);                  // thời gian
    }

    public function down(): void
    {
        $conn   = DB::connection('mongodb');
        $client = method_exists($conn, 'getClient') ? $conn->getClient() : $conn->getMongoClient();
        $dbName = config('database.connections.mongodb.database')
               ?: env('MONGODB_DATABASE', 'faceid');
        $db = $client->selectDatabase($dbName);

        foreach (['users','face_descriptors','courses','classes','sessions','attendance_logs'] as $col) {
            // dropIndexes() sẽ giữ lại _id_ index
            $db->selectCollection($col)->dropIndexes();
        }
    }
};
