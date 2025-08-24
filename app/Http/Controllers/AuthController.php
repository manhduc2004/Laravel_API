<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\FaceDescriptor;
use MongoDB\BSON\ObjectId;
use Throwable;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $request->validate([
                'code' => 'required|string',
                'password' => 'required|string',
            ]);

            // Tìm user theo mã sinh viên / tài khoản
            $user = User::where('code', $request->code)->first();
            if (!$user) {
                return response()->json(['message' => 'User not found'], 401);
            }

            if (!Hash::check($request->password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            // Lấy khoá chính Mongo đúng chuẩn
            // (trong mongo-eloquent, _id được ánh xạ qua getKey() rất an toàn)
            $rawId = $user->getKey();              // có thể là ObjectId
            $userId = $rawId instanceof ObjectId
                ? $rawId
                : new ObjectId((string) $rawId);   // ép về ObjectId nếu cần

            // Kiểm tra đã có face descriptor chưa
            $hasDescriptor = FaceDescriptor::where('userId', $userId)->exists();

            // Token demo (prod: dùng Sanctum/JWT)
            $token = Str::random(60);

            return response()->json([
                'token' => $token,
                'user'  => [
                    'id'             => (string) $userId, // trả string cho app Android
                    'name'           => $user->name,
                    'role'           => $user->role,      // "student" | "lecturer" | "admin"
                    'faceRegistered' => $hasDescriptor,
                ],
            ], 200);

        } catch (Throwable $e) {
            Log::error('Login error', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Server error',
            ], 500);
        }
    }
}
