<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\{Event, Category};

class TipsController extends Controller
{
    public function tips(Request $request)
    {
        if (($request->category)) {
            $tips = Event::where('category', $request->category)->get();
        } else {
            $tips = Event::OrderBy('id', 'desc')->get();
        }

        $selectedcategory = $request->category;
        $categories =  Category::all();
        return view('admin.tip.index', compact('tips', 'categories', 'selectedcategory'));
    }


    public function tipsedit($id)
    {
        $tip = Event::where('id', base64_decode($id))->first();
        return  view('admin.tip.edit', compact('tip'));
    }


    public function tipseupdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'tip' => 'required',
            'market_tip' => 'required',
            'odds' => 'required',
            'tip_type' => 'required',
        ]);


        Event::findOrfail(base64_decode($id))->update([
            'title'=>$request->title,
            'tip' => $request->tip,
            'market_tip' => $request->market_tip,
            'odds' => $request->odds,
            'tip_type' => $request->tip_type,
         ]);
         
        return redirect()->route('admin.tips')->with('success', 'Tip updated successfully');
    }

    public function tipsdelete($id)
    {
        Event::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.tips')->with('success', 'Tips deleted successfully');
    }
}
