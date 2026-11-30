<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class LoginController extends Controller
{
    public function login_page()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('backend.dashboard');
        }

        $landing_data = Helpers::get_landing_data();

        return view('auth.admin-login', compact('landing_data'));
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        // API Admin Login
        if ($request->expectsJson()) {
            $admin = Admin::where('email', $request->email)->first();

            if (!$admin || !Auth::guard('admin')->validate($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email or password.',
                ], 401);
            }

            $tokenResult = $admin->createToken('AdminAuth');

            return response()->json([
                'success' => true,
                'message' => 'Admin login successful.',
                'token_type' => 'Bearer',
                'access_token' => $tokenResult->accessToken,
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'account_type' => $admin->account_type,
                ],
            ]);
        }

        // Browser Admin Login - Use WEB guard
        if (!Auth::guard('web')->attempt($credentials)) {
            return back()
                ->with('error', 'Invalid email or password.')
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->route('backend.dashboard');
    }
    
}
