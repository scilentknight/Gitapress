<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\CustomerResource;

class CustomerController extends Controller
{
    public function get_info()
    {
        try {            
            $customer = Auth::user();
            return (new CustomerResource($customer))
                ->additional([
                    'success' => true,
                    'message' => 'Customer details retrieved successfully'
                ]);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching customer details', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get customer details',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }
        
        $customerId = Auth::user()->id;
        try {
            $customer = User::where(['id' => $customerId])->first();
            $customer->full_name = $request->full_name;
            $customer->email = $request->email;
            $customer->save();

            return response()->json(['success' => true,'message' => 'Profile successfully updated.', 'data' => new CustomerResource($customer)], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function change_password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_password' => 'required|string|min:8|confirmed',
            'new_password_confirmation' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $customerId = Auth::user()->id;
        try {
            $customer = User::where(['id' => $customerId])->first();
            $customer->password = Hash::make($request->new_password_confirmation);
            $customer->save();
            
            return response()->json(['success' => true,'message' => 'Password successfully updated.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to change password.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function remove_account()
    {
        $customer = Auth::user();
        $customer->tokens()->delete();
        $customer->delete();
        
        return response()->json(['success' => true,'message' => 'Account removed.'], 200);
    }

}