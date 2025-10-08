<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{
     
    public function index()
    {
        $categories = Category::all(); // Fetch all categories from DB
        return view('categories', compact('categories'));
    }

    public function listCategory()
    {
        $categories  = Category::all();
        
        // $category       = Category::find(2);
        // $categories     = Category::where('id','>',3)->get();

        return view('category.list-category',compact('categories'));

        // return view('category.list-category', ['categories' => $categories]);
    }

    public function createCategory(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "name"        => "required",  
            "photo"       => "required",
       
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        $category = new Category();

            $category->name   = $request->name;
            $category->description = request()->description;
       
            if($request->hasfile('photo'))
            {
                $file       = $request->file('photo');
                $name       = $file->getClientOriginalName();
                $extension  = $file->getClientOriginalExtension();               

                $file->move('images/category/',$name);

                $category->photo = $name;
            }
            else
            {
                $category->photo='';
            }

        $category->save();
        
        
        return back()->with('add_info','New Category added Successfully!');
    }

    public function deleteCategory()
    {
        Category::find(request()->id)->delete();
        return redirect('admin/category/list')->with('del_info','Category Deleted Successfully!');
    }

    public function updCategory()
    {
        $category = Category::find(request()->id);

        return view('category.upd-category',compact('category'));
    }

     public function updateCategory(Request $request)
    {
        $validator = validator( request()->all(),
        [
            "name"        => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $category = Category::find(request()->id);

            $category->name   = request()->name;
            $category->description = request()->description;
            if($request->hasfile('photo'))
            {
                $file       = $request->file('photo');
                $name       = $file->getClientOriginalName();
                $extension  = $file->getClientOriginalExtension();

                $file->move('images/category/',$name);

                $category->photo = $name;
            }

            

        $category->save();

        return redirect('/admin/category/list')->with('upd_info','Category updated Successfully!');

    }

}
