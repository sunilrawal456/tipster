<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Validator, Hash, Auth};
use Laravel\Sanctum\HasApiTokens;
use App\Models\{User, Event, Subscription, Category, Transaction, TipsterOwnSubscription, UnlockAccess};
use DB;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Http;



class UserController extends Controller
{

    protected $paypal;

    public function __construct()
    {
        $this->paypal = new PayPalClient;
        $this->paypal->setApiCredentials(config('paypal'));
        $this->paypal->setAccessToken($this->paypal->getAccessToken());
    }
    public function userdashboard(Request $request)
    {
        if ($request->user_id) {
            $user = User::where('id', $request->user_id)->first();

            $categories = Category::get();
            $selectedCategory = isset($request->category_id) && ($request->category_id == 0) ?  $categories[0]->id : $request->category_id;

            $unlockaccess = UnlockAccess::where('tipster_id', $request->user_id)->first();
            $tipsterOwnSubscription = TipsterOwnSubscription::where('tipster_id', $request->user_id)->first();


            $user->unlock_status      = $unlockaccess ? 1 : 0;
            $user->subscription_status = $tipsterOwnSubscription ? 1 : 0;

            $tipsterStats = DB::table('events')
                ->join('users', 'events.tipster_id', '=', 'users.id')
                ->select(
                    'events.tipster_id',
                    'events.category',
                    'users.first_name',
                    'users.last_name',
                    'users.image',

                    DB::raw('COUNT(events.id) as total_bets'),
                    DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
                )
                ->when($selectedCategory, function ($query) use ($selectedCategory) {
                    return $query->where('events.category', $selectedCategory);
                })
                ->whereIn('events.status', [1, 2, 3])
                ->where('events.tipster_id', '!=', $request->user_id)
                ->whereNull('events.deleted_at')
                ->whereNull('users.deleted_at')
                ->groupBy('events.tipster_id', 'events.category', 'users.first_name', 'users.last_name', 'users.image')
                ->get();




            $tipsterData = [];


            foreach ($tipsterStats as $tipster) {
                $net_profit = ($tipster->win_bet * 10) - ($tipster->total_bets * 10);
                $roi = ($net_profit / ($tipster->total_bets * 10)) * 100;
                $win_rate = ($tipster->win_bet / $tipster->total_bets) * 100;

                $tipsterData[] = [
                    'tipster_id'    => $tipster->tipster_id,
                    'first_name'    => $tipster->first_name,
                    'last_name'     => $tipster->last_name,
                    'category'      => $tipster->category,
                    'image'        => $tipster->image,
                    'total_bets'    => $tipster->total_bets,
                    'wins'          => $tipster->win_bet,
                    'roi'           => abs(round($roi, 2)),
                    'win_rate'      => round($win_rate, 2),


                ];
            }




            return response()->json([
                'message' => 'Tipster Data',
                'status'  => true,
                'data'    => [
                    'Category'   => $categories,
                    'TipsterStats' => $tipsterData,
                    'user' => $user ??  (object)[]

                ],
            ]);
        } else {
            $user = User::where('id', $request->user_id)->first();
            // $tipsters = User::where('role', 'tipster')->get();
            $tipsters = User::where('is_tipster_active', 1)->get();
            $categories = Category::get();
            $selectedCategory = isset($request->category_id) && ($request->category_id == 0) ?  $categories[0]->id : $request->category_id;

            $tipsterStats = DB::table('events')
                ->join('users', 'events.tipster_id', '=', 'users.id')
                ->select(
                    'events.tipster_id',
                    'events.category',
                    'users.first_name',
                    'users.last_name',
                    'users.image',

                    DB::raw('COUNT(events.id) as total_bets'),
                    DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
                )
                ->when($selectedCategory, function ($query) use ($selectedCategory) {
                    return $query->where('events.category', $selectedCategory);
                })
                ->whereIn('events.status', [1, 2, 3])
                ->where('events.tipster_id', '!=', $request->user_id)
                ->whereNull('events.deleted_at')
                ->whereNull('users.deleted_at')
                ->groupBy('events.tipster_id', 'events.category', 'users.first_name', 'users.last_name', 'users.image')
                ->get();




            $tipsterData = [];


            foreach ($tipsterStats as $tipster) {
                $net_profit = ($tipster->win_bet * 10) - ($tipster->total_bets * 10);
                $roi = ($net_profit / ($tipster->total_bets * 10)) * 100;
                $win_rate = ($tipster->win_bet / $tipster->total_bets) * 100;

                $tipsterData[] = [
                    'tipster_id'    => $tipster->tipster_id,
                    'first_name'    => $tipster->first_name,
                    'last_name'     => $tipster->last_name,
                    'category'      => $tipster->category,
                    'image'        => $tipster->image,
                    'total_bets'    => $tipster->total_bets,
                    'wins'          => $tipster->win_bet,
                    'roi'           => abs(round($roi, 2)),
                    'win_rate'      => round($win_rate, 2),


                ];
            }


            return response()->json([
                'message' => 'Guest View',
                'status'  => true,
                'data'    => [
                    'Category' => $categories,
                    'TipsterStats' => $tipsterData,
                    'user' => $user ??  (object)[]
                ],
            ]);
        }
    }

    public function usertips(Request $request)
    {


        $transaction = Transaction::where('user_id', $request->user_id)->where('tipster_id', $request->tipster_id)->orderBy('id', 'desc')->first();
        $days_left = 0;
        $last_run_date = null;


        if ($transaction) {
            $subscription = Subscription::find($transaction->subscription_id);
            if ($subscription) {

                $days = $subscription->days;
                $days_left = $days;

                $last_run_date = $transaction->created_at;
                $last_run = strtotime($last_run_date);
                $today = strtotime("today");

                $days_passed = floor(($today - $last_run) / (60 * 60 * 24));

                if ($days_passed > 0) {
                    $days_left -= $days_passed;
                    if ($days_left < 0) {
                        $days_left = 0;
                    }
                }
            }
        }


        // if ($request->tip_type == 'Free') {
        //     $freeevents = Event::where('tipster_id', $request->tipster_id)->where('tip_type', $request->tip_type)->where('is_approve', 1)->get();
        // }

        // if ($request->tip_type == 'Paid') {
        //     $paidevents = Event::where('tipster_id', $request->tipster_id)->where('tip_type', $request->tip_type)->where('is_approve', 1)->get();
        // }



        $allevents = Event::where('tipster_id', $request->tipster_id)->where('is_approve', 1)->get();



        if ($days_left == 0) {

            $payment_status = 0;
        } else {
            $payment_status = 1;
        }

        // $freeTip  = Event::where('tip_type', 'Free')->where('tipster_id', $request->tipster_id)->count();
        // $paidTip  = Event::where('tip_type', 'Paid')->where('tipster_id', $request->tipster_id)->count();
        $categories = Category::get();
        $selectedCategory = isset($request->category_id) && ($request->category_id == 1) ?  $categories[0]->id : $request->category_id;



        $stats = DB::table('events')
            ->where('events.tipster_id', $request->tipster_id)
            ->whereIn('events.status', [1, 2, 3])
            ->when($selectedCategory, function ($query) use ($selectedCategory) {
                return $query->where('events.category', $selectedCategory);
            })
            ->select(
                DB::raw('COUNT(events.id) as total_bets'),
                DB::raw('SUM(CASE WHEN events.status = 1 THEN 1 ELSE 0 END) as win_bet')
            )
            ->first();

        $roi = 0;
        $win_rate = 0;

        $total_bets = $stats->total_bets ?? 0;
        $wins = $stats->win_bet ?? 0;

        if ($total_bets > 0) {

            $net_profit = ($wins * 10) - ($total_bets * 10);

            $roi = ($net_profit / ($total_bets * 10)) * 100;
            $win_rate = ($wins / $total_bets) * 100;
        }




        $totalTip = Event::where('tipster_id', $request->tipster_id)->count();
        $tipisterdata = User::where('id', $request->tipster_id)->first();



        // if ($totalTip == 0) {
        //     $freetip_percent = 0;
        //     $paidtip_percent = 0;
        // } else {
        //     $freetip_percent = ($freeTip / $totalTip) * 100;
        //     $paidtip_percent = ($paidTip / $totalTip) * 100;
        // }



        if ($days_left == 0 && !empty($paidevents)) {
            foreach ($paidevents as $event) {
                $event->payment_status = 0;
            }
        }


        $tipster = User::where('id', $request->tipster_id)->first();



        if (!empty($allevents)) {
            $allevents = $allevents->map(function ($event) use ($tipster) {
                $firstName = $tipster->first_name ?? '';
                $lastName  = $tipster->last_name ?? '';

                $event->tip_added = trim($firstName . ' ' . $lastName);
                return $event;
            });
        }





        return response()->json([
            'status'  => true,
            'message' => 'Tipster event details',
            'data'    => [
                'tipister'            => $tipisterdata ?? (object)[],
                'payment_status' => $payment_status,
                'events' => isset($allevents) && $allevents ? $allevents : [],
                'roi'           => abs(round($roi, 2)),
                'win_rate'      => round($win_rate, 2),
                'days_left' => (int) ($days_left ?? 0),


            ],
        ], 200);


        return response()->json([
            'status'  => false,
            'message' => 'User not found or unauthorized',
            'data'    => null,
        ], 403);
    }




    public function subscription()
    {
        $subscriptions = Subscription::all();

        if ($subscriptions->isNotEmpty()) {
            return response()->json([
                'message' => 'Subscription list',
                'status'  => true,
                'data'    => [
                    'subscriptions' => $subscriptions,
                ],
            ], 200);
        } else {
            return response()->json([
                'message' => 'No subscriptions found',
                'status'  => false,
                'data'    => [],
            ], 404);
        }
    }





    public function usersubscription(Request $request)
    {
        $tipstersubscriptions = TipsterOwnSubscription::with('plandetails')->where('tipster_id', $request->tipster_id)->whereNull('deleted_at')->get();

        if (!empty($tipstersubscriptions)) {
            return response()->json([
                'message' => 'Subscription list',
                'status'  => true,
                'subscriptions' => $tipstersubscriptions,

            ], 200);
        } else {
            return response()->json([
                'message' => 'No subscriptions detail found for this tipster ',
                'status'  => false,

            ], 404);
        }
    }










    public function subscriptionStoreduplicate(Request $request)
    {
        $rules = [
            'tipster_id' => 'required|exists:users,id',
            'subscription_id' => 'required|exists:subscriptions,id',
            'price' => 'required|numeric|min:0',
        ];

        $messages = [
            'tipster_id.exists' => 'The selected tipster does not exist.',
            'subscription_id.exists' => 'The selected subscription plan does not exist.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'errors' => $validator->errors()->first()
            ], 422);
        }

        try {

            $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
            $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');

            $basicToken = base64_encode("$clientId:$clientSecret");

            $tokenRequest = Http::asForm()->withHeaders([
                'Authorization' => "Basic $basicToken",
                'Content-Type' => 'application/x-www-form-urlencoded'
            ])->post("https://api-m." . env('PAYPAL_MODE') . ".paypal.com/v1/oauth2/token", [
                'grant_type' => 'client_credentials'
            ]);

            if (!$tokenRequest->successful()) {
                return response()->json(['status' => false, 'message' => 'PayPal token error'], 500);
            }

            $accessToken = $tokenRequest->json('access_token');


            $order = Http::withToken($accessToken)->post(
                "https://api-m." . env('PAYPAL_MODE') . ".paypal.com/v2/checkout/orders",
                [
                    "intent" => "CAPTURE",
                    "purchase_units" => [
                        [
                            "amount" => [
                                "currency_code" => "USD",
                                "value" => $request->price
                            ]
                        ]
                    ],
                    "application_context" => [
                        "return_url" => route('paypal.success', [
                            'user_id' => Auth::id(),
                            'tipster_id' => $request->tipster_id,
                            'subscription_id' => $request->subscription_id,
                            'price' => $request->price,
                        ]),

                        "cancel_url" => route('paypal.cancel'),
                    ]

                ]
            );

            if (!$order->successful()) {
                return response()->json(['status' => false, 'message' => 'PayPal order failed'], 500);
            }

            $paypalData = $order->json();

            $approveLink = collect($paypalData['links'])
                ->where('rel', 'approve')
                ->first()['href'] ?? null;




            return response()->json([
                'status' => true,
                'message' => 'PayPal order created',
                'approve_url' => $approveLink,
                'order_id' => $paypalData['id'],

            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function paymentSuccess(Request $request)
    {
        $orderId = $request->token;

        if (!$orderId) {
            return response()->json([
                'status' => false,
                'message' => 'Order ID missing',
            ], 400);
        }

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $capture = $provider->capturePaymentOrder($orderId);

        if (!isset($capture['status']) || $capture['status'] !== 'COMPLETED') {
            return response()->json([
                'status' => false,
                'message' => 'PayPal Capture Failed',
                'paypal_error' => $capture
            ], 500);
        }

        Transaction::where('transaction_id', $orderId)->update([
            'payment_status' => 'completed'
        ]);




        $paypal_response = $capture;

        $status = $paypal_response['purchase_units'][0]['payments']['captures'][0]['status'] ?? null;

        if ($status === 'COMPLETED') {

            $transaction = Transaction::create([
                'user_id' => $request->user_id,
                'tipster_id' => $request->tipster_id,
                'subscription_id' => $request->subscription_id,
                'price' => $request->price,
                'transaction_id' => $paypal_response['id'],
                'payment_status' => 'completed'
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Payment successful',
                'transaction' => $transaction

            ]);
        } else {


            $transaction = Transaction::create([
                'user_id' => $request->user_id,
                'tipster_id' => $request->tipster_id,
                'subscription_id' => $request->subscription_id,
                'price' => $request->price,
                'transaction_id' => $paypal_response['id'],
                'payment_status' => 'failed'
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Payment Failed',
                'transaction' => $transaction

            ]);
        }
    }



    public function paymentCancel(Request $request)
    {

        $token = $request->query('token');
        $message = $request->query('msg', 'You have canceled the transaction.');
        return response()->json([
            'status' => false,
            'message' => $message,
            'token' => $token,
            'redirect_url' => route('getTipstersubscription')
        ], 400);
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



    public function updateuserprofile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'image'      => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
        ];

        $messages = [
            'image.required' => 'Image is required.',
            'image.image'    => 'The file must be an image.',
            'image.mimes'    => 'Image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image.max'      => 'Image size must not exceed 10MB.',
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',

        ];

        $validator = Validator::make($request->all(), $rules, $messages);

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


            $userupdate = User::find($user->id)->update([
                'first_name'  => $request->first_name,
                'last_name'   => $request->last_name,
                'image'       => $imagePath,

            ]);

            $newuser = User::where('id', $user->id)->first();

            return response()->json([
                'status'  => true,
                'message' => 'Profile updated successfully',
                'data'    =>  $newuser
            ], 200);
        }
    }





    public function applyForTipster()
    {
        $tipster = User::findOrfail(Auth::User()->id)->update([
            'is_tipster_active' => 1

        ]);

        return response()->json([
            'success' => true,
            'message' => 'User successfully became a tipster',
            'data' => $tipster
        ]);
    }
}
