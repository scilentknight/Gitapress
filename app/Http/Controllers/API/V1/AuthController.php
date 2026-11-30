<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Services\SMSService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        if (Auth::guard('customer')->attempt(['phone' => $request->phone, 'password' => $request->password])) {
            $user = Auth::guard('customer')->user();
            $token = $user->createToken('UserAuth')->accessToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->full_name,
                    'phone' => $user->phone
                ]
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function forgot_password_code(Request $request, SMSService $smsService)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $landing_data = Helpers::get_landing_data();
        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Account not found.'
            ], 404);
        }

        $code = rand(100000, 999999);
        $message = "Your password reset OTP for Gita App is: " . $code . "\nRadhe Radhe!";
        DB::table('password_reset_tokens')->updateOrInsert(
            ['phone' => $user->phone],
            [
                'token' => $code,
                'created_at' => now(),
            ]
        );

        try {
            $smsResult = $smsService->send($request->phone, $message);    
            if ($smsResult['success']) {
                return response()->json(['success' => true, 'message' => 'Code sent successfully.', 'code' => $code, 'phone' => $request->phone], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send SMS.',
                    'error' => $smsResult['message']
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Exception occurred while sending sms', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send password SMS.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function reset_password_verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|exists:users,phone',
            'reset_code' => 'required',
            'new_password' => 'required|min:6',
            'confirm_new_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $tokenData = DB::table('password_reset_tokens')->where([
            'token' => $request->reset_code,
            'phone' => $request->phone
        ])->first();

        if (!$tokenData) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset code.'
            ], 400);
        }

        $user = User::where('phone', $request->phone)->first();
        $user->password = bcrypt($request->new_password);
        $user->save();

        DB::table('password_reset_tokens')->where([
            'token' => $request->reset_code,
            'phone' => $request->phone
        ])->delete();

        try {
            $landing_data = Helpers::get_landing_data();
            return response()->json([
                'success' => true,
                'message' => 'Password reset successful.'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Password reset sms failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => true,
                'message' => 'Password reset successful, but failed to send confirmation sms.',
                'email_error' => $e->getMessage()
            ], 200);
        }
    }

}