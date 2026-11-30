<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // =====================================================
    // REGISTER USER (WITHOUT OTP)
    // =====================================================

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'password'   => 'required|string|min:6',
            'phone'      => 'required|string|max:20',
            'email'      => 'required|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => Helpers::error_processor($validator)
            ], 403);
        }

        // Check duplicate phone number
        if (User::where('phone', $request->phone)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This phone number is already registered.'
            ], 409);
        }

        // Check duplicate email
        if (User::where('email', $request->email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This email is already registered.'
            ], 409);
        }

        $customerName = trim(
            $request->first_name . ' ' . $request->last_name
        );

        try {
            $user = DB::transaction(function () use ($request, $customerName) {

                $user = new User();

                $user->name = $customerName;
                $user->full_name = $customerName;
                $user->email = $request->email;
                $user->phone = $request->phone;
                $user->password = Hash::make($request->password);
                $user->login_medium = 'manual';

                // OTP verification is disabled
                $user->is_phone_verified = 1;
                $user->phone_verified_at = now();

                $user->save();

                return $user;
            });

            return response()->json([
                'success' => true,
                'message' => 'Registration successful.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'is_phone_verified' => $user->is_phone_verified,
                ]
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ], 500);
        }
    }
}
