<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthController extends BaseApiController
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|unique:users,phone',
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:6',
            'country'  => 'nullable|string|max:100',
            'city'     => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'country'  => $request->country,
            'city'     => $request->city,
            'status'   => 'active',
        ]);

        $token = $user->createToken('mobile')->accessToken;

        return $this->success([
            'user'  => $this->userResource($user),
            'token' => $token,
        ], 'تم التسجيل بنجاح', 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->error('رقم الهاتف أو كلمة المرور غير صحيحة', 401);
        }

        if ($user->isBanned()) {
            return $this->error('تم حظر حسابك. تواصل مع الدعم.', 403);
        }

        // Update FCM token if provided
        if ($request->fcm_token) {
            $user->update(['fcm_token' => $request->fcm_token]);
        }

        $token = $user->createToken('mobile')->accessToken;

        return $this->success([
            'user'  => $this->userResource($user),
            'token' => $token,
        ], 'تم تسجيل الدخول بنجاح');
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return $this->success(null, 'تم تسجيل الخروج');
    }

    public function me(Request $request)
    {
        return $this->success($this->userResource($request->user()));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name'    => 'sometimes|string|max:255',
            'email'   => 'sometimes|nullable|email|unique:users,email,' . $user->id,
            'country' => 'sometimes|nullable|string|max:100',
            'city'    => 'sometimes|nullable|string|max:100',
            'address' => 'sometimes|nullable|string|max:500',
            'avatar'  => 'sometimes|nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'country', 'city', 'address']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return $this->success($this->userResource($user->fresh()), 'تم تحديث الملف الشخصي');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->error('كلمة المرور الحالية غير صحيحة', 422);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return $this->success(null, 'تم تغيير كلمة المرور');
    }

    public function updateFcmToken(Request $request)
    {
        $request->validate(['fcm_token' => 'required|string']);
        $request->user()->update(['fcm_token' => $request->fcm_token]);
        return $this->success(null, 'تم التحديث');
    }

    // ─── Private ─────────────────────────────────────────────────────

    private function userResource(User $user): array
    {
        return [
            'id'                     => $user->id,
            'name'                   => $user->name,
            'phone'                  => $user->phone,
            'email'                  => $user->email,
            'avatar'                 => $user->avatar_url,
            'country'                => $user->country,
            'city'                   => $user->city,
            'points'                 => $user->points,
            'status'                 => $user->status,
            'notifications_enabled'  => $user->notifications_enabled,
        ];
    }
}
