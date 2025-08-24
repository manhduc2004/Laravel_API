<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\FaceDescriptor;
use App\Models\User;
use MongoDB\BSON\ObjectId;

class FaceDescriptorController extends Controller
{
    public function store(Request $request)
    {
        $isArrayPayload = is_array($request->input('descriptors'));

        $rules = [
            'userId'    => 'required|string',
            'algorithm' => 'required|string',
        ];
        if ($isArrayPayload) {
            $rules['descriptors']   = 'required|array|min:5';
            $rules['descriptors.*'] = 'required|string';
        } else {
            $rules['descriptor'] = 'required|string';
        }

        $validator = \Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $rawId = trim((string) $request->input('userId', ''));
        if (!preg_match('/^[a-f0-9]{24}$/i', $rawId)) {
            return response()->json(['message' => 'userId không hợp lệ'], 422);
        }
        $userId = new ObjectId($rawId);

        // debug tạm (có thể xóa sau)
        \Log::info('face-descriptors payload', [
            'userId_raw' => $request->userId,
            'userId_trim'=> $rawId,
            'len'        => strlen($rawId),
        ]);

        if (!User::where('_id', $userId)->exists()) {
            return response()->json(['message' => 'User không tồn tại'], 404);
        }

        FaceDescriptor::where('userId', $userId)->delete();

        $descriptorString = $isArrayPayload
            ? json_encode($request->descriptors, JSON_UNESCAPED_SLASHES)
            : $request->descriptor;

        $doc = FaceDescriptor::create([
            'userId'     => $userId,
            'descriptor' => $isArrayPayload
                ? json_encode($request->descriptors, JSON_UNESCAPED_SLASHES)
                : $request->descriptor,
            'algorithm'  => $request->algorithm,
            'version'    => now()->format('YmdHis'),
        ]);

        User::where('_id', $userId)->update(['faceRegistered' => true]);

        return response()->json([
            'message' => 'Đăng ký khuôn mặt thành công',
            'id'      => (string) $doc->_id,
        ], 201);
    }

}
