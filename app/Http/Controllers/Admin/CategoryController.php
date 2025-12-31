<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\{Category};

class CategoryController extends Controller
{


    public function category()
    {
        $categories = Category::get();
        return view('admin.category.index', compact('categories'));
    }



    public function categorycreate(Request $request)
    {

        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
           ]);


            if ($request->hasFile('image')) {
                $fileName = time() . '.' . $request->file('image')->extension();
                $destinationPath = public_path('uploads/category');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $request->file('image')->move($destinationPath, $fileName);
                $imagePath = 'uploads/category/' . $fileName;
            }

            Category::create([
                'name'  => $request->name,
                'image' => $imagePath,
               
            ]);

            return redirect()->route('admin.category')->with('success', 'Category Created successfully');
        }

        return view('admin.category.create');
    }



    public function categoryedit($id)
    {
        $category = Category::findOrfail(base64_decode($id));
        return view('admin.category.edit', compact('category'));
    }

    public function categoryupdate(Request $request, $id)
    {

        $request->validate([
            'name' => 'required',
       ]);

        if ($request->image) {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
        }

        $category = Category::findOrfail(base64_decode($id));


        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->extension();
            $destinationPath = public_path('uploads/category');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $request->file('image')->move($destinationPath, $fileName);
            $imagePath = 'uploads/category/' . $fileName;
        }

        Category::findOrfail(base64_decode($id))->update([
            'name' => $request->name,
            'image' => $imagePath ?? $category->image,
           

        ]);

        return redirect()->route('admin.category')->with('success', 'Category updated successfully');
    }



    public function categorydelete($id)
    {
        Category::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.category')->with('success', 'Category deleted successfully');
    }
}
