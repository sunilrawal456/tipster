<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Validator};
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;
use App\Models\{User, DeviceInfo};

class AuthController extends Controller
{



    public function register(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|regex:/^[a-zA-Z\s]+$/u',
                'last_name'  =>  'required|regex:/^[a-zA-Z\s]+$/u',
                // 'email' => 'required|email:rfc,dns|unique:users,email',
                'email' => 'required|email:rfc,dns|unique:users,email,NULL,id,deleted_at,NULL',
                'phone' => 'required|numeric|digits_between:8,12',
                'country_code'     => 'required',
                'country_name'     => 'required',
                'password'         => 'required|min:8',
                'confirm_password' => 'required|same:password',
                'checked'          => 'required|in:true',
                'device_type'      => 'required|in:android,ios',
                'device_id'        => 'required',
                'fcm_token'        => 'required',
               

            ], [
                'checked.required' => 'Privacy policy and terms of service required',
                'phone.required' => 'The phone number is required.',
                'phone.digits'   => 'The phone number must be exactly 10 digits.',
                'first_name.regex' => 'First name may contain only letters and spaces.',
                'first_name.required' => 'First name is required',
                'last_name.regex' => 'Last name may contain only letters and spaces.',
                'last_name.required' => 'Last name is required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }

            //$existsentry = User::where('email', $request->email)->where('role', $request->role)->first();
            $existsentry = User::where('email', $request->email)->first();
            if ($existsentry) {
                return response()->json([
                    'status'  => false,
                    // 'message' => $request->role . ' already registered',
                    'message' => 'User already registered',

                ]);
            }



            $imagePath = 'uploads/blank/default.webp';
            $user = User::create([
                'first_name'  => $request->first_name,
                'last_name'   => $request->last_name,
                'email'       => $request->email,
                'phone'       => $request->phone,
                'country_code' => $request->country_code,
                'country_name' => $request->country_name,
                'password'    => Hash::make($request->password),
                'device_type' => $request->device_type,
                'device_id'   => $request->device_id,
                'fcm_token'   => $request->fcm_token,
                 'role'        => 'user',
                'image'       => $imagePath,
                'admin_status' => 0,
                'bio_status'  => 0
            ]);


            DeviceInfo::create([
                'user_id'     => $user->id,
                'device_type' => $request->device_type,
                'device_id'   => $request->device_id,
                'fcm_token'   => $request->fcm_token
            ]);


            $token = $user->createToken('API TOKEN')->plainTextToken;
            $user->token = $token;

            return response()->json([
                'status'  => true,
                'message' => 'Registered successfully',
                'data'    => $user
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }




    public function login(Request $request)
    {

        try {

            $validator = Validator::make($request->all(), [
                'email'    => 'required|exists:users',
                'password' => 'required',
                'device_type'   => 'required|in:android,ios',
                'device_id' => 'required',
                'fcm_token' => 'required',
                // 'role'    => 'required|in:user,tipster',
            ]);

            if ($validator->fails()) return response()->json(['status' => false, 'message' => $validator->errors()->first()]);


            // $checkstaus = User::where('email', $request->email)->where('admin_status', 0)->where('role', 'tipster')->first();

            $checkstaus = User::where('email', $request->email)->where('admin_status', 0)->where('role', 'user')->where('is_tipster_active',1)->first();
            $data = [
                'id' => $checkstaus->id ?? '',
                'admin_status' => $checkstaus->admin_status ?? ''
            ];
            if ($checkstaus) return response()->json(['status' => true, 'message' => 'Account not approved by admin', 'data' => $data]);


            // $check = User::where('email', $request->email)->where('role', $request->role)->first();
            $check = User::where('email', $request->email)->first();
            if (!$check) return response()->json(['status' => false, 'message' => 'Account not found ']);

            if (Hash::check($request->password, $check->password)) {
                $update           = User::find($check->id);
                $update->device_type   = $request->device_type;
                $update->device_id = $request->device_id;
                $update->fcm_token = $request->fcm_token;
                $update->login_time = Carbon::now('Asia/Kolkata');
                $update->save();

                $authtokendata =  DeviceInfo::where('user_id', $check->id)->where('device_id', $request->device_id)->first();
                if (!$authtokendata) {
                    $authtokendata             = new DeviceInfo;
                    $authtokendata->user_id    = $check->id;
                    $authtokendata->fcm_token  = $request->fcm_token;
                    $authtokendata->device_id  = $request->device_id;
                    $authtokendata->device_type     = $request->device_type;
                    // $authtokendata->role       =  $request->role;
                    $authtokendata->save();
                } else {
                    $authtokendata->fcm_token  = $request->fcm_token;
                    $authtokendata->device_id  = $request->device_id;
                    $authtokendata->device_type     = $request->device_type;
                    $authtokendata->save();
                }



                $token = $update->createToken('API TOKEN')->plainTextToken;
                $update['token'] = $token;

                return response()->json(['status' => true, 'message' => 'Login successfully', 'data' => $update]);
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid password, please try again.']);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }




    public function logout(Request $request)
    {
        try {
            $user = Auth::user();
            DeviceInfo::where('user_id', $user->id)->delete();
            return response()->json(['status' => true, 'message' => 'Logout successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }

    }



    
}
