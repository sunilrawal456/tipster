<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Carbon\Carbon;
use App\Models\{
    Plan,
    User,
    Category,
    Event,
    Term,
    Privacy,
    Tip,
    Transaction,
    Country,
    CreateEvent,
    About,
    TipsterOwnSubscription
};

class ExtraController extends Controller
{

    public function event()
    {
        $events = Event::OrderBy('id', 'desc')->get();
        $adminevents = CreateEvent::OrderBy('id', 'desc')->get();
        return view('admin.event.index', compact('events', 'adminevents'));
    }

    public function user()
    {

        $users = User::OrderBy('id', 'desc')->where('is_tipster_active', '0')->get();
        return view('admin.user.index', compact('users'));
    }


    public function tipster()
    {
        $tipsters = TipsterOwnSubscription::whereNull('deleted_at')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')
                    ->from('tipster_own_subscriptions')
                    ->whereNull('deleted_at')
                    ->groupBy('tipster_id');
            })
            ->orderBy('id', 'desc')
            ->get();


        // $tipsters = User::OrderBy('id', 'desc')->where('is_tipster_active', '1')->get();
        return view('admin.tipster.index', compact('tipsters'));
    }


    public function tipstedit($id)
    {
        $tipster = User::where('id', base64_decode($id))->first();
        return view('admin.tipster.edit', compact('tipster'));
    }


    public function tipsterupdate(Request $request, $id)
    {
        $request->validate([
            'first_name'  => 'required|string|max:50',
            'last_name'   => 'required|string|max:50',
            'user_name' => 'required|string|max:50',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = findOrfail(base64_decode($id));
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


            User::find($user->id)->update([
                'first_name'  => $request->first_name,
                'last_name'  => $request->last_name,
                'username'    => $request->user_name,
                'image'       => $imagePath,
                'description' => $request->description,
                'bio_status'  => 1
            ]);

            return  redirect()->route('admin.tipster')->with('success', 'Tipster Updated successfully');
        }
    }


    public function term()
    {
        $term = Term::first();
        return view('admin.term.index', compact('term'));
    }

    public function termedit(Request $request, $id)
    {
        $request->validate([
            'description' => 'required'
        ]);

        Term::findOrfail(base64_decode($id))->update([
            'description' => $request->description
        ]);
        return redirect()->back()->with('success', 'Term updated successfully');
    }




    public function about()
    {
        $about = About::first();
        return view('admin.about.index', compact('about'));
    }

    public function aboutedit(Request $request, $id)
    {
        $request->validate([
            'description' => 'required'
        ]);

        About::findOrfail(base64_decode($id))->update([
            'description' => $request->description
        ]);
        return redirect()->back()->with('success', 'About updated successfully');
    }


    public function privacy()
    {
        $privacy = Privacy::first();
        return view('admin.privacy.index', compact('privacy'));
    }

    public function privacyedit(Request $request, $id)
    {
        $request->validate([
            'description' => 'required'
        ]);

        Privacy::findOrfail(base64_decode($id))->update([
            'description' => $request->description
        ]);
        return redirect()->back()->with('success', 'Privacy updated successfully');
    }





    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status' => 'required|in:0,1,2,3'
        ]);


        $event = Event::find($request->id);
        if ($event->is_approve == 0) {
            return response()->json([
                'status' => true,
                'message' => 'First Approve the Tip before changing the status'
            ]);
        }

        $startevent = Event::findOrfail($request->id);
        if (now()->lt($startevent->dateandtime)) {
            $startevent->status = $request->status;
            $startevent->save();
            return response()->json([
                'status' => true,
                'message' => 'Status updated successfully'
            ]);
        } else {

            return response()->json([
                'status'  => false,
                'message' => 'Status cannot be updated because the start date and time has already passed'
            ], 403);
        }
    }



    public function tipsterstatus(Request $request)
    {


        $user = User::find($request->user_id);
        $user->admin_status = $request->status;
        $user->is_tipster_active = 1;
        $user->save();


        return response()->json(['success' => 'Status change successfully.']);
    }




    public function tipapprovestatus(Request $request)
    {
        $user = Event::find($request->user_id);
        $user->is_approve = $request->status;
        $user->save();
        return response()->json(['success' => 'Status change successfully.']);
    }




    public function tipisterDelete($id)
    {
        User::findOrfail(base64_decode($id))->delete();
        Transaction::where('tipster_id', base64_decode($id))->delete();
        Event::where('tipster_id', base64_decode($id))->delete();
        TipsterOwnSubscription::where('tipster_id', base64_decode($id))->delete();
        return redirect()->route('admin.tipster')->with('success', 'Tipister Deleted successfully');
    }

    public function userstatus(Request $request)
    {
        $user = User::find($request->user_id);
        $user->admin_status = $request->status;
        $user->is_tipster_active = 1;
        $user->save();
        return response()->json(['success' => 'Status change successfully.']);
    }


    public function userDelete(Request $request, $id)
    {

        User::findOrfail(base64_decode($id))->delete();
        Transaction::where('user_id', base64_decode($id))->delete();
        return redirect()->route('admin.tipster')->with('success', 'User Deleted successfully');
    }





    public function userdetail($id)
    {
        $userId = base64_decode($id);
        $user = User::where('id', $userId)->first();
        $subscribedtipsters = Transaction::where('user_id', $userId)->OrderBy('id', 'desc')->get();

        $tipsterIds = Transaction::where('user_id', $userId)
            ->pluck('tipster_id')
            ->unique()
            ->toArray();

        $eventdata = collect();
        if (!empty($tipsterIds)) {
            $eventdata = Event::whereIn('tipster_id', $tipsterIds)->OrderBy('id', 'desc')->get();
        }


        $tips = $eventdata;

        return view('admin.user.view', compact('user', 'subscribedtipsters', 'tips'));
    }


    public function tipsterdetail($id)
    {

        $tipcount = Event::where('tipster_id', base64_decode($id))
            ->whereIn('status', [1, 2, 3])
            ->count();

        $wincount = Event::where('tipster_id', base64_decode($id))
            ->where('status', 1)
            ->count();

        $losscount = Event::where('tipster_id', base64_decode($id))
            ->where('status', 2)
            ->count();

        $voidcount = Event::where('tipster_id', base64_decode($id))
            ->where('status', 3)
            ->count();



        $tipster = User::where('id', base64_decode($id))->first();
        $subscribedusers = Transaction::where('tipster_id', base64_decode($id))->OrderBy('id', 'desc')->get();
        $plans = TipsterOwnSubscription::where('tipster_id', base64_decode($id))->OrderBy('id', 'desc')->get();
        $tips = Event::where('tipster_id', base64_decode($id))->OrderBy('id', 'desc')->get();
        return view('admin.tipster.view', compact('subscribedusers', 'tipster', 'tips', 'plans', 'tipcount', 'wincount', 'losscount', 'voidcount'));
    }


    public function useractivereport()
    {
        // $users = User::where('updated_at', '>=', Carbon::now()->subdays(7))->OrderBy('updated_at', 'desc')->where('role', '!=', '1')->get();
        $users = User::where('updated_at', '>=', Carbon::now()->subdays(7))->OrderBy('updated_at', 'desc')->where('is_tipster_active', 0)->get();
        $value = "Active";
        return view('admin.report.user.activeuser', compact('users', 'value'));
    }

    public function userinactivereport()
    {
        // $users = User::where('updated_at', '<', Carbon::now()->subDays(30))->where('role', 'user')
        //     ->orWhereNull('updated_at')
        //     ->get();


        $users = User::where('updated_at', '<', Carbon::now()->subDays(30))->where('is_tipster_active', '0')
            ->orWhereNull('updated_at')
            ->get();


        $value = "Inactive";
        return view('admin.report.user.activeuser', compact('users', 'value'));
    }


    public function topspendinguser()
    {
        $topUsers = Transaction::select('user_id', DB::raw('SUM(price) as total_price'))->groupBy('user_id')->orderByDesc('total_price')->limit(10)->get();
        return view('admin.report.user.spendinguser', compact('topUsers'));
    }


    public function countries()
    {
        $countries = Country::orderBy('name', 'asc')->get();
        return view('admin.countries.index', compact('countries'));
    }


    public function countriesdelete($id)
    {
        Country::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.countries')->with('success', 'Country deleted successfully');
    }


    public function createventedit($id)
    {
        $event = CreateEvent::findOrfail(base64_decode($id));
        $countries = Country::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.event.createventedit', compact('event', 'countries', 'categories'));
    }


    public function createventlist()
    {
        $events = CreateEvent::OrderBy('id', 'desc')->get();
        return view('admin.event.createventlist', compact('events'));
    }


    public function createventupdate(Request $request, $id)
    {
        $request->validate([
            'category'   => 'required',
            'event_name' => 'required',
            'team_B' => 'required',
            'team_A' => 'required',
            'dateandtime'   => 'required|date|after:now',
            'country' => 'required'
        ]);

        $country =  Country::where('dial_code', $request->country)->first();

        CreateEvent::findOrFail(base64_decode($id))->update([
            'category_id'  => $request->category,
            'event_name'   => $request->event_name,
            'team_A'       => $request->team_A,
            'team_B'       => $request->team_B,
            'dateandtime'  => $request->dateandtime,
            'country_code' => $country->dial_code,
            'country_name' => $country->name
        ]);


        return redirect()->route('admin.createevent')->with('success', 'Event Created Successfully');
    }


    public function createevent(Request $request)
    {
        $countries = Country::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.event.createevent', compact('categories', 'countries'));
    }

    public function storeevent(Request $request)
    {




        $request->validate([
            'category'   => 'required',
            'event_name' => 'required',
            'team_B' => 'required',
            'team_A' => 'required',
            'dateandtime'   => 'required|date|after:now',
            'country' => 'required'
        ]);

        $country =  Country::where('dial_code', $request->country)->first();

        CreateEvent::create([
            'category_id' => $request->category,
            'event_name'  => $request->event_name,
            'team_A'  => $request->team_A,
            'team_B'  => $request->team_B,
            'dateandtime'    => $request->dateandtime,
            'country_code'  => $country->dial_code,
            'country_name'  => $country->name,
            'flag' => $country->flag
        ]);

        return redirect()->route('admin.createevent')->with('success', 'Event Created Successfully');
    }


    public function createtip()
    {
        $categories = Category::OrderBy('name', 'asc')->get();
        return view('admin.createtip.create', compact('categories'));
    }



    public function storecreatetip(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'name'     => 'required|array|min:1',
            'name.*'   => 'required|string',
        ]);


        $cleanNames = array_filter(array_map('trim', $request->name));
        if (empty($cleanNames)) {
            return redirect()->back()->withErrors(['name' => 'At least one valid tip is required'])->withInput();
        }

        $names = implode('*#', $cleanNames);

        Tip::create([
            'category_id' => $request->category,
            'name'        => $names,
        ]);

        return redirect()->route('admin.createtiplist')->with('success', 'Tip Created Successfully');
    }






    public function createtiplist()
    {
        $tips = Tip::OrderBy('id', 'desc')->get();
        return view('admin.createtip.index', compact('tips'));
    }


    public function editcreatetip($id)
    {
        $tip = Tip::findOrFail(base64_decode($id));
        $names = explode('*#', $tip->name);
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.createtip.edit', compact('tip', 'categories', 'names'));
    }


    public function updatecreatetip(Request $request, $id)
    {
        $request->validate([
            'category' => 'required',
            'name'     => 'nullable|array',
            'name.*'   => 'string|nullable',
        ]);


        $tip = Tip::findOrFail(base64_decode($id));

        if ($request->has('name') && is_array($request->name) && count($request->name) > 0) {
            $cleanNames = array_filter(array_map('trim', $request->name));
            $names = implode('*#', $cleanNames);
        } else {
            $names = $tip->name;
        }

        $tip->update([
            'category_id' => $request->category,
            'name'        => $names,
        ]);

        return redirect()->route('admin.createtiplist')->with('success', 'Tip Updated Successfully');
    }





    public function tipdelete($id)
    {
        Tip::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.createtiplist')->with('success', 'Tip deleted successfully');
    }
}
