<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Validator, Hash, Auth};
use Laravel\Sanctum\HasApiTokens;
use App\Models\{User, Event, Subscription, Category, Transaction, CreateEvent, Country, TipsterOwnSubscription,UnlockAccess,Tip};
use DB;
use Carbon\Carbon;

class TipisterController extends Controller
{



    public function createcompetition(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'event_name'        => 'required',
                'category'     => 'required|exists:categories,id',
                'country_code' => 'required',
            ],
            [
                'event_name.required'        => 'Competition title is required',
                'category.required'     => 'Category is required',
                'country_code.required' => 'Country code is required',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }


        $country = Country::where('dial_code', $request->country_code)->first();

        $competition = [
            'event_name'   => $request->event_name ?? '',
            'category'     => $request->category ?? '',
            'country_code' => $country->dial_code ?? '',
            'country_name' => $country->name ?? '',
            'flag'         => $country->flag ?? '',
            
        ];
        
        return response()->json([
            'status'  => true,
            'message' => 'Competition fetched successfully',
            'data'    => $competition
        ], 200);
        
    }





    public function createEvent(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'dateandtime'  => [
                    'required',
                    'date',
                    function ($attribute, $value, $fail) {
                        if (Carbon::parse($value)->lessThanOrEqualTo(Carbon::now()->addHours(2))) {
                            $fail('Date and time must be at least 2 hours ahead of current time.');
                        }
                    },
                ],

                'team_A'       => 'required',
                'team_B'       => 'required',
             

            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }

      
        $event = [
            'date' => $request->dateandtime,
            'team_A'      => $request->team_A,
            'team_B'      => $request->team_B,
        ];
        
        return response()->json([
            'status'  => true,
            'message' => 'Event preview fetched successfully',
            'data'    => $event
        ], 200);
        


    }




    public function createEventtip(Request $request)
    {


        $validator = Validator::make(
            $request->all(),
            [
                'event_name' =>'required',
                'date'=>'required',
                'category_id' =>'required',
                'odds' => ['required', 'numeric', 'between:1,10', 'regex:/^\d+(\.\d{1,2})?$/'],
                'market_tip'  =>'required',
                'tip'          => 'required',
                'tip_type'     => 'required|in:Free,Paid',
                'team_A' =>'required',
                'team_B' =>'required',
                'country_code'=>'required',
                // 'country_name'=>'required',
                // 'flag'=>'required',

            ],
            [
                'odds.required' => 'The odds field is required.',
                'odds.numeric'  => 'The odds must be a numeric value.',
                'odds.between'  => 'The odds must be between 1 and 10.',
                'odds.regex'    => 'The odds may have up to 2 decimal places (e.g., 1.19, 1.29, 1.99).',
            ]

        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }



        $markettips=Tip::where('category_id',$request->category_id)->get();
        $country = Country::where('dial_code', $request->country_code)->first();


        if ($request->tip_type == "Paid") {
             $exists = TipsterOwnSubscription::where('tipster_id', Auth::User()->id)->whereNull('deleted_at')->first();
            if (empty($exists)) {

                return response()->json([
                    'status'  => false,
                    'message' => 'Please choose your subscription plan before creating a paid tip event'

                ]);
            }
        }



        $event = Event::create([
            'title'=>$request->event_name,
            'dateandtime'=>$request->date,
            'odds' => $request->odds,
            'tip' => $request->tip,
            'market_tip' =>$request->market_tip,
            'tip_type' => $request->tip_type,
            'category' =>$request->category_id,
            'team_A'=>$request->team_A,
            'team_B'=>$request->team_B,
            'country_code'=>$request->country_code,
            'country_name'=>$country->name,
            'flag'=> $country->flag,
            'tipster_id'  => Auth::user()->id,
            'status' => 0,
            'is_approve' => 0
        ]);


        if ($event) {
            return response()->json([
                'status'  => true,
                'message' => 'Tip created successfully',
                'data'    => $event,
                 'markettips'=>  $markettips
            ], 200);
        }

    }








    // public function createEvent(Request $request)
    // {

    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             'title'        => 'required',
    //             // 'dateandtime' => 'required|date|after:now',
    //             'dateandtime'  => [
    //                 'required',
    //                 'date',
    //                 function ($attribute, $value, $fail) {
    //                     if (Carbon::parse($value)->lessThanOrEqualTo(Carbon::now()->addHours(2))) {
    //                         $fail('Date and time must be at least 2 hours ahead of current time.');
    //                     }
    //                 },
    //             ],

    //             'category'     => 'required|exists:categories,id',
    //             'odds' => ['required', 'numeric', 'between:1,10', 'regex:/^\d+(\.\d{1,2})?$/'],
    //             'tip'          => 'required',
    //             'market_tip'   =>'required',
    //             'tip_type'     => 'required|in:Free,Paid',
    //             'team_A'       => 'required',
    //             'team_B'       => 'required',
    //             'country_code' => 'required',
    //         ],
    //         [
    //             'odds.required' => 'The odds field is required.',
    //             'odds.numeric'  => 'The odds must be a numeric value.',
    //             'odds.between'  => 'The odds must be between 1 and 10.',
    //             'odds.regex'    => 'The odds may have up to 2 decimal places (e.g., 1.19, 1.29, 1.99).',
    //         ]

    //     );

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => $validator->errors()->first()
    //         ]);
    //     }

    //     if ($request->tip_type == "Paid") {

    //         $exists = TipsterOwnSubscription::where('tipster_id', Auth::User()->id)->whereNull('deleted_at')->first();
    //         if (empty($exists)) {

    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Please choose your subscription plan before creating a paid tip event'

    //             ]);
    //         }
    //     }


    //     $country = Country::where('dial_code', $request->country_code)->first();

    //     $event = Event::create([
    //         'title' => $request->title,
    //         'dateandtime' => $request->dateandtime,
    //         'category' => $request->category,
    //         'odds' => $request->odds,
    //         'team_A' => $request->team_A,
    //         'team_B' => $request->team_B,
    //         'tipster_id' => Auth::User()->id,
    //         'tip' => $request->tip,
    //         'market_tip'=>$request->market_tip,
    //         'tip_type' => $request->tip_type,
    //         'country_code' => $country->dial_code ?? '',
    //         'country_name' => $country->name ?? '',
    //         'status' => 0,
    //         'is_approve' => 0
    //     ]);


    //     if ($event) {
    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Event created successfully',
    //             'data'    => $event
    //         ], 200);
    //     }
    // }






    public function getevent()
    {
      
        if (!Auth::check()) {

            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Please login first');
        }


        $tipster = Auth::user();
        $data = [
            'id' => $tipster->id,
            'name'  => ucfirst($tipster->first_name) . ' ' . ucfirst($tipster->last_name),
            'image' => $tipster->image,
            'email' => $tipster->email
        ];



        $allevents = Event::where('tipster_id', Auth::user()->id)->OrderBy('id', 'desc')->get();
        


        if (!empty($allevents)) {
            $allevents = $allevents->map(function ($event) use ($tipster) {
                $firstName = $tipster->first_name ?? '';
                $lastName  = $tipster->last_name ?? '';

                $event->tip_added = trim($firstName . ' ' . $lastName);
                return $event;
            });
        }

  
        return response()->json([
            'message' => 'Event list',
            'status'  => true,
            'data'    => [
                'tipster' => $data,
                'events'  => $allevents,

            ],
        ]);
    }

   


    public function getallevent()
    {
        $tipster = Auth::user();
        $data = [
            'name'  => ucfirst($tipster->first_name) . ' ' . ucfirst($tipster->last_name),
            'image' => $tipster->image,
            'email' => $tipster->email
        ];

        $events = Event::where('tipster_id', Auth::user()->id)->whereNull('deleted_at')->get();
        return response()->json([
            'message' => 'Event list',
            'status'  => true,
            'data'    => [
                'tipster' => $data,
                'events'  => $events,

            ],
        ]);
    }



    public function showprofile(Request $request)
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


    public function updateprofile(Request $request)
    {
        $user = Auth::user();


        $validator = Validator::make($request->all(), [
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'description' => 'required|string',
            'user_name'   => 'required',
        ], [
            'image.required' => 'Image is required.',
            'image.image'    => 'The file must be an image.',
            'image.mimes'    => 'Image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image.max'      => 'Image size must not exceed 10MB.',
            'description.required'  => 'Description is required.',
            'user_name.required'  => 'User name is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
        }




        if ($user) {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $fileName = time() . '.' . $request->file('image')->extension();
                $destinationPath = public_path('uploads/profile');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $request->file('image')->move($destinationPath, $fileName);
                $imagePath = 'uploads/profile/' . $fileName;
            }


            $tipsterupdate = User::find($user->id)->update([
                'username'    => $request->user_name,
                'image'       => $imagePath,
                'description' => $request->description,
                'bio_status'  => 1
            ]);

            $newuser = User::where('id', $user->id)->first();

            return response()->json([
                'status'  => true,
                'message' => 'Profile updated successfully',
                'data'    =>  $newuser
            ], 200);
        }
    }



    public function winlosstipsterCount(Request $request)
    {
        $tipster = Auth::user();
        $newtipster = User::select(
            'id',
            DB::raw("CONCAT(first_name, ' ', last_name) as name"),
            'image',
            'description'
        )
            ->where('id', $request->tipster_id)
            ->whereNull('deleted_at')
            ->first();

        $duration = strtolower($request->duration);

        // if ($tipster->role == 'tipster') {
          if ($tipster->is_tipster_active == 1) {
            $userdata = [
                'id'          => $tipster->id,
                'name'        => ucfirst($tipster->first_name) . ' ' . ucfirst($tipster->last_name),
                'image'       => $tipster->image,
                'description' => $tipster->description,
            ];
        }

        if ($duration == 'year') {

            $tipster = Auth::user();
            $totalcount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->whereIn('status', [1, 2, 3])
                ->whereNull('deleted_at')
                ->count();

            $wincount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->count();

            $losscount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->where('status', 2)
                ->whereNull('deleted_at')
                ->count();

            $voidcount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->where('status', 3)
                ->whereNull('deleted_at')
                ->count();


            $query = DB::table('events')
                ->join('users', 'events.tipster_id', '=', 'users.id')
                ->select(
                    'events.tipster_id',
                    'users.first_name',
                    'users.last_name',
                    'users.image',
                    DB::raw('COUNT(events.id) as total_bets'),
                    DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
                )
                ->where('events.tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereNull('events.deleted_at')
                ->whereNull('users.deleted_at')
                ->whereYear('events.created_at', now()->year)
                ->groupBy('events.tipster_id', 'users.first_name', 'users.last_name', 'users.image')
                ->first();


            $roi = 0;
            $win_rate = 0;

            if ($query) {
                $net_profit = ($query->win_bet * 10) - ($query->total_bets * 10);
                $roi = $query->total_bets > 0 ? ($net_profit / ($query->total_bets * 10)) * 100 : 0;
                $win_rate = $query->total_bets > 0 ? ($query->win_bet / $query->total_bets) * 100 : 0;
            }



            if ($duration === 'year') {
                $data = [
                    ['status' => true,  'duration' => 'year'],
                    ['status' => false, 'duration' => 'month'],
                    ['status' => false, 'duration' => 'lifetime'],
                ];
            } elseif ($duration === 'month') {
                $data = [
                    ['status' => false, 'duration' => 'year'],
                    ['status' => true,  'duration' => 'month'],
                    ['status' => false, 'duration' => 'lifetime'],
                ];
            } else {

                $data = [
                    ['status' => false, 'duration' => 'year'],
                    ['status' => false, 'duration' => 'month'],
                    ['status' => true,  'duration' => 'lifetime'],
                ];
            }



            $response = [
                'message' => 'Yearly Winning/Loss Probability and ROI Stats for Tipster',
                'status'  => true,
                'data'    => [
                    'userdata'   => ($request->tipster_id) ? $newtipster : $userdata,
                    'totalcount' => $totalcount,
                    'wincount'   => $wincount,
                    'losscount'  => $losscount,
                    'voidcount'  => $voidcount,
                    'roi'       => abs(round($roi, 2)),
                    'win_rate'  => abs(round($win_rate, 2)),
                    'duration'  => $data,

                ],
            ];

            return response()->json($response);
        } else if ($duration == 'month') {

            $tipster = Auth::user();


            $totalcount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->whereIn('status', [1, 2, 3])
                ->whereNull('deleted_at')
                ->count();

            $wincount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->count();

            $losscount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->where('status', 2)
                ->whereNull('deleted_at')
                ->count();

            $voidcount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->where('status', 3)
                ->whereNull('deleted_at')
                ->count();


            $query = DB::table('events')
                ->join('users', 'events.tipster_id', '=', 'users.id')
                ->select(
                    'events.tipster_id',
                    'users.first_name',
                    'users.last_name',
                    'users.image',
                    DB::raw('COUNT(events.id) as total_bets'),
                    DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
                )
                ->where('events.tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereNull('events.deleted_at')
                ->whereNull('users.deleted_at')
                ->whereYear('events.created_at', now()->year)
                ->whereMonth('events.created_at', now()->month)
                ->groupBy('events.tipster_id', 'users.first_name', 'users.last_name', 'users.image')
                ->first();

            $roi = 0;
            $win_rate = 0;

            if ($query) {
                $net_profit = ($query->win_bet * 10) - ($query->total_bets * 10);
                $roi = $query->total_bets > 0 ? ($net_profit / ($query->total_bets * 10)) * 100 : 0;
                $win_rate = $query->total_bets > 0 ? ($query->win_bet / $query->total_bets) * 100 : 0;
            }



            if ($duration === 'year') {
                $data = [
                    ['status' => true,  'duration' => 'year'],
                    ['status' => false, 'duration' => 'month'],
                    ['status' => false, 'duration' => 'lifetime'],
                ];
            } elseif ($duration === 'month') {
                $data = [
                    ['status' => false, 'duration' => 'year'],
                    ['status' => true,  'duration' => 'month'],
                    ['status' => false, 'duration' => 'lifetime'],
                ];
            } else {

                $data = [
                    ['status' => false, 'duration' => 'year'],
                    ['status' => false, 'duration' => 'month'],
                    ['status' => true,  'duration' => 'lifetime'],
                ];
            }


            $response = [
                'message' => 'Monthly Winning/Loss Probability and ROI Stats for Tipster',
                'status'  => true,
                'data'    => [
                    'userdata'   => ($request->tipster_id) ? $newtipster : $userdata,
                    'totalcount' => $totalcount,
                    'wincount'   => $wincount,
                    'losscount'  => $losscount,
                    'voidcount'  => $voidcount,
                    'roi'       => abs(round($roi, 2)),
                    'win_rate'  => abs(round($win_rate, 2)),
                    'duration'  => $data
                ],
            ];

            return response()->json($response);
        } else {
            $tipster = Auth::user();


            $totalcount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereIn('status', [1, 2, 3])
                ->whereNull('deleted_at')
                ->count();

            $wincount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->count();

            $losscount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->where('status', 2)
                ->whereNull('deleted_at')
                ->count();

            $voidcount = Event::where('tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->where('status', 3)
                ->whereNull('deleted_at')
                ->count();

            $roi = 0;
            $win_rate = 0;

            $query = DB::table('events')
                ->join('users', 'events.tipster_id', '=', 'users.id')
                ->select(
                    'events.tipster_id',
                    'users.first_name',
                    'users.last_name',
                    'users.image',
                    DB::raw('COUNT(events.id) as total_bets'),
                    DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
                )

                ->where('events.tipster_id', ($request->tipster_id) ? $request->tipster_id : $tipster->id)
                ->whereNull('events.deleted_at')
                ->whereNull('users.deleted_at')
                ->groupBy('events.tipster_id', 'users.first_name', 'users.last_name', 'users.image')
                ->first();




            if ($query) {
                $net_profit = ($query->win_bet * 10) - ($query->total_bets * 10);
                $roi = $query->total_bets > 0 ? ($net_profit / ($query->total_bets * 10)) * 100 : 0;
                $win_rate = $query->total_bets > 0 ? ($query->win_bet / $query->total_bets) * 100 : 0;
            }



            if ($duration === 'year') {
                $data = [
                    ['status' => true,  'duration' => 'year'],
                    ['status' => false, 'duration' => 'month'],
                    ['status' => false, 'duration' => 'lifetime'],
                ];
            } elseif ($duration === 'month') {
                $data = [
                    ['status' => false, 'duration' => 'year'],
                    ['status' => true,  'duration' => 'month'],
                    ['status' => false, 'duration' => 'lifetime'],
                ];
            } else {

                $data = [
                    ['status' => false, 'duration' => 'year'],
                    ['status' => false, 'duration' => 'month'],
                    ['status' => true,  'duration' => 'lifetime'],
                ];
            }


            return response()->json([
                'message' => 'Lifetime Winning/Loss Probability and ROI Stats for Tipster',
                'status'  => true,
                'data'    => [
                    'userdata'   => ($request->tipster_id) ? $newtipster : $userdata,
                    'totalcount' => $totalcount,
                    'wincount'   => $wincount,
                    'losscount'  => $losscount,
                    'voidcount'  => $voidcount,
                    'roi'        => abs(round($roi, 2)),
                    'win_rate'   => abs(round($win_rate, 2)),
                    'duration'   => $data
                ],
            ]);
        }
    }




    public function tipister_leaderboard(Request $request)
    {
        $period = strtolower($request->period);
        $authUser = auth()->user();
        $authTipsterId = $authUser->id;

        if (!$authTipsterId) {
            return response()->json([
                'message' => 'Unauthorized',
                'status'  => false
            ], 401);
        }


        $query = DB::table('events')
            ->join('users', 'events.tipster_id', '=', 'users.id')
            ->select(
                'events.tipster_id',
                'users.first_name',
                'users.last_name',
                'users.image',
                DB::raw('COUNT(events.id) as total_bets'),
                DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
            );

        if ($period === '30days') {
            $query->where('events.created_at', '>=', now()->subDays(30));
        } elseif ($period === '7days') {
            $query->where('events.created_at', '>=', now()->subDays(7));
        } elseif ($period === 'year') {
            $query->whereYear('events.created_at', now()->year);
        } else {
        }

        $tipsterStats = $query
            ->groupBy('events.tipster_id', 'users.first_name', 'users.last_name', 'users.image')
            ->whereNull('events.deleted_at')
            ->whereNull('users.deleted_at')
            ->get();

        $tipsterData = [];



        foreach ($tipsterStats as $tipster) {
            $net_profit = ($tipster->win_bet * 10) - ($tipster->total_bets * 10);
            $roi = $tipster->total_bets > 0 ? ($net_profit / ($tipster->total_bets * 10)) * 100 : 0;
            $win_rate = $tipster->total_bets > 0 ? ($tipster->win_bet / $tipster->total_bets) * 100 : 0;

            $tipsterData[] = [
                'tipster_id'      => $tipster->tipster_id,
                'first_name'      => ucfirst($tipster->first_name),
                'last_name'       => ucfirst($tipster->last_name),
                'image'           => $tipster->image,
                'win_rate'       => abs(round($win_rate, 2)),
                'roi'             => abs(round($roi, 2)),
                'is_current_user' => $tipster->tipster_id == $authTipsterId,
            ];
        }


        $currentUserExists = collect($tipsterData)->contains('tipster_id', $authTipsterId);

        if (!$currentUserExists) {
            $tipsterData[] = [
                'tipster_id'      => $authTipsterId,
                'first_name'      => ucfirst($authUser->first_name),
                'last_name'       => ucfirst($authUser->last_name),
                'image'           => $authUser->image,
                'win_rate'        => 0,
                'roi'             => 0,
                'is_current_user' => true,
            ];
        }



        if ($request->sort == 'roi') {

            usort($tipsterData, function ($a, $b) {
                return $b['roi'] <=> $a['roi'];
            });


            $prevRoi = null;
            $currentRank = 1;


            foreach ($tipsterData as $index => &$tipster) {
                $currentRoi = $tipster['roi'];

                if ($index === 0) {
                    $tipster['rank'] = $currentRank;
                    $prevRoi = $currentRoi;
                } else {
                    if ($currentRoi === $prevRoi) {

                        $tipster['rank'] = $currentRank;
                    } else {

                        $currentRank++;
                        $tipster['rank'] = $currentRank;
                        $prevRoi = $currentRoi;
                    }
                }
            }
        } else {

            usort($tipsterData, function ($a, $b) {
                return $b['win_rate'] <=> $a['win_rate'];
            });

            $prevRoi = null;
            $currentRank = 1;

            foreach ($tipsterData as $index => &$tipster) {
                $currentRoi = $tipster['win_rate'];

                if ($index === 0) {
                    $tipster['rank'] = $currentRank;
                    $prevRoi = $currentRoi;
                } else {
                    if ($currentRoi === $prevRoi) {
                        $tipster['rank'] = $currentRank;
                    } else {
                        $currentRank++;
                        $tipster['rank'] = $currentRank;
                        $prevRoi = $currentRoi;
                    }
                }
            }
        }


        unset($tipster);

        if ($period === '7days') {
            $data = [
                ['status' => false, 'duration' => 'lifetime'],
                ['status' => true,  'duration' => '7days'],
                ['status' => false, 'duration' => '30days'],

            ];
        } elseif ($period === '30days') {
            $data = [
                ['status' => false, 'duration' => 'lifetime'],
                ['status' => false, 'duration' => '7days'],
                ['status' => true,  'duration' => '30days'],

            ];
        } else {

            $data = [
                ['status' => true,  'duration' => 'lifetime'],
                ['status' => false, 'duration' => '7days'],
                ['status' => false, 'duration' => '30days'],

            ];
        }



        return response()->json([
            'message' => 'Tipster Leaderboard',
            'status'  => true,
            'data'    => [
                'TipsterStats' => $tipsterData,
                'period'  => $data

            ],
        ]);
    }




    public function tipsterapprove(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User details not found',
            ]);
        }

        if ($user->admin_status == 0) {
            return response()->json([
                'message'       => 'Request sent to admin. Waiting for approval from admin side',
                'status'        => true,
                'admin_status'  => $user->admin_status,
                'bio_status'  => $user->bio_status,
                'token'         => "",
            ]);
        } elseif ($user->admin_status == 1) {
            $token = $user->createToken('API Token')->plainTextToken;
            return response()->json([
                'message'       => 'Request approved by admin',
                'status'        => true,
                'admin_status'  => $user->admin_status,
                'bio_status'    => $user->bio_status,
                'token'        => $token,
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid admin status',
            ]);
        }
    }




    public function storeTipstersubscription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subscriptions'               => 'required|array',
            'subscriptions.*.price'       => 'required|numeric',
            'subscriptions.*.plan_id'     => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ]);
        }

        $finalData = [];

        foreach ($request->subscriptions as $item) {

            $existing = TipsterOwnSubscription::where('tipster_id', Auth::id())
                ->where('plan_id', $item['plan_id'])
                ->first();


            if ($existing) {
                $existing->update([
                    'price' => $item['price'],
                ]);

                $finalData[] = [
                    'tipster_id' => $existing->tipster_id,
                    'price'      => $existing->price,
                    'plan_id'    => $existing->plan_id,
                    'plan_name'  => $existing->plandetails->name,
                ];

                continue;
            }


            $data = TipsterOwnSubscription::create([
                'tipster_id' => Auth::id(),
                'price'      => $item['price'],
                'plan_id'    => $item['plan_id'],
            ]);

            $finalData[] = [
                'tipster_id' => $data->tipster_id,
                'price'      => $data->price,
                'plan_id'    => $data->plan_id,
                'plan_name'  => $data->plandetails->name,
            ];
        }

        return response()->json([
            'message'        => 'Subscriptions processed successfully',
            'status'         => true,
            'subscriptions'  => $finalData
        ], 200);
    }




    public function getTipstersubscription()
    {
        $subscripitons = TipsterOwnSubscription::where('tipster_id', Auth::User()->id)->whereNull('deleted_at')->get();
        return response()->json([
            'message'        => 'Subscriptions fetched successfully',
            'status'         => true,
            'subscriptions'  => $subscripitons
        ], 200);
    }

    // delete event 
    public function deleteEvent(Request $request)
    {
        try {

            $validated = $request->validate([
                'id' => 'required'
            ]);

            $events = Event::find($request->id);
            if (!$events) {
                return response()->json(['status' => false, 'message' => "Event not found"]);
            }

            $events->delete();

            return response()->json(['status' => true, 'message' => "Event has been deleted successfully"]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }



    public function unlockaccess(Request $request)
    {
      
      $accessdata =  UnlockAccess::create([
           'tipster_id' =>$request->tipster_id,
           'status' =>$request->status
        ]);


        return response()->json([
               'status' =>true,
               'data' =>$accessdata,
               'message' =>'You have unlock the access'

        ]);

    }
}
