<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Plan, Category, Term, Privacy, Event, User, Tip, Country, Transaction, CreateEvent, About, TipsterOwnSubscription};
use DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ExtraController extends Controller
{


    public function category()
    {
        $categories =  Category::get();
        if ($categories->isEmpty()) {
            return response()->json([
                'status'  => false,
                'message' => 'Category list not found',
                'data'    => []
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Category list',
            'data'    => $categories
        ]);
    }



    public function terms()
    {

        $term = Term::first();
        return response()->json([
            'status' => true,
            'message' => 'Term and Condition',
            'data' => $term
        ]);
    }


    public function about()
    {

        $about = About::first();
        return response()->json([
            'status' => true,
            'message' => 'About Us',
            'data' => $about
        ]);
    }




    public function privacy()
    {
        $privacy = Privacy::first();
        return response()->json([
            'status' => true,
            'message' => 'Privacy Policy',
            'data' => $privacy

        ]);
    }



    // public function gettips(Request $request)
    // {

    //     $tips = Tip::where('category_id', $request->category_id)->get();

    //     if (count($tips) > 0) {
    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Tips fetched successfully.',
    //             'data'    => $tips,
    //         ]);
    //     } else {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'No tips found for this category.',
    //             'data'    => [],
    //         ]);
    //     }
    // }




    public function gettips(Request $request)
    {
        $tips = Tip::where('category_id', $request->category_id)->get();

        $finalData = [];
        $autoId = 1; // response ke liye auto-increment id

        foreach ($tips as $tip) {

            // If name contains *#
            if (strpos($tip->name, '*#') !== false) {

                $parts = explode('*#', $tip->name);
                $parts = array_values(array_filter(array_map('trim', $parts)));

                foreach ($parts as $p) {
                    $finalData[] = [
                        "id"          => $autoId++,   // NEW increment id
                        "category_id" => $tip->category_id,
                        "name"        => $p,
                        "created_at"  => $tip->created_at,
                        "updated_at"  => $tip->updated_at,
                    ];
                }
            } else {

                // Normal record push without change
                $finalData[] = [
                    "id"          => $autoId++,
                    "category_id" => $tip->category_id,
                    "name"        => $tip->name,
                    "created_at"  => $tip->created_at,
                    "updated_at"  => $tip->updated_at,
                ];
            }
        }

        return response()->json([
            "status" => true,
            "message" => "Tips fetched successfully.",
            "data" => $finalData
        ]);
    }





    public function getcountries()
    {
        $countries = Country::orderBy('name', 'asc')->get();
        if ($countries) {
            return response()->json([
                'status'  => true,
                'message' => 'country ist',
                'countries'  => $countries,
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'No Country found',
                'data'    => [],
            ]);
        }
    }




    public function notification_count()
    {

        // if (Auth::User()->role == 'tipster') {
        if (Auth::User()->is_tipster_active == 1) {
            $notificationcount = Transaction::where('tipster_notification_status', '0')->where('tipster_id', Auth::User()->id)->count();
            return response()->json([
                'message' => 'Notification Count',
                'status' => true,
                'notificationcount' =>   $notificationcount

            ]);
        } else {
            $notificationcount = Transaction::where('user_notification_status', '0')->where('user_id', Auth::User()->id)->count();
            return response()->json([
                'message' => 'Notification Count',
                'status' => true,
                'notificationcount' =>   $notificationcount

            ]);
        }
    }



    public function notificationlist()
    {


        if (!Auth::check()) {

            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Please login first');
        }


        // if (Auth::User()->role == 'tipster') {

        if (Auth::User()->is_tipster_active == 1) {

            $transactions = Transaction::with(['user', 'subscription'])
                ->where('tipster_id', Auth::id())
                ->where('tipster_notification_status', 0)
                ->orderBy('id', 'desc')
                ->get();

            if ($transactions->isEmpty()) {
                return response()->json([
                    'status' => true,
                    'message' => 'No new notifications',
                    'notificationlist' => []
                ]);
            }



            $notificationData = [];


            foreach ($transactions as $transaction) {

                $avatar = $transaction->user->image ?? '';


                $notificationData[] = [
                    'message'    => "{$transaction->user->first_name} has joined your {$transaction->subscription->name} plan.",
                    'user_name'  => $transaction->user->first_name . ' ' . ($transaction->user->last_name ?? ''),
                    'user_image' => $avatar,
                    'plan_name'  => $transaction->subscription->name,
                    'created_at' => $transaction->created_at->format('d-M-Y'),

                ];
            }

            return response()->json([
                'status'          => true,
                'message'         => 'Notifications retrieved successfully',
                'notificationlist' => $notificationData
            ]);
        } else {


            $transactions = Transaction::with(['tipster', 'subscription'])
                ->where('user_id', Auth::id())
                ->where('user_notification_status', 0)
                ->orderBy('id', 'desc')
                ->get();

            if ($transactions->isEmpty()) {
                return response()->json([
                    'status' => true,
                    'message' => 'No new notifications',
                    'notificationlist' => []
                ]);
            }

            $notificationData = [];

            foreach ($transactions as $transaction) {




                $avatar = $transaction->tipster->image;


                $notificationData[] = [

                    'message' => "Your subscription to {$transaction->tipster->first_name}’s {$transaction->subscription->name} plan is now active.",
                    'user_name'  => $transaction->tipster->first_name . ' ' . ($transaction->tipster->last_name ?? ''),
                    'user_image' => $avatar,
                    'plan_name'  => $transaction->subscription->name,
                    'created_at' => $transaction->created_at->format('d-M-Y'),

                ];
            }

            return response()->json([
                'status'          => true,
                'message'         => 'Notifications retrieved successfully',
                'notificationlist' => $notificationData
            ]);
        }
    }





    public function getadminevent(Request $request)
    {
        $events = CreateEvent::with('categorydata')
            ->where('dateandtime', '>=', now())
            ->orderBy('dateandtime', 'asc')
            ->get();

        $tipsterevent = Event::with('categorydata')
            ->where('tipster_id', Auth::user()->id)
            ->where('dateandtime', '>=', now())
            ->orderBy('dateandtime', 'asc')
            ->get();

        $allEvents = $events->merge($tipsterevent)->values();


        $formatted = $allEvents->map(function ($item) {
            return [
                "id"            => $item->id,
                "category_id"   => $item->category ?? $item->category_id,
                "event_name"    => $item->event_name ?? $item->title,
                "dateandtime"   => $item->dateandtime,
                "team_A"        => $item->team_A,
                "team_B"        => $item->team_B,
                "country_code"  => $item->country_code,
                "country_name"  => $item->country_name,
                "created_at"    => $item->created_at,
                "updated_at"    => $item->updated_at,

                "categorydata"  => $item->categorydata ? [
                    "id"         => $item->categorydata->id,
                    "name"       => $item->categorydata->name,
                    "image"      => $item->categorydata->image,
                    "created_at" => $item->categorydata->created_at,
                    "updated_at" => $item->categorydata->updated_at,
                ] : null
            ];
        });

        return response()->json([
            'message' => 'Event list',
            'status'  => true,
            'events'  => $formatted
        ]);
    }



    public function clearnotification()
    {
        // if (Auth::User()->role == 'tipster') {
        if (Auth::User()->is_tipster_active == 1) {

            $transactions = Transaction::where('tipster_id', Auth::user()->id)
                ->where('tipster_notification_status', 0)
                ->OrderBy('id', 'desc')
                ->get();

            foreach ($transactions as $transaction) {
                $transaction->update(['tipster_notification_status' => 1]);
            }

            return response()->json([
                'status' => true,
                'message' => 'No New notification'
            ]);
        } else {

            $transactions = Transaction::where('user_id', Auth::user()->id)
                ->where('user_notification_status', 0)
                ->OrderBy('id', 'desc')
                ->get();

            foreach ($transactions as $transaction) {
                $transaction->update(['user_notification_status' => 1]);
            }

            return response()->json([
                'status' => true,
                'message' => 'No New notification'
            ]);
        }
    }




    public function showuserprofile(Request $request)
    {

        $user = Auth::user();
        if ($user) {
            return response()->json([
                'status'  => true,
                'message' => 'Profile fetched successfully',
                'data'    => $user
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'message' => 'User not found',
            'data'    => null
        ], 404);
    }




    public function updatemyprofile(Request $request)
    {
        $user = Auth::user();

        // if ($user->role == 'tipster') {

        if ($user->is_tipster_active == 1) {

            if ($request->filled(['image', 'description', 'user_name', 'first_name', 'last_name', 'email', 'phone'])) {

                $validator = Validator::make($request->all(), [
                    'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
                    'description' => 'required|string',
                    'user_name'   => 'required',
                    'first_name'  => 'required|regex:/^[a-zA-Z\s]+$/u',
                    'last_name'   => 'required|regex:/^[a-zA-Z\s]+$/u',
                    'email'       => 'required|email|unique:users,email,' . auth()->id(),
                    // 'phone' => 'required|numeric|digits_between:8,12|unique:users,phone,' . auth()->id(),
                    // 'phone' => 'required|numeric|digits_between:8,12|' ,


                ], [

                    'image.image'   => 'The file must be an image.',
                    'image.mimes'   => 'Image must be of type: jpeg, png, jpg, gif, svg.',
                    'image.max'     => 'Image size must not exceed 10MB.',

                    'description.required' => 'Description is required.',
                    'user_name.required'   => 'User name is required.',

                    'first_name.required' => 'First name is required.',
                    'first_name.regex'    => 'First name may contain only letters and spaces.',

                    'last_name.required' => 'Last name is required.',
                    'last_name.regex'    => 'Last name may contain only letters and spaces.',

                    'email.required' => 'Email is required.',
                    'email.email'    => 'Email format is invalid.',
                    'email.unique'   => 'This email is already taken.',

                    // 'phone.required' => 'Phone number is required.',
                    // 'phone.digits'   => 'Phone number must be exactly 10 digits.',
                    // 'phone.unique'   => 'This phone number is already taken.',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()->first()
                    ]);
                }
            }



            if ($user) {

                $updateData = [];


                if ($request->hasFile('image')) {

                    $fileName = time() . '.' . $request->file('image')->extension();
                    $destinationPath = public_path('uploads/profile');

                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }

                    $request->file('image')->move($destinationPath, $fileName);
                    $updateData['image'] = 'uploads/profile/' . $fileName;
                }


                if ($request->filled('user_name')) {
                    $updateData['username'] = $request->user_name;
                }

                if ($request->filled('description')) {
                    $updateData['description'] = $request->description;
                }

                if ($request->filled('first_name')) {
                    $updateData['first_name'] = $request->first_name;
                }

                if ($request->filled('last_name')) {
                    $updateData['last_name'] = $request->last_name;
                }

                if ($request->filled('email')) {
                    $updateData['email'] = $request->email;
                }

                if ($request->filled('phone')) {
                    $updateData['phone'] = $request->phone;
                }


                $updateData['bio_status'] = 1;

                User::where('id', $user->id)->update($updateData);

                $newuser = User::find($user->id);

                return response()->json([
                    'status'  => true,
                    'message' => 'Profile updated successfully',
                    'data'    => $newuser
                ], 200);
            }
        } else {

            $validator = Validator::make($request->all(), [
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
                'first_name'  => 'nullable|regex:/^[a-zA-Z\s]+$/u',
                'last_name'   => 'nullable|regex:/^[a-zA-Z\s]+$/u',
                'email'       => 'nullable|email|unique:users,email,' . $user->id,
                // 'phone' => 'required|numeric|digits_between:8,12|unique:users,phone,' . $user->id,
                'phone' => 'required|numeric|digits_between:8,12|',
            ], [
                'image.image'    => 'The file must be an image.',
                'image.mimes'    => 'Image must be jpeg, png, jpg, gif, svg.',
                'image.max'      => 'Image size must not exceed 10MB.',
                // 'phone.digits'   => 'The phone number must be exactly 10 digits.',
                // 'phone.unique'   => 'This phone number already exists.',
                'phone.required' => 'Phone number  is required',
                'first_name.regex' => 'First name may contain only letters and spaces.',
                'last_name.regex'  => 'Last name may contain only letters and spaces.',
                'email.email'      => 'Email must be valid.',
                'email.unique'     => 'This email already exists.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first()
                ]);
            }


            $imagePath = $user->image;
            if ($request->hasFile('image')) {
                $fileName = time() . '.' . $request->file('image')->extension();
                $destinationPath = public_path('uploads/profile');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                $request->file('image')->move($destinationPath, $fileName);
                $imagePath = 'uploads/profile/' . $fileName;
            }


            $user->update([
                'image'       => $imagePath,
                'first_name'  => $request->filled('first_name') ? $request->first_name : $user->first_name,
                'last_name'   => $request->filled('last_name') ? $request->last_name : $user->last_name,
                'email'       => $request->filled('email') ? $request->email : $user->email,
                'phone'       => $request->filled('phone') ? $request->phone : $user->phone,

            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Profile updated successfully',
                'data'    => $user->fresh()
            ]);
        }
    }


    public function deleteaccount()
    {


        // if (Auth::User()->role == 'user') {
        if (Auth::User()->is_tipster_active == 0) {
            User::find(Auth::User()->id)->delete();
            Transaction::where('user_id', Auth::User()->id)->delete();
            return response()->json([
                'status'     => true,
                'message'     => 'Account deleted successfully.',
                'redirect_to' => route('home')
            ], 200);
        } else {
            User::find(Auth::User()->id)->delete();
            Transaction::where('tipster_id', Auth::User()->id)->delete();
            Event::where('tipster_id', Auth::User()->id)->delete();
            TipsterOwnSubscription::where('tipster_id', Auth::User()->id)->delete();
            return response()->json([
                'status'     => true,
                'message'     => 'Account deleted successfully.',
                'redirect_to' => route('home')
            ], 200);
        }
    }

    public function changepassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'old_password'      => 'required',
                'new_password'      => 'required|min:8|confirmed|different:old_password',
            ],
            [
                'old_password.required' => 'Old password is required.',
                'new_password.required' => 'New password is required.',
                'new_password.different' => 'New password must be different from old password.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }

        if (!Hash::check($request->old_password, Auth::user()->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Old password is incorrect.'
            ]);
        }


        User::where('id', Auth::id())->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Password changed successfully'
        ], 200);
    }








    // public function getcompetition()
    // {

    //     $countries = DB::table('create_events')
    //         ->select(
    //             'country_code',
    //             'country_name',
    //             'flag',
    //             DB::raw('COUNT(*) as total_events'),
    //             DB::raw("
    //             JSON_ARRAYAGG(
    //               JSON_OBJECT(
    //                 'event_name', event_name,
    //                 'id', id
    //             )

    //             ) as events
    //         ")
    //         )
    //         ->groupBy('country_code', 'country_name', 'flag')
    //         ->get()
    //         ->map(function ($item) {
    //             $item->events = json_decode($item->events);
    //             return $item;
    //         });

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Competetion fetched successfully',
    //         'data' => $countries
    //     ]);
    // }






    public function getcompetition()
    {

        $allEvents = DB::table('create_events')
            ->select('id', 'country_code', 'country_name', 'event_name as event_name','category_id as category_id' )
            ->get()
            ->groupBy('country_code');


        $tipsterEvents = Event::where('tipster_id', Auth::user()->id)
            ->select('id', 'country_code', 'country_name', 'title as event_name','category as category_id')
            ->get()
            ->groupBy('country_code');


        $countries = DB::table('create_events')
            ->select(
                'country_code',
                'country_name',
                'flag',
                DB::raw('COUNT(DISTINCT event_name) as total_events')
            )
            ->groupBy('country_code', 'country_name', 'flag')
            ->get();


        $countries = $countries->map(function ($country) use ($allEvents, $tipsterEvents) {


            $generalEvents = $allEvents->get($country->country_code, collect());
            $userEvents = $tipsterEvents->get($country->country_code, collect());


            $mergedEvents = $generalEvents->merge($userEvents)->unique('event_name');



            $country->events = $mergedEvents->map(function ($event) {
                return [
                    'id'         => $event->category_id,
                    'event_name' => $event->event_name,
                ];
            })->values();

            $country->total_events = $country->events->count();

            return $country;
        });

        return response()->json([
            'status'  => true,
            'message' => 'Competition fetched successfully',
            'data'    => $countries->values()->toArray()
        ]);
    }











    // public function getcompetitionWithevent(Request $request)
    // {

    //     $eventName = $request->event_name;
    //     $now = Carbon::now();

    //     $data = DB::table('create_events')
    //         ->select(
    //             'country_code',
    //             'country_name',
    //             'flag',
    //             DB::raw('COUNT(*) as total_events'),
    //             DB::raw("
    //                 JSON_ARRAYAGG(
    //                     JSON_OBJECT(
    //                         'id', id,
    //                         'event_name', event_name,
    //                         'date', dateandtime,
    //                         'team_A', team_A,
    //                         'team_B', team_B,
    //                         'category_id',category_id
    //                     )
    //                 ) as events
    //             ")
    //         )
    //         ->where('event_name', $eventName)
    //         ->where('dateandtime', '>', $now)
    //         ->groupBy('country_code', 'country_name', 'flag')
    //         ->get()
    //         ->map(function ($item) {
    //             $item->events = json_decode($item->events);
    //             return $item;
    //         });

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Competition  with event fetched successfully',
    //         'data' => $data
    //     ]);
    // }





    // public function getcompetitionWitheventduplicate(Request $request)
    // {
    //     $eventName = $request->event_name;
    //     $now = Carbon::now();
    //     $events1 = Event::where('title',$request->event_name)->where('tipster_id',Auth::User()->id)->get();
    //     $events2 = CreateEvent::select('*','event_name as title')->where('event_name',$request->event_name)->get();
    //     $mergedEvents = $events1->merge($events2);
    //      return response()->json([
    //         'status' => true,
    //         'message' => 'Competition  with event fetched successfully',
    //         'data' => $mergedEvents
    //     ]);
    // }



    // public function getcompetitionWitheventduplicate(Request $request)
    // {
    //     $eventName = $request->event_name;
    //     $events1 = Event::where('title', $eventName)
    //         ->where('tipster_id', Auth::user()->id)
    //         ->get();


    //     $events2 = CreateEvent::where('event_name', $eventName)
    //         ->get()
    //         ->map(function ($event) {
    //             $event->title = $event->event_name;
    //             unset($event->event_name);
    //             return $event;
    //         });

    //     $mergedEvents = $events1->merge($events2);

    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Competition with event fetched successfully',
    //         'data'    => $mergedEvents
    //     ]);
    // }



    public function getcompetitionWithevent(Request $request)
    {
        
        $eventName = $request->event_name;

        // Event table
        $events1 = Event::where('title', $eventName)
            ->where('tipster_id', Auth::user()->id)
            ->get()
            ->map(function ($event) {
                return [
                    'id'          => $event->id,
                    'event_name'  => $event->title,
                    'date'        => $event->dateandtime,
                    'team_A'      => $event->team_A,
                    'team_B'      => $event->team_B,
                    'category_id' => $event->category,
                    'country_code' => $event->country_code,
                    'country_name' => $event->country_name,
                    'flag'        => $event->flag,
                ];
            });

        // CreateEvent table
        $events2 = CreateEvent::where('event_name', $eventName)
            ->get()
            ->map(function ($event) {
                return [
                    'id'          => $event->id,
                    'event_name'  => $event->event_name,
                    'date'        => $event->dateandtime,
                    'team_A'      => $event->team_A,
                    'team_B'      => $event->team_B,
                    'category_id' => $event->category_id,
                    'country_code' => $event->country_code,
                    'country_name' => $event->country_name,
                    'flag'        => $event->flag,
                ];
            });

        // Merge both
        $mergedEvents = $events1->merge($events2);

        // Group by country_code
        $grouped = $mergedEvents
            ->groupBy('country_code')
            ->map(function ($events) {
                return [
                    'country_code'  => $events->first()['country_code'],
                    'country_name'  => $events->first()['country_name'],
                    'flag'          => $events->first()['flag'],
                    'total_events'  => $events->count(),
                    'events'        => $events->map(function ($e) {
                        return [
                            'id'          => $e['id'],
                            'event_name'  => $e['event_name'],
                            'date'        => $e['date'],
                            'team_A'      => $e['team_A'],
                            'team_B'      => $e['team_B'],
                            'category_id' => $e['category_id'],
                        ];
                    })->values()
                ];
            })
            ->values();

        return response()->json([
            'status'  => true,
            'message' => 'Competition with event fetched successfully',
            'data'    => $grouped
        ]);
    }
}
