<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Validator, Mail, Auth, Http};
use App\Models\{PasswordReset, User};

class ForgotPasswordController extends Controller
{



    public function sendotp(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'phone' => 'required|exists:users,phone',
            'country_code'  => 'required',
        ],
            [
            'phone.required' => 'Phone number is required.',
            'phone.exists'   => 'This phone number is not registered.',
            'country_code.required' => 'Country code is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }



        $otp = rand(1000000, 99999);
        PasswordReset::updateOrInsert(
            ['phone' => $request->phone],
            ['otp' => $otp, 'created_at' => now()]
        );


        $username = env('SMSBOX_USERNAME', 'techjoy');
        $password = env('SMSBOX_PASSWORD', 'Kall1999');
        $from     = env('SMSBOX_SENDER', 'TipsMagic');
        $to =  $request->country_code . $request->phone;

        $text     = urlencode("Your OTP is $otp");
        $url = "https://www.smsbox.gr/httpapi/sendsms.php?username=$username&password=$password&from=$from&to=$to&text=$text";

        try {
            $response = Http::get($url);


            if ($response->successful()) {
                return response()->json([
                    'status'  => true,
                    'message' => 'OTP sent to your mobile',
                    'otp'     => $otp
                ]);
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'Failed to send OTP. Please try again later.'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'SMS sending failed: ' . $e->getMessage()
            ]);
        }
    }




    public function verifyotp(Request $request)
    {
    
        $validator = Validator::make($request->all(), [
            'otp'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
        }

        $record = PasswordReset::where('phone', $request->phone)->where('otp', $request->otp)->first();

       

        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP']);
        }

        return response()->json(['status' => true, 'message' => 'OTP verified successfully']);
    }





    public function resetpassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|exists:users,phone',
            'password'         => 'required|min:6',
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
        }

        User::where('phone', $request->phone)->update([
            'password' => Hash::make($request->password),
        ]);


        PasswordReset::where('phone', $request->phone)->delete();
        return response()->json(['status' => true, 'message' => 'Password reset successfully']);
    }




    public function resendotp(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'phone' => 'required|exists:users,phone',
            'country_code'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }


        $otp = rand(1000, 9999);
        PasswordReset::updateOrInsert(
            ['phone' => $request->phone],
            ['otp' => $otp, 'created_at' => now()]
        );


        $username = env('SMSBOX_USERNAME', 'techjoy');
        $password = env('SMSBOX_PASSWORD', 'Kall1999');
        $from     = env('SMSBOX_SENDER', 'TipsMagic');
        $to = $request->country_code . $request->phone;

        $text     = urlencode("Your OTP is $otp");
        $url = "https://www.smsbox.gr/httpapi/sendsms.php?username=$username&password=$password&from=$from&to=$to&text=$text";

        try {
            $response = Http::get($url);


            if ($response->successful()) {
                return response()->json([
                    'status'  => true,
                    'message' => 'OTP sent to your mobile',
                    'otp'     => $otp
                ]);
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'Failed to send OTP. Please try again later.'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'SMS sending failed: ' . $e->getMessage()
            ]);
        }
    }
}
