<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\{Subscription};

class SubscriptionController extends Controller
{

    public function subscription()
    {
        $subscriptions = Subscription::get();
        return view('admin.subscription.index', compact('subscriptions'));
    }

    public function subscriptioncreate(Request $request)
    {

        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'days' => 'required'
            ]);

            Subscription::create([
                'name'  => $request->name,
                'days'  => $request->days
            ]);

            return redirect()->route('admin.subscription')->with('success', 'Subscription Created Successfully');
        }

        return view('admin.subscription.create');
    }




    public function subscriptionedit($id)
    {
        $subscription = Subscription::findOrfail(base64_decode($id));
        return view('admin.subscription.edit', compact('subscription'));
    }

    public function subscriptionupdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'days' => 'required'
        ]);

        Subscription::findOrfail(base64_decode($id))->update([
            'name'  => $request->name,
            'days'  => $request->days
        ]);

        return redirect()->route('admin.subscription')->with('success', 'Subscription updated successfully');
    }


    public function subscriptiondelete($id)
    {
        Subscription::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.subscription')->with('success', 'Subscription deleted successfully');
    }
}
